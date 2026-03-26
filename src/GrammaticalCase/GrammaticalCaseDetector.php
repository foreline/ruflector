<?php
declare(strict_types=1);

namespace Ruflector\GrammaticalCase;

use Ruflector\Reference\ReferenceDataLoader;
use JsonException;

/**
 * Detects the grammatical case of Russian words
 */
class GrammaticalCaseDetector
{
    /**
     * Detects the grammatical case of a word based on its ending and context
     */
    public static function detect(string $word): GrammaticalCase
    {
        $lowerWord = mb_strtolower($word);
        $ending = mb_substr($lowerWord, -1);
        $lastTwoChars = mb_substr($lowerWord, -2);
        
        // Common genitive singular endings for masculine/neuter nouns
        if ($ending === 'а' || $ending === 'я') {
            // Check if it's likely genitive rather than nominative feminine
            if (self::isLikelyGenitiveMasculineOrNeuter($lowerWord)) {
                return GrammaticalCase::GENITIVE;
            }
        }
        
        // Common genitive singular endings for feminine nouns
        if ($ending === 'ы' || $ending === 'и') {
            // Check context to distinguish from nominative plural
            if (self::isLikelyGenitiveFeminine($lowerWord)) {
                return GrammaticalCase::GENITIVE;
            }
        }
        
        // Prepositional case endings
        if ($ending === 'е' || $ending === 'у' || $ending === 'ю') {
            if (self::isLikelyPrepositional($lowerWord)) {
                return GrammaticalCase::PREPOSITIONAL;
            }
        }
        
        // Default to nominative
        return GrammaticalCase::NOMINATIVE;
    }
    
    /**
     * Checks if a word with 'а'/'я' ending is likely genitive masculine/neuter
     */
    private static function isLikelyGenitiveMasculineOrNeuter(string $word): bool
    {
        try {
            $genitivePatterns = ReferenceDataLoader::getGenitivePatterns();
            $genitiveWords = $genitivePatterns['masculine_neuter_genitive_singular'] ?? [];
            
            if (in_array($word, $genitiveWords, true)) {
                return true;
            }
        } catch (JsonException) {
            // Fall back to minimal hardcoded patterns if JSON loading fails
            $fallbackPatterns = ['доступа', 'обращения', 'влияния'];
            if (in_array($word, $fallbackPatterns, true)) {
                return true;
            }
        }
        
        // Check for typical masculine noun stems that take 'а' in genitive
        $ending = mb_substr($word, -1);
        if ($ending === 'а') {
            // Remove the ending and check if the stem suggests masculine/neuter
            $stem = mb_substr($word, 0, -1);
            $lastChar = mb_substr($stem, -1);
            
            // Consonant endings suggest masculine
            if (preg_match('/[бвгджзйклмнпрстфхцчшщ]$/u', $lastChar)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Checks if a word with 'ы'/'и' ending is likely genitive feminine
     */
    private static function isLikelyGenitiveFeminine(string $word): bool
    {
        // Words ending in 'ьи' are typically genitive singular of '-ья' feminine nouns
        // e.g. статьи (статья), семьи (семья)
        if ( mb_substr($word, -2) === 'ьи' ) {
            return true;
        }

        return false;
    }
    
    /**
     * Checks if a word is likely in prepositional case
     */
    private static function isLikelyPrepositional(string $word): bool
    {
        try {
            $prepositionalPatterns = ReferenceDataLoader::getPrepositionalPatterns();
            $prepositionalWords = $prepositionalPatterns['common_prepositional_words'] ?? [];
            
            return in_array($word, $prepositionalWords, true);
        } catch (JsonException) {
            // Fall back to minimal hardcoded patterns if JSON loading fails
            $fallbackPatterns = ['снегу', 'столе', 'доме'];
            return in_array($word, $fallbackPatterns, true);
        }
    }
}
