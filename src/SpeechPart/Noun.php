<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 *
 */
class Noun
{
    public const NOUN_PATTERNS = [
        // Common noun endings
        'а$' => true,      // Feminine nouns (мама, книга)
        'о$' => true,      // Neuter nouns (окно, море)
        '[бвгджзклмнпрстфхцчшщ]$' => true,  // Masculine consonant-ending nouns
        'ь$' => true,      // Masculine soft-sign ending nouns
        'й$' => true,      // Masculine й-ending nouns
        'ть$' => true,     // Feminine ть-ending nouns
    ];
    
    public const MASCULINE_ENDINGS = [
        // Consonants (most common)
        '[^аеиоуыэюя]',
        // Special endings
        'ть',
        'й',
        'ь'
    ];
    
    public const FEMININE_ENDINGS = [
        'а',
        'я',
        'ь', // Special case requiring memorization
        'ия',
        'ость'
    ];
    
    public const NEUTER_ENDINGS = [
        'о',
        'е',
        'ие',
        'мя'
    ];
    
    // @fixme get from /src/reference/nouns/special_masculine_words.json5 file
    public const SPECIAL_MASCULINE_WORDS = [
        'дедушка', // grandfather
        'мужчина', // man
        'дядя',    // uncle
        'папа'     // dad
    ];
}