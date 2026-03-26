<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 * @todo
 */
class Adjective
{
    public const ADJECTIVE_PATTERNS = [
        'ый$', // Masculine adjectives
        'ая$', // Feminine adjectives
        'ое$', // Neuter adjectives
        'ий$', // Masculine possessive adjectives
        'ые$', // Plural adjectives (nominative)
        'ее$', // Neuter adjectives (soft, e.g. рабочее)
    ];
    
    private const MASCULINE_ENDINGS = [
        'ий$',
        'ый$',
    ];
    
    private const FEMININE_ENDINGS = [
        'ая$',
    ];
    
    private const NEUTER_ENDINGS = [
        'ое$',
        'ее$',
    ];
    
    private const PLURAL_ENDINGS = [
        'ые$',
    ];
    
    /**
     * @param string $word
     * @return bool
     */
    public static function isAdjective(string $word): bool
    {
        // @todo check for special words
        
        $patterns = array_merge(
            self::MASCULINE_ENDINGS,
            self::FEMININE_ENDINGS,
            self::NEUTER_ENDINGS,
            self::PLURAL_ENDINGS
        );
        
        foreach ( $patterns as $pattern ) {
            if ( preg_match("/$pattern/", $word) ) {
                return true;
            }
        }
        
        return false;
    }
}