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
    
        // Remove last two letters for adjective analysis
        $stem = substr($word, 0, -2);
    
        // Apply gender-specific endings
        switch ( $nounGender ) {
            case Gender::MASCULINE->value:
                return Gender::MASCULINE;
            case Gender::FEMININE->value:
                return Gender::FEMININE;
            case Gender::NEUTER->value:
                return Gender::NEUTER;
        }
    
        throw new ValueError("Invalid noun gender specified");
    }
}