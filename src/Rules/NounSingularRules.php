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
    ];
    
    public const FEMININE = [
        'nominative' => [
            'цы'    => 'ца',
            'и' => 'а',
            //'и' => 'я',
        ]
    ];
    
    public const NEUTER = [
        'nominative' => [
            'я' => 'е',
            'а' => 'о',
        ]
    ];
}