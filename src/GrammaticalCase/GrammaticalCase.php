<?php
declare(strict_types=1);

namespace Ruflector\GrammaticalCase;

/**
 * List of grammatical cases for russian language
 */
enum GrammaticalCase: string
{
    // именительный
    case NOMINATIVE = 'nominative';

    // родительный
    case GENITIVE = 'genitive';

    // дательный
    case DATIVE = 'dative';

    // винительный
    case ACCUSATIVE = 'accusative';

    // творительный
    case INSTRUMENTAL = 'instrumental';

    // предложный
    case PREPOSITIONAL = 'prepositional';
    
    /**
     * @return bool
     */
    public function isNominative(): bool
    {
        return $this === self::NOMINATIVE;
    }
    
    /**
     * @return bool
     */
    public function isGenitive(): bool
    {
        return $this === self::GENITIVE;
    }
    
    /**
     * @return bool
     */
    public function isDative(): bool
    {
        return $this === self::DATIVE;
    }
    
    /**
     * @return bool
     */
    public function isAccusative(): bool
    {
        return $this === self::ACCUSATIVE;
    }
    
    /**
     * @return bool
     */
    public function isInstrumental(): bool
    {
        return $this === self::INSTRUMENTAL;
    }
    
    /**
     * @return bool
     */
    public function isPrepositional(): bool
    {
        return $this === self::PREPOSITIONAL;
    }
    
    /**
     * @param GrammaticalCase $case
     * @return bool
     */
    public function isCase(GrammaticalCase $case): bool
    {
        return $this === $case;
    }
}