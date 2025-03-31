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
    
    // @todo implement is methods for other cases
}