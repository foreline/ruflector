<?php
declare(strict_types=1);

namespace Ruflector\Rules;

/**
 * Правила склонения существительных по множественное число
 */
class NounPluralRules
{
    public const MASCULINE = [
        'nominative' => [
            'к' => 'ки',
            'в' => 'вы',
            'т' => 'ты',
            'д' => 'ды',
        ],
    ];
    
    public const FEMININE = [
        'nominative' => [
            'ца'    => 'цы',
            'а' => 'и',
            'я' => 'и',
        ]
    ];
    
    public const NEUTER = [
        'nominative' => [
            'е' => 'я',
            'о' => 'а',
        ]
    ];
}