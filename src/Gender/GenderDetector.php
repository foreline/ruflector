<?php
declare(strict_types=1);

namespace Ruflector\Gender;

use Ruflector\Exception\NotImplementedException;
use Ruflector\SpeechPart\SpeechPart;
use Ruflector\SpeechPart\SpeechPartDetector;
use ValueError;

/**
 * Detects grammatical gender for russian language
 */
class GenderDetector
{
    /**
     * @param string $word
     * @return Gender
     * @throws NotImplementedException
     */
    public static function detect(string $word): Gender
    {
        return match ( SpeechPartDetector::detect($word) ) {
            SpeechPart::NOUN        => NounGenderDetector::detect($word),
            //SpeechPart::ADJECTIVE   => AdjectiveGenderDetector::detect($word),
            default                 => throw new NotImplementedException(
                sprintf('Not implemented for speech part: %s',
                    SpeechPartDetector::detect($word)->value
                )
            )
        };
    }
    
    /**
     * @param string $word
     * @return bool
     * @throws NotImplementedException
     */
    public static function isFeminine(string $word): bool
    {
        return Gender::FEMININE === self::detect($word);
    }
    
    /**
     * @param string $word
     * @return bool
     * @throws NotImplementedException
     */
    public static function isMasculine(string $word): bool
    {
        return Gender::MASCULINE === self::detect($word);
    }
    
    /**
     * @param string $word
     * @return bool
     * @throws NotImplementedException
     */
    public static function isNeuter(string $word): bool
    {
        return Gender::NEUTER === self::detect($word);
    }
    
    /**
     * @param string $word
     * @return void
     */
    protected static function validateInput(string $word): void
    {
        if ( empty(trim($word)) ) {
            throw new ValueError('Word cannot be empty');
        }
    }
}