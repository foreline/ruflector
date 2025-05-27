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
            // После букв г, к, х, ж, ч, ш, щ, ц вместо -ы пишется -и.
            'га'    => 'ги',
            'ка'    => 'ки',
            'ха'    => 'хи',
            'жа'    => 'жи',
            'ча'    => 'чи',
            'ша'    => 'ши',
            'ща'    => 'щи',
            'ца'    => 'цы',
            'а' => 'ы',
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