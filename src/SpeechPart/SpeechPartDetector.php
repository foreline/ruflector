<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

use ReflectionClass;
use ValueError;

/**
 * Detects parts of speech for Russian words
 */
class SpeechPartDetector
{
    /**
     * Detects the part of speech for a russian word
     *
     * @param string $word
     * @return SpeechPart
     */
    public static function detect(string $word): SpeechPart
    {
        self::validateInput($word);
    
        // Remove case endings for analysis
        $baseForm = mb_strtolower(self::getBaseForm($word));
    
        // Check compound words first
        /*if ( self::isCompoundWord($baseForm) ) {
            return SpeechPart::COMPOUND;
        }*/
        
        $patterns = self::getSpeechPartPatterns();
    
        // Check each part of speech in priority order
        foreach ( $patterns as $pattern => $_ ) {
            if ( preg_match("/$pattern/", $baseForm) ) {
                return self::getSpeechPartFromPattern($pattern);
            }
        }
    
        // If no pattern matches, throw an exception
        throw new ValueError("Unable to determine part of speech for word: $word");
    }
    
    /**
     * Validates the input string
     *
     * @param string $word The word to validate
     */
    private static function validateInput(string $word): void
    {
        if (empty(trim($word))) {
            throw new ValueError('Word cannot be empty');
        }
    }
    
    /**
     * Removes case endings for analysis
     *
     * @param string $word The word to process
     * @return string The base form of the word
     */
    private static function getBaseForm(string $word): string
    {
        // Remove common case endings
        return preg_replace('/(а|и|ы|ом|ой|ю)$/', '', $word);
    }
    
    /**
     * Determines if a word is compound
     *
     * @param string $word The word to check
     * @return bool True if the word is compound, false otherwise
     */
    private static function isCompoundWord(string $word): bool
    {
        // Check for compound word markers
        return str_contains($word, '-') || preg_match('/[а-я]{2,}[ио]([а-я]+)$/', $word);
    }
    
    /**
     * Maps pattern matches to speech parts
     *
     * @param string $pattern The matched pattern
     * @return SpeechPart The corresponding part of speech
     */
    private static function getSpeechPartFromPattern(string $pattern): SpeechPart
    {
        return match(true) {
            str_ends_with($pattern, 'а$') || str_ends_with($pattern, 'о$') => SpeechPart::NOUN,
            str_ends_with($pattern, 'ый$') => SpeechPart::ADJECTIVE,
            str_ends_with($pattern, 'один$') => SpeechPart::NUMERAL,
            str_ends_with($pattern, 'он$') || str_ends_with($pattern, 'она$') => SpeechPart::PRONOUN,
            str_ends_with($pattern, 'ить$') => SpeechPart::VERB,
            str_ends_with($pattern, 'ущий$') => SpeechPart::PARTICIPLE,
            str_ends_with($pattern, 'а$') && !str_ends_with($pattern, 'ая$') => SpeechPart::ADVERBIAL_PARTICIPLE,
            str_ends_with($pattern, 'о$') && !str_ends_with($pattern, 'ый$') => SpeechPart::ADVERB,
            default => throw new ValueError("Unable to determine speech part from pattern: $pattern"),
        };
    }
    
    /**
     * @return string[]
     */
    private static function getSpeechPartPatterns(): array
    {
        $patterns = [];
    
        $patterns[] = (new ReflectionClass(Noun::class))->getConstants();
        $patterns[] = (new ReflectionClass(Adjective::class))->getConstants();
        
        // @todo other speech parts
        
        return $patterns;
    }
}