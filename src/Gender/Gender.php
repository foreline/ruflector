<?php
declare(strict_types=1);

namespace Ruflector\Gender;

/**
 * Grammatical gender list in russian language
 */
enum Gender: string
{
    case MASCULINE = 'masculine'; // мужской род
    case FEMININE = 'feminine'; // женский род
    case NEUTER = 'neuter'; // неопределенный род
}