<?php
declare(strict_types=1);

namespace Ruflector\Gender;

/**
 * Grammatical gender list in russian language
 */
enum Gender: string
{
    // мужской род
    case MASCULINE = 'masculine';
    // женский род
    case FEMININE = 'feminine';
    // неопределенный род
    case NEUTER = 'neuter';
    
    /**
     * Checks if current grammatical gender is masculine
     * @return bool
     */
    public function isMasculine(): bool
    {
        return $this === self::MASCULINE;
    }
    
    /**
     * Checks if current grammatical gender is feminine
     * @return bool
     */
    public function isFeminine(): bool
    {
        return $this === self::FEMININE;
    }
    
    /**
     * Checks if current grammatical gender is neuter
     * @return bool
     */
    public function isNeuter(): bool
    {
        return $this === self::NEUTER;
    }
}