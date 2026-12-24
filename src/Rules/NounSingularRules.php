<?php
declare(strict_types=1);

namespace Ruflector\Rules;

/**
 * Правила склонения существительных в единственное число
 */
class NounSingularRules
{
    public const MASCULINE = [
        'nominative' => [
            'ки' => 'к',
            'вы' => 'в',
            'ты' => 'т',
            'ды' => 'д',
        ],
        'genitive' => [
            '[йь]' => 'я',
            '([бвгджзклмнпрстфхцчшщ])' => '$1а',
        ],
    ];
    
    public const FEMININE = [
        'nominative' => [
            'цы'    => 'ца',
            'и' => 'а',
            //'и' => 'я',
        ],
        'genitive' => [
            '([гкхжчшщ])а' => '$1и',
            'а' => 'ы',
            '[яь]' => 'и',
        ],
    ];
    
    public const NEUTER = [
        'nominative' => [
            'я' => 'е',
            'а' => 'о',
        ],
        'genitive' => [
            'мя' => 'мени',
            'це' => 'ца',
            'е' => 'я',
            'о' => 'а',
        ],
    ];
}
