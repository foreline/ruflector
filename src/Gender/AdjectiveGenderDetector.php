<?php
declare(strict_types=1);

namespace Ruflector\Gender;

use ValueError;

/**
 * Detects grammatical gender of adjectives in russian language
 */
class AdjectiveGenderDetector extends GenderDetector
{
    /**
     * @param string $word
     * @return Gender
     */
    public static function detect(string $word): Gender
    {
        self::validateInput($word);
    
        $lowerWord = mb_strtolower($word);
    
        // Detect gender based on adjective endings
        if ( preg_match('/(ый|ий|ой)$/u', $lowerWord) ) {
            return Gender::MASCULINE;
        }
    
        if ( preg_match('/(ая|яя)$/u', $lowerWord) ) {
            return Gender::FEMININE;
        }
    
        if ( preg_match('/(ое|ее)$/u', $lowerWord) ) {
            return Gender::NEUTER;
        }
    
        throw new ValueError("Unable to determine gender for adjective: $word");
    }
}