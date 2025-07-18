<?php
declare(strict_types=1);

namespace Ruflector\Gender;

use Ruflector\SpeechPart\Noun;
use ValueError;

/**
 * Detects grammatical gender of nouns in russian language
 */
class NounGenderDetector extends GenderDetector
{
    /**
     * @param string $word
     * @return Gender
     */
    public static function detect(string $word): Gender
    {
        self::validateInput($word);
    
        // Check special cases first
        if ( in_array(strtolower($word), Noun::SPECIAL_MASCULINE_WORDS) ) {
            return Gender::MASCULINE;
        }
    
        // Remove case endings if present
        $baseForm = self::getBaseForm($word);        // Check endings in order of priority (specific patterns first)
    
        foreach ( Noun::NEUTER_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $baseForm) ) {
                return Gender::NEUTER;
            }
        }

        foreach ( Noun::FEMININE_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $baseForm) ) {
                return Gender::FEMININE;
            }
        }
        
        foreach ( Noun::MASCULINE_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $baseForm) ) {
                return Gender::MASCULINE;
            }
        }
    
        throw new ValueError("Unable to determine gender for word: $word");
    }
    
    /**
     * @param string $word
     * @return string
     */
    private static function getBaseForm(string $word): string
    {
        // @fixme
        return $word;
        // Remove common case endings
        return preg_replace('/(а|и|ы|ом|ой|ю)$/', '', $word);
    }
}