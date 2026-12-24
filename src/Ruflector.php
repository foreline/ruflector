<?php
declare(strict_types=1);

namespace Ruflector;

use Exception;
use JsonException;
use Ruflector\Exception\NotImplementedException;
use Ruflector\Gender\Gender;
use Ruflector\Gender\GenderDetector;
use Ruflector\Gender\NounGenderDetector;
use Ruflector\GrammaticalCase\GrammaticalCase;
use Ruflector\GrammaticalCase\GrammaticalCaseDetector;
use Ruflector\GrammaticalCase\GrammaticalCaseConverter;
use Ruflector\Quantification\QuantificationForm;
use Ruflector\Quantification\QuantificationFormResolver;
use Ruflector\Reference\ReferenceDataLoader;
use Ruflector\Rules\PluralRules;
use Ruflector\SpeechPart\Adjective;
use Ruflector\SpeechPart\Preposition;
use Ruflector\SpeechPart\SpeechPartDetector;
use Ruflector\SpeechPart\InvariableWordDetector;
use Throwable;
use ValueError;

/**
 *
 */
class Ruflector
{
    // @fixme load from /src/reference/nouns/always_plural_nouns.json5 file
    private const ALWAYS_PLURAL = [
        'обои', 'бусы', 'весы',
        // @todo Add more always-plural words here
    ];
    
    /** @var Gender Phrase gender based on noun in phrase */
    private Gender $phraseGender;
    
    /**
     *
     */
    public function __construct()
    {
    }
    
    /**
     * Inflects a nominative singular noun or phrase for an integer count.
     *
     * @param int $number
     * @param string $nominativeSingular
     * @return string Inflected text without the number.
     * @throws JsonException
     */
    public function quantify(int $number, string $nominativeSingular): string
    {
        $form = QuantificationFormResolver::resolve($number);
        if ( $form === QuantificationForm::NOMINATIVE_SINGULAR ) {
            return $nominativeSingular;
        }

        // Keep separators and leave everything after the head noun untouched.
        $parts = preg_split('/(\s+)/u', $nominativeSingular, -1, PREG_SPLIT_DELIM_CAPTURE);
        $adjectives = [];
        foreach ( $parts as $index => $word ) {
            if ( !preg_match('/^[а-яё-]+$/iu', $word) || Preposition::isPreposition($word) ) {
                continue;
            }

            $lower = mb_strtolower($word);
            if ( Adjective::isAdjective($lower) && ($parts[$index + 2] ?? '') !== '' ) {
                $adjectives[] = $index;
                continue;
            }

            try {
                $gender = ReferenceDataLoader::isInvariableNoun($lower) ? null : NounGenderDetector::detect($lower);
            } catch ( ValueError ) {
                return $nominativeSingular;
            }

            if ( $gender !== null ) {
                $parts[$index] = $form === QuantificationForm::GENITIVE_SINGULAR
                    ? GrammaticalCaseConverter::nominativeToGenitiveSingular($word, $gender)
                    : GrammaticalCaseConverter::nominativeToGenitivePlural($word, $gender);
            }

            $nominative = $form === QuantificationForm::GENITIVE_SINGULAR && $gender === Gender::FEMININE;
            foreach ( $adjectives as $position ) {
                $parts[$position] = $this->quantifyAdjective($parts[$position], $nominative);
            }
            break;
        }

        return implode('', $parts);
    }

    private function quantifyAdjective(string $word, bool $nominative): string
    {
        $stem = mb_substr($word, 0, -2);
        // After velars and sibilants use и even for hard endings (большое → больших).
        $soft = preg_match('/(ий|яя|ее)$/iu', $word) || preg_match('/[гкхжчшщ]$/iu', $stem);
        $ending = $soft ? ($nominative ? 'ие' : 'их') : ($nominative ? 'ые' : 'ых');

        return $this->preserveCase($word, $stem . $ending);
    }

    /**
     * Pluralizes a russian language word or phrase
     *
     * @param string $text
     * @param GrammaticalCase $grammaticalCase
     * @param PluralizationMode $mode
     * @return string
     */
    public function pluralize(
        string $text,
        GrammaticalCase $grammaticalCase = GrammaticalCase::NOMINATIVE,
        PluralizationMode $mode = PluralizationMode::MAIN_WORD_ONLY
    ): string
    {
        try {
            $this->phraseGender = $this->detectPhraseGender($text);
        } catch ( Throwable $e ) {
            // If phrase gender detection fails, default to masculine
            $this->phraseGender = Gender::MASCULINE;
        }

        $words = explode(' ', $text);
        
        // If it's a single word, pluralize normally
        if ( 1 === count($words) ) {
            try {
                return $this->pluralizeWord($words[0], $grammaticalCase);
            } catch (Throwable) {
                return $text;
            }
        }
        
        // Handle compound expressions based on mode
        try {
            return $this->pluralizeCompoundExpression($words, $grammaticalCase, $mode);
        } catch (Throwable $e) {
            // If compound expression handling fails, fallback to simple pluralization
            $pluralizedWords = [];
            foreach ($words as $word) {
                try {
                    $pluralizedWords[] = $this->pluralizeWord($word, $grammaticalCase);
                } catch (Throwable) {
                    $pluralizedWords[] = $word;
                }
            }
            return implode(' ', $pluralizedWords);
        }
    }
    
    /**
     * Pluralizes russian language single word
     *
     * @param string $word
     * @param GrammaticalCase $grammaticalCase
     * @return string
     * @throws JsonException
     */
    public function pluralizeWord(string $word, GrammaticalCase $grammaticalCase = GrammaticalCase::NOMINATIVE): string
    {
        return $this->applyPluralRules($word, $grammaticalCase);
    }
    
    /**
     * Pluralizes a word while preserving its grammatical case
     *
     * @param string $word
     * @return string
     * @throws JsonException
     */
    private function pluralizeWordWithCaseAwareness(string $word): string
    {
        $detectedCase = GrammaticalCaseDetector::detect($word);
        
        // If it's genitive, try to convert genitive singular to genitive plural
        if ($detectedCase === GrammaticalCase::GENITIVE) {
            $genitivePlural = GrammaticalCaseConverter::genitivesSingularToPlural($word);
            if ($genitivePlural !== null) {
                return $genitivePlural;
            }
        }
        
        // Default: pluralize in the detected case
        return $this->pluralizeWord($word, $detectedCase);
    }
    
    /**
     * Detects phrase gender by analyzing its main noun
     *
     * @param string $phrase
     * @return Gender
     * @throws NotImplementedException
     */
    public function detectPhraseGender(string $phrase): Gender
    {
        if ( empty($phrase) ) {
            throw new ValueError('Empty phrase');
        }
    
        // Split the text into words
        $words = preg_split('/\s+/', trim($phrase));
    
        // Find the main noun in the phrase
        $mainNounIndex = $this->findMainNoun($words);
    
        if ( $mainNounIndex === null ) {
            throw new ValueError('Could not determine phrase gender: no noun found');
        }
    
        // Get the gender of the main noun
        $mainNoun = $words[$mainNounIndex];
        $gender = GenderDetector::detect($mainNoun);
    
        // Store the detected gender
        $this->phraseGender = $gender;
    
        return $gender;
    }
    
    /**
     * Pluralizes compound expressions based on the specified mode
     *
     * @param array<string> $words
     * @param GrammaticalCase $grammaticalCase
     * @param PluralizationMode $mode
     * @return string
     */
    private function pluralizeCompoundExpression(
        array $words,
        GrammaticalCase $grammaticalCase,
        PluralizationMode $mode
    ): string
    {
        if ($mode === PluralizationMode::ALL_WORDS) {
            $mainNounIndex = $this->findMainNoun($words);
            $pluralizedWords = [];
            foreach ($words as $index => $word) {
                if (InvariableWordDetector::shouldNotBePluralized($word)) {
                    // Keep invariable words unchanged
                    $pluralizedWords[] = $word;
                } elseif ($mainNounIndex !== null && $index > $mainNounIndex) {
                    // Words after main noun: likely in genitive construction
                    try {
                        $pluralizedWords[] = $this->pluralizeDependentWordInGenitive($word);
                    } catch (Throwable) {
                        $pluralizedWords[] = $word;
                    }
                } else {
                    try {
                        $pluralizedWords[] = $this->pluralizeWord($word, $grammaticalCase);
                    } catch (Throwable) {
                        // If pluralization fails, keep the original word
                        $pluralizedWords[] = $word;
                    }
                }
            }
            return implode(' ', $pluralizedWords);
        }
        
        // MAIN_WORD_ONLY mode (default)
        $mainNounIndex = $this->findMainNoun($words);
        
        if ($mainNounIndex === null) {
            // No main noun found, keep all words unchanged in MAIN_WORD_ONLY mode
            return implode(' ', $words);
        }
        
        $pluralizedWords = [];
        foreach ($words as $index => $word) {
            if ($index === $mainNounIndex) {
                // Pluralize the main noun
                try {
                    $pluralizedWords[] = $this->pluralizeWord($word, $grammaticalCase);
                } catch (Throwable) {
                    $pluralizedWords[] = $word;
                }
            } else {
                // Check if this word should be pluralized based on its relationship to the main noun
                $pluralizedWords[] = $this->handleDependentWord(
                    $word,
                    $index,
                    $mainNounIndex,
                    $words,
                    $grammaticalCase
                );
            }
        }
        
        return implode(' ', $pluralizedWords);
    }
    
    /**
     * Handles dependent words in compound expressions
     *
     * @param string $word
     * @param int $currentIndex
     * @param int $mainNounIndex
     * @param array<string> $words
     * @param GrammaticalCase $grammaticalCase
     * @return string
     */
    private function handleDependentWord(
        string $word,
        int $currentIndex,
        int $mainNounIndex,
        array $words,
        GrammaticalCase $grammaticalCase
    ): string
    {
        // First check if the word should not be pluralized at all (invariable words)
        if (InvariableWordDetector::shouldNotBePluralized($word)) {
            return $word;
        }

        try {
            $speechPart = SpeechPartDetector::detect(mb_strtolower($word));
            
            // If it's an adjective that modifies the main noun, pluralize it
            if (
                $speechPart->isAdjective()
                && $this->isAdjectiveModifyingNoun($currentIndex, $mainNounIndex)
            ) {
                return $this->pluralizeWord($word, $grammaticalCase);
            }
            
            // For dependent nouns in genitive case constructions, keep them unchanged
            // Examples: "протокол доступа" -> "протоколы доступа" (доступа stays unchanged)
            if (
                $speechPart->isNoun()
                && $this->isDependentNounInGenitive($currentIndex, $mainNounIndex, $words)
            ) {
                return $word;
            }
            
            // Default: don't change dependent words
            return $word;
        } catch (Exception) {
            // If we can't determine the speech part, keep the word unchanged
            return $word;
        }
    }
    
    /**
     * Checks if an adjective is modifying a noun
     *
     * @param int $adjectiveIndex
     * @param int $nounIndex
     * @return bool
     */
    private function isAdjectiveModifyingNoun(int $adjectiveIndex, int $nounIndex): bool
    {
        // In Russian, adjectives usually come before the noun they modify
        return $adjectiveIndex < $nounIndex && ($nounIndex - $adjectiveIndex) <= 2;
    }
    
    /**
     * Checks if a noun is in a dependent genitive case construction
     *
     * @param int $currentIndex
     * @param int $mainNounIndex
     * @param array $words
     * @return bool
     */
    private function isDependentNounInGenitive(int $currentIndex, int $mainNounIndex, array $words): bool
    {
        // In Russian, genitive constructions typically have the dependent noun after the main noun
        // Examples: "протокол доступа", "источник обращения"
        if ( $currentIndex <= $mainNounIndex ) {
            return false;
        }
        
        $word = mb_strtolower($words[$currentIndex]);
        
        // Special cases for words that are commonly in genitive in compound expressions
        // @fixme load from reference file
        $genitiveWords = [
            'доступа', 'обращения', 'влияния', 'изменения', 'статуса', 'протокола',
            'источника', 'степени', 'запроса', 'изменение'
        ];
        
        if (in_array($word, $genitiveWords)) {
            return true;
        }
        
        // Check for typical genitive endings for masculine/neuter nouns
        // @fixme extract from Ruflector class into a separate utility
        if (
            'а' === mb_substr($word, -1)
            || 'я' === mb_substr($word, -1)
        ) {
            return true;
        }
        
        // Check for genitive endings for feminine nouns
        // @fixme extract from Ruflector class into a separate utility
        if (
            'ы' === mb_substr($word, -1)
            || 'и' === mb_substr($word, -1)
        ) {
            // But make sure it's not a nominative plural that looks like genitive
            // This is a simplified check - in a real implementation, we'd need more sophisticated logic
            $penultimate = mb_strlen($word) > 1 ? mb_substr($word, -2, 1) : '';
            if ( in_array($penultimate, ['н', 'т', 'к', 'г', 'х', 'ж', 'ч', 'ш', 'щ']) ) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Detects the main noun in a compound expression
     *
     * @param string[] $words
     * @return int|null
     */
    private function findMainNoun(array $words): ?int
    {
        // In Russian compound expressions, the main noun is typically the first noun
        // Examples: "протокол доступа" (main: протокол), "источник обращения" (main: источник)
        for ( $i = 0; $i < count($words); $i++ ) {
            try {
                $speechPart = SpeechPartDetector::detect($words[$i]);
                
                // First noun found is typically the main noun
                if ($speechPart->isNoun()) {
                    return $i;
                }
            } catch (ValueError $e) {
                // Skip words we can't identify
                continue;
            }
        }
        
        return null;
    }
    
    /**
     * Singularizes a Russian word or phrase
     *
     * @param string $text
     * @return string
     */
    public function singularize(string $text): string
    {
        try {
            $words = preg_split('/\s+/', $text);
    
            $singularizedWords = [];
    
            foreach ( $words as $word ) {
                $singularizedWords[] = $this->applySingularRules($word);
            }
    
            return implode(' ', $singularizedWords);
        } catch (Throwable) {
            // If any error occurs, return the original text
            return $text;
        }
    }
    
    /**
     * Applies pluralization rules to a single word
     *
     * @param string $word
     * @param GrammaticalCase $grammaticalCase
     * @return string
     * @throws JsonException
     */
    private function applyPluralRules(
        string $word,
        GrammaticalCase $grammaticalCase = GrammaticalCase::NOMINATIVE
    ): string
    {
        $lowerWord = mb_strtolower($word);
    
        try {
            $speechPart = SpeechPartDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
        
        if ($speechPart->isAdjective()) {
            return $this->pluralizeAdjective($word);
        }
        
        try {
            $gender = GenderDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
        
        if ( $speechPart->isNoun() && $this->isAlwaysSingularNoun($word) ) {
            return $word; // Always singular nouns
        }
        
        if ( $grammaticalCase->isGenitive() ) {
            return GrammaticalCaseConverter::nominativeToGenitivePlural($word, $gender);
        }

        if ( $special = $this->getSpecial($word) ) {
            return $special;
        }
    
        // Handle nouns
        $rules = (new PluralRules())
            ->setGender($gender)
            ->setGrammaticalCase($grammaticalCase)
            ->setSpeechPart($speechPart)
            ->getRules()
        ;
    
        foreach ( $rules as $search => $replace ) {
            $result = preg_replace("/$search$/u", $replace, $word, 1, $count);
            if ( $count > 0 ) {
                return $result;
            }
        }
    
        return $word;
    }
    
    /**
     * Pluralizes adjectives based on their endings
     *
     * @param string $adjective
     * @return string
     */
    private function pluralizeAdjective(string $adjective): string
    {
        $lowerAdjective = mb_strtolower($adjective);
        
        // Russian adjective plural forms
        $rules = [
            // Masculine endings
            'ый' => 'ые',
            'ий' => 'ие', 
            'ой' => 'ые',
            
            // Feminine endings
            'ая' => 'ые',
            'яя' => 'ие',
            
            // Neuter endings
            'ое' => 'ые',
            'ее' => 'ие',
        ];
        
        foreach ( $rules as $singular => $plural ) {
            if ( mb_substr($lowerAdjective, -mb_strlen($singular)) === $singular ) {
                $stem = mb_substr($adjective, 0, -mb_strlen($singular));
                $result = $stem . $plural;
                return $this->preserveCase($adjective, $result);
            }
        }
        
        return $adjective;
    }
    
    /**
     * Applies singularization rules to a single word
     *
     * @param string $word
     * @return string
     */
    private function applySingularRules(string $word): string
    {
        $lowerWord = mb_strtolower($word);
    
        if ( in_array($lowerWord, self::ALWAYS_PLURAL) ) {
            return $word;
        }
        
        try {
            $speechPart = SpeechPartDetector::detect($lowerWord);
            $gender = GenderDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
    
        if ( $speechPart->isNoun() ) {
            $lowerEnding = mb_substr($lowerWord, -1);
            $originalEnding = mb_substr($word, -1);
        
            if ( $gender->isNeuter() ) {
                if ($lowerEnding === 'а' && mb_strlen($word) >= 1) {
                    $singular = mb_substr($word, 0, -1) . 'о';
                    return $this->preserveCase($word, $singular);
                } elseif ($lowerEnding === 'я' && mb_strlen($word) >= 1) {
                    $singular = mb_substr($word, 0, -1) . 'е';
                    return $this->preserveCase($word, $singular);
                }
            }
        
            if ( $gender->isMasculine() ) {
                if ($lowerEnding === 'ы' && mb_strlen($word) >= 1) {
                    $singular = mb_substr($word, 0, -1);
                    return $this->preserveCase($word, $singular);
                } elseif ($lowerEnding === 'и' && mb_strlen($word) >= 1) {
                    $stem = mb_substr($word, 0, -1);
                    $lastChar = mb_substr($stem, -1);
                    $singular = $stem . ($this->isConsonant($lastChar) ? 'ь' : 'й');
                    return $this->preserveCase($word, $singular);
                }
            }
        
            if ( $gender->isFeminine() ) {
                if (($lowerEnding === 'ы' || $lowerEnding === 'и') && mb_strlen($word) >= 1) {
                    $singular = mb_substr($word, 0, -1) . 'а';
                    return $this->preserveCase($word, $singular);
                }
            }
        } elseif ($speechPart->isAdjective()) {
            $lowerEnding = mb_substr($lowerWord, -2);
            if (in_array($lowerEnding, ['ые', 'ие']) && mb_strlen($word) >= 2) {
                $stem = mb_substr($word, 0, -2);
                switch ($gender) {
                    case Gender::MASCULINE:
                        $ending = $lowerEnding === 'ые' ? 'ый' : 'ий';
                        $singular = $stem . $ending;
                        break;
                    case Gender::FEMININE:
                        $ending = $lowerEnding === 'ые' ? 'ая' : 'яя';
                        $singular = $stem . $ending;
                        break;
                    case Gender::NEUTER:
                        $ending = $lowerEnding === 'ые' ? 'ое' : 'ее';
                        $singular = $stem . $ending;
                        break;
                    default:
                        return $word;
                }
                return $this->preserveCase($word, $singular);
            }
        }
    
        return $word;
    }
    
    /**
     * Pluralizes a dependent word that is likely in genitive case
     *
     * @param string $word
     * @return string
     */
    private function pluralizeDependentWordInGenitive(string $word): string
    {
        $lowerWord = mb_strtolower($word);
        
        // If already in genitive plural form, keep unchanged
        if ( $this->isAlreadyGenitivePlural($lowerWord) ) {
            return $word;
        }
        
        // Try direct genitive singular → plural conversion from reference data
        $converted = GrammaticalCaseConverter::genitivesSingularToPlural($lowerWord);
        if ( $converted !== null ) {
            return $this->preserveCase($word, $converted);
        }
        
        // Handle adjective genitive forms: -ой → -ых, -ей → -их
        $lastTwo = mb_substr($lowerWord, -2);
        if ( $lastTwo === 'ой' || $lastTwo === 'ей' ) {
            try {
                $speechPart = SpeechPartDetector::detect($lowerWord);
                if ( $speechPart->isAdjective() ) {
                    $stem = mb_substr($word, 0, -2);
                    $suffix = ($lastTwo === 'ой') ? 'ых' : 'их';
                    return $this->preserveCase($word, $stem . $suffix);
                }
            } catch (Throwable) {
            }
        }
        
        // Handle feminine nouns ending in "ы" (genitive singular of "-а" nouns)
        if ( mb_substr($lowerWord, -1) === 'ы' ) {
            $stem = mb_substr($word, 0, -1);
            return $this->preserveCase($word, $stem);
        }
        
        // Fall back to case-aware pluralization
        return $this->pluralizeWordWithCaseAwareness($word);
    }
    
    /**
     * Checks if a word is already in genitive plural form
     *
     * @param string $word
     * @return bool
     */
    private function isAlreadyGenitivePlural(string $word): bool
    {
        $lastTwo = mb_substr($word, -2);
        return in_array($lastTwo, ['ов', 'ев', 'ей', 'их', 'ых'], true);
    }
    
    /**
     * @param string $original
     * @param string $modified
     * @return string
     */
    private function preserveCase(string $original, string $modified): string
    {
        if ( mb_strtoupper($original) === $original ) {
            return mb_strtoupper($modified);
        } elseif (mb_convert_case($original, MB_CASE_TITLE, 'UTF-8') === $original) {
            return mb_convert_case($modified, MB_CASE_TITLE, 'UTF-8');
        }
        return $modified;
    }
    
    /**
     * @param string $char
     * @return bool
     */
    private function isConsonant(string $char): bool
    {
        $vowels = ['а', 'е', 'ё', 'и', 'о', 'у', 'ы', 'э', 'ю', 'я'];
        return !in_array(mb_strtolower($char), $vowels);
    }
    
    /**
     * @param string $word
     * @return bool
     * @throws JsonException
     */
    private function isAlwaysSingularNoun(string $word): bool
    {
        $lowerWord = mb_strtolower($word);
        $file = __DIR__ . '/reference/nouns/always_singular_nouns.json5';
        
        if ( !$content = file_get_contents($file) ) {
            return false;
        }
        
        $alwaysSingularNouns = \json5_decode($content, true, 512);
        
        if ( in_array($lowerWord, $alwaysSingularNouns, true ) ) {
            return true;
        }
        
        return false;
    }
    
    /**
     * @param string $word
     * @return bool|string
     * @throws JsonException
     */
    private function getSpecial(string $word): bool|string
    {
        $lowerWord = mb_strtolower($word);
        $file = __DIR__ . '/reference/nouns/special_masculine_plural_forms.json5';
    
        if ( !$content = file_get_contents($file) ) {
            return false;
        }
    
        $specialMasculineWords = \json5_decode($content, true, 512);
    
        if ( array_key_exists($lowerWord, $specialMasculineWords) ) {
            return $specialMasculineWords[$lowerWord];
        }
    
        return false;
    }
}
