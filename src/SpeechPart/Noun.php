<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 *
 */
class Noun
{
    public const MASCULINE_ENDINGS = [
        // Consonants (most common)
        '[^аеиоуыэюя]$',
        // Special endings
        'ть$',
        'й$',
        'ь$'
    ];
    
    public const FEMININE_ENDINGS = [
        'а$',
        'я$',
        'ь$', // Special case requiring memorization
        'ия$',
        'ость$'
    ];
    
    public const NEUTER_ENDINGS = [
        'о$',
        'е$',
        'ие$',
        'мя$'
    ];
    
    public const NOUN_PATTERNS = [
        // Common noun endings
        'а$',      // Feminine nouns (мама, книга)
        'о$',      // Neuter nouns (окно, море)
        '[бвгджзклмнпрстфхцчшщ]$',  // Masculine consonant-ending nouns
        'ь$',      // Masculine soft-sign ending nouns
        'й$',      // Masculine й-ending nouns
        'ть$',     // Feminine ть-ending nouns
    ];
    
    /** Legacy list retained for compatibility. Gender detection uses special_masculine_words.json5. */
    public const SPECIAL_MASCULINE_WORDS = [
        'дедушка', // grandfather
        'мужчина', // man
        'дядя',    // uncle
        'папа',    // dad
    ];
    
    /**
     * @param string $word
     * @return bool
     */
    public static function isNoun(string $word): bool
    {
        // @todo check for special words
        
        $patterns = array_merge(self::MASCULINE_ENDINGS, self::FEMININE_ENDINGS, self::NEUTER_ENDINGS);
        
        foreach ( $patterns as $pattern ) {
            if ( preg_match("/$pattern/u", $word) ) {
                return true;
            }
        }
        
        return false;
    }
}
