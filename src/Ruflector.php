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
use Ruflector\Rules\NounSingularRules;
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
        if ( $parts === false ) {
            return $nominativeSingular;
        }

        $governed = Preposition::governedWords($parts);
        $adjectives = [];
        foreach ( $parts as $index => $word ) {
            if ( isset($governed[$index]) || !preg_match('/^[а-яё-]+$/iu', $word) || Preposition::isPreposition($word) ) {
                continue;
            }

            $lower = mb_strtolower($word);
            if ( Adjective::isModifier($lower, $parts[$index + 2] ?? '') ) {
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
                $parts[$position] = $this->pluralizeAdjective(
                    $parts[$position],
                    $nominative ? GrammaticalCase::NOMINATIVE : GrammaticalCase::GENITIVE
                );
            }
            break;
        }

        return implode('', $parts);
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
        $words = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ( $words === false ) {
            return $text;
        }
        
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
            return implode('', $pluralizedWords);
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
     * @throws JsonException
     * @throws ValueError
     */
    public function detectPhraseGender(string $phrase): Gender
    {
        if ( empty($phrase) ) {
            throw new ValueError('Empty phrase');
        }
    
        // Split the text into words
        $words = preg_split('/(\s+)/u', trim($phrase), -1, PREG_SPLIT_DELIM_CAPTURE);
        if ( $words === false ) {
            throw new ValueError('Invalid UTF-8 phrase');
        }
    
        // Find the main noun in the phrase
        $mainNounIndex = $this->findMainNoun($words, Preposition::governedWords($words));
    
        if ( $mainNounIndex === null ) {
            throw new ValueError('Could not determine phrase gender: no noun found');
        }
    
        return GenderDetector::detect($words[$mainNounIndex]);
    }
    
    /**
     * Pluralizes compound expressions based on the specified mode
     *
     * @param string[] $words Alternating words and whitespace.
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
        $governed = Preposition::governedWords($words);
        $mainNounIndex = $this->findMainNoun($words, $governed);
        for ( $index = 0; $index < count($words); $index += 2 ) {
            $word = $words[$index];
            if ( InvariableWordDetector::shouldNotBePluralized($word) ) {
                continue;
            }

            try {
                $afterPreposition = isset($governed[$index]);
                if ( $afterPreposition ) {
                    if ( $mode === PluralizationMode::MAIN_WORD_ONLY ) {
                        continue;
                    }
                    $plural = $this->pluralizeGovernedWord(
                        $word, $governed[$index], $words[$index + 2] ?? '', isset($governed[$index + 2])
                    );
                    if ( $plural !== null ) {
                        $words[$index] = $plural;
                        continue;
                    }
                }

                if ( $mainNounIndex !== null && $index < $mainNounIndex &&
                    Adjective::isModifier($word, $words[$index + 2]) ) {
                    $words[$index] = $this->pluralizeAdjective($word, $grammaticalCase);
                } elseif ( $mainNounIndex === $index ) {
                    $words[$index] = $this->pluralizeWord($word, $grammaticalCase);
                } elseif ( $mode === PluralizationMode::ALL_WORDS ) {
                    $words[$index] = $mainNounIndex !== null && $index > $mainNounIndex
                        ? $this->pluralizeDependentWordInGenitive($word, $words[$index + 2] ?? '', $afterPreposition)
                        : $this->pluralizeWord($word, $grammaticalCase);
                }
            } catch ( Exception | ValueError ) {
                // Leave unrecognized words in their original positions.
                continue;
            }
        }

        return implode('', $words);
    }

    /** @throws JsonException */
    private function pluralizeGovernedWord(
        string $word,
        string $preposition,
        string $nextWord,
        bool $isModifier
    ): ?string
    {
        if ( Preposition::governsGenitive($preposition) ) {
            return $this->pluralizeDependentWordInGenitive($word, $nextWord, false);
        }
        if ( $isModifier ) {
            return $this->pluralizeAdjective($word, GrammaticalCase::PREPOSITIONAL);
        }

        // Directional в/на can take an inanimate accusative (в музей, на трамвай).
        if ( in_array($preposition, ['в', 'на'], true) && preg_match('/й$/iu', $word) ) {
            return $this->pluralizeWord($word);
        }

        return GrammaticalCaseConverter::pluralizeAfterPreposition($word, $preposition);
    }

    /**
     * Detects the main noun in a compound expression
     *
     * @param string[] $words Alternating words and whitespace.
     * @param array<int, string> $governed Positions belonging to prepositional phrases.
     * @return int|null
     */
    private function findMainNoun(array $words, array $governed): ?int
    {
        // In Russian compound expressions, the main noun is typically the first noun
        // Examples: "протокол доступа" (main: протокол), "источник обращения" (main: источник)
        for ( $i = 0; $i < count($words); $i += 2 ) {
            if ( isset($governed[$i]) ) {
                continue;
            }

            try {
                $speechPart = SpeechPartDetector::detect($words[$i]);
                
                // First noun found is typically the main noun
                if ( $speechPart->isNoun() && !Adjective::isModifier($words[$i], $words[$i + 2] ?? '') ) {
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
        $parts = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ( $parts === false ) {
            return $text;
        }

        try {
            $governed = Preposition::governedWords($parts);
        } catch ( JsonException ) {
            return $text;
        }
        $adjectives = [];
        foreach ( $parts as $index => $word ) {
            if ( isset($governed[$index]) || !preg_match('/^[а-яё-]+$/iu', $word) || Preposition::isPreposition($word) ) {
                continue;
            }

            $lower = mb_strtolower($word);
            if ( ($parts[$index + 2] ?? '') !== '' && preg_match('/(ые|[гкхжчшщ]ие|(?<![аея])ние)$/u', $lower) ) {
                $adjectives[] = $index;
                continue;
            }

            try {
                // Indeclinable heads keep their spelling but their adjectives still agree.
                $indeclinable = ReferenceDataLoader::isIndeclinableNoun($lower);
                $noun = $indeclinable ? $lower : $this->singularizeNoun($lower);
                if ( $noun === null ) {
                    return $text;
                }
                $gender = NounGenderDetector::detect($noun);
            } catch ( JsonException | ValueError ) {
                return $text;
            }

            if ( !$indeclinable ) {
                $parts[$index] = $this->preserveCase($word, $noun);
            }
            foreach ( $adjectives as $position ) {
                $parts[$position] = $this->singularizeAdjective($parts[$position], $gender);
            }

            // A dependent genitive in -ений/-аний can also be plural (листья растений).
            $dependent = $parts[$index + 2] ?? '';
            if ( !$indeclinable && preg_match('/[еа]ний$/iu', $dependent) ) {
                $parts[$index + 2] = $this->preserveCase($dependent, mb_substr($dependent, 0, -1) . 'я');
            }
            break;
        }

        return implode('', $parts);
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
        if ( ReferenceDataLoader::isInvariableNoun($lowerWord) ) {
            return $word;
        }
    
        try {
            $speechPart = SpeechPartDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
        
        if ( $speechPart->isAdjective() ) {
            return $this->pluralizeAdjective($word, $grammaticalCase);
        }
        
        try {
            $gender = GenderDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
        
        if ( in_array($lowerWord, ReferenceDataLoader::load('nouns/always_singular_nouns.json5'), true) ) {
            return $word;
        }
        
        if ( $grammaticalCase->isGenitive() ) {
            return GrammaticalCaseConverter::nominativeToGenitivePlural($word, $gender);
        }

        if ( $grammaticalCase->isNominative() ) {
            $special = ReferenceDataLoader::load('nouns/special_masculine_plural_forms.json5')[$lowerWord] ?? null;
            if ( $special !== null ) {
                return $this->preserveCase($word, $special);
            }

            // Both листья and листы singularize to лист. Keep листы as the default.
            if ( $lowerWord !== 'лист' ) {
                $irregular = ReferenceDataLoader::load('nouns/irregular_singular_forms.json5');
                $plural = array_search($lowerWord === 'ребенок' ? 'ребёнок' : $lowerWord, $irregular, true);
                if ( $plural !== false ) {
                    return $this->preserveCase($word, $plural);
                }
            }
        }
    
        // Handle nouns
        $rules = (new PluralRules())
            ->setGender($gender)
            ->setGrammaticalCase($grammaticalCase)
            ->setSpeechPart($speechPart)
            ->getRules()
        ;
    
        foreach ( $rules as $search => $replace ) {
            $result = preg_replace("/$search$/iu", $replace, $word, 1, $count);
            if ( $count > 0 ) {
                return $this->preserveCase($word, $result);
            }
        }
    
        return $word;
    }
    
    private function pluralizeAdjective(string $word, GrammaticalCase $grammaticalCase): string
    {
        if ( !preg_match('/(ый|ий|ой|ая|яя|ое|ее|ые|ие|ого|его|ей|ом|ем)$/iu', $word, $matches) ) {
            return $word;
        }

        $stem = mb_substr($word, 0, -mb_strlen($matches[1]));
        // Even hard stems take и after velars and sibilants: русские, больших.
        $soft = preg_match('/(ий|яя|ее|ие|его|ей|ем)$/iu', $word) || preg_match('/[гкхжчшщ]$/iu', $stem);
        $ending = $soft ? 'и' : 'ы';
        $ending .= $grammaticalCase->isGenitive() || $grammaticalCase->isPrepositional() ? 'х' : 'е';

        return $this->preserveCase($word, $stem . $ending);
    }

    /**
     * @param string $word Lowercase nominative plural.
     * @return string|null Singular noun, or null if no transformation is known.
     * @throws JsonException
     */
    private function singularizeNoun(string $word): ?string
    {
        if ( in_array($word, ReferenceDataLoader::load('nouns/always_plural_nouns.json5'), true) ) {
            return null;
        }

        $irregular = ReferenceDataLoader::load('nouns/irregular_singular_forms.json5');
        if ( isset($irregular[$word]) ) {
            return $irregular[$word];
        }

        $special = array_search($word, ReferenceDataLoader::load('nouns/special_masculine_plural_forms.json5'), true);
        if ( $special !== false ) {
            return $special;
        }

        foreach ( NounSingularRules::FROM_NOMINATIVE_PLURAL as $pattern => $replacement ) {
            $result = preg_replace("/$pattern$/u", $replacement, $word, 1, $count);
            if ( $count > 0 ) {
                return $result;
            }
        }

        return null;
    }

    private function singularizeAdjective(string $word, Gender $gender): string
    {
        $stem = mb_substr($word, 0, -2);
        $endsInIe = preg_match('/ие$/iu', $word);
        $soft = $endsInIe && !preg_match('/[гкхжчшщ]$/iu', $stem);
        // Stress distinguishes большое from хорошее and большой from хороший.
        $stressed = preg_match('/^(больш|небольш|прост|пуст|молод|дорог|плох|втор|типов)$/iu', $stem);
        $ending = match ( $gender ) {
            Gender::MASCULINE => $stressed ? 'ой' : ($endsInIe ? 'ий' : 'ый'),
            Gender::FEMININE => $soft ? 'яя' : 'ая',
            Gender::NEUTER => !$stressed && ($soft || preg_match('/[жчшщ]$/iu', $stem)) ? 'ее' : 'ое',
        };

        return $this->preserveCase($word, $stem . $ending);
    }

    /**
     * Pluralizes a dependent word that is likely in genitive case
     *
     * @param string $word
     * @param string $nextWord
     * @param bool $afterPreposition
     * @return string
     * @throws JsonException
     */
    private function pluralizeDependentWordInGenitive(string $word, string $nextWord, bool $afterPreposition): string
    {
        $lowerWord = mb_strtolower($word);

        if ( ReferenceDataLoader::isInvariableNoun($lowerWord) ) {
            return $word;
        }

        // Known plural nouns (дней, корней) take priority over adjectives in -ней.
        if ( str_ends_with($lowerWord, 'ней') &&
            in_array($lowerWord, ReferenceDataLoader::load('nouns/quantification_exceptions.json5')['genitive_plural'], true) ) {
            return $word;
        }

        if ( Adjective::isGenitiveModifier($lowerWord, $nextWord) ) {
            return $this->pluralizeAdjective($word, GrammaticalCase::GENITIVE);
        }

        if ( $this->isAlreadyGenitivePlural($lowerWord, $afterPreposition) ) {
            return $word;
        }
        
        // Try direct genitive singular → plural conversion from reference data
        $converted = GrammaticalCaseConverter::genitivesSingularToPlural($lowerWord);
        if ( $converted !== null ) {
            return $this->preserveCase($word, $converted);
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
     * @param bool $afterPreposition
     * @return bool
     */
    private function isAlreadyGenitivePlural(string $word, bool $afterPreposition): bool
    {
        // A bare consonant can mark a zero genitive plural (набор задач, вид окон).
        // After a preposition it can instead be accusative (запрос на документ).
        if ( !$afterPreposition && preg_match('/(?:ий|[бвгджзклмнпрстфхцчшщ])$/u', $word) ) {
            return true;
        }

        return (bool)preg_match('/(?:ов|ев|ей|их|ых|[нт]ий)$/u', $word);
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
}
