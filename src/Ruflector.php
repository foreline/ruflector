<?php
declare(strict_types=1);

namespace Ruflector;

use Exception;
use JsonException;
use Ruflector\Exception\NotImplementedException;
use Ruflector\Gender\Gender;
use Ruflector\Gender\GenderDetector;
use Ruflector\GrammaticalCase\GrammaticalCase;
use Ruflector\Rules\PluralRules;
use Ruflector\SpeechPart\SpeechPartDetector;
use Throwable;
use ValueError;

/**
 *
 */
class Ruflector
{
    // @fixme load from /src/reference/nouns/always_plural_nouns.json file
    private const ALWAYS_PLURAL = [
        'обои', 'бусы', 'весы',
        // Add more always-plural words here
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
     * Pluralizes a russian language word or phrase
     */
    public function pluralize(string $text, GrammaticalCase $grammaticalCase = GrammaticalCase::NOMINATIVE): string
    {
        try {
            $this->phraseGender = $this->detectPhraseGender($text);
    
            $words = explode(' ', $text);
    
            $pluralizedWords = [];
    
            foreach ( $words as $word ) {
                $pluralizedWords[] = $this->pluralizeWord($word, $grammaticalCase);
            }
    
            return implode(' ', $pluralizedWords);
        } catch (Throwable) {
            return $text;
        }
    }
    
    /**
     * Pluralizes russian language single word
     * @param string $word
     * @param GrammaticalCase $grammaticalCase
     * @return string
     * @throws JsonException
     */
    public function pluralizeWord(string $word, GrammaticalCase $grammaticalCase = GrammaticalCase::NOMINATIVE): string
    {
        return $this->applyPluralRules($word);
    }
    
    /**
     * @param string $phrase
     * @return Gender
     * @throws NotImplementedException
     */
    public function detectPhraseGender(string $phrase): Gender
    {
        if (empty($phrase)) {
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
     * @param array $words
     * @return int|null
     */
    private function findMainNoun(array $words): ?int
    {
        // Start from the end of the phrase to find the main noun
        for ($i = count($words) - 1; $i >= 0; $i--) {
            try {
                $speechPart = SpeechPartDetector::detect($words[$i]);
                
                // Main noun is typically the last noun in the phrase
                if ($speechPart->isNoun()) {
                    return $i;
                }
                
                // Skip adjectives modifying previous nouns
                if ($speechPart->isAdjective() && $i > 0) {
                    continue;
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
     * @param string $word
     * @return string
     * @throws JsonException
     */
    private function applyPluralRules(string $word): string
    {
        $lowerWord = mb_strtolower($word);
    
        try {
            $speechPart = SpeechPartDetector::detect($lowerWord);
            $gender = GenderDetector::detect($lowerWord);
        } catch (Exception $e) {
            return $word;
        }
        
        if ( $speechPart->isNoun() && $this->isAlwaysSingularNoun($word) ) {
            return $word; // Always singular nouns
        }
        
        if ( $special = $this->getSpecial($word) ) {
            return $special;
        }
    
        // Handle masculine nouns
        $rules = (new PluralRules())
            ->setGender($speechPart->isNoun() ? $gender : $this->phraseGender)
            ->setGrammaticalCase(GrammaticalCase::NOMINATIVE)
            ->setSpeechPart($speechPart)
            ->getRules()
        ;
    
        foreach ( $rules as $search => $replace ) {
            $word = preg_replace("/$search$/", $replace, $word);
        }
    
        return $word;
    }
    
    /**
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
        $file = __DIR__ . '/reference/nouns/always_singular_nouns.json';
        
        if ( !$content = file_get_contents($file) ) {
            return false;
        }
        
        $alwaysSingularNouns = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        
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
        $file = __DIR__ . '/reference/nouns/special_masculine_words.json';
    
        if ( !$content = file_get_contents($file) ) {
            return false;
        }
    
        $specialMasculineWords = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    
        if ( array_key_exists($lowerWord, $specialMasculineWords) ) {
            return $specialMasculineWords[$lowerWord];
        }
    
        return false;
    }
}