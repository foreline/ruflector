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
            // Special cases for masculine nouns that take 'а' instead of 'ы'
            'дом' => 'дома',
            'лес' => 'леса', 
            'глаз' => 'глаза',
            'город' => 'города',
            'голос' => 'голоса',
            'учитель' => 'учителя',
            'доктор' => 'доктора',
            // Specific consonant endings that take 'и' instead of 'ы'
            'г' => 'ги',
            'к' => 'ки', 
            'х' => 'хи',
            'ж' => 'жи',
            'ч' => 'чи',
            'ш' => 'ши',
            'щ' => 'щи',
            'ц' => 'цы',
            // Special handling for foreign words ending in 'с'
            'ус' => 'усы',
            'ос' => 'осы',
            // General rule for most consonant endings (must come after specific ones)
            '([бвгджзйклмнпрстфхцчшщ])$' => '$1ы',
        ],
    ];
    
    public const FEMININE = [
        'nominative' => [
            // Special cases for feminine nouns ending with soft sign
            'ень' => 'ени',  // степень -> степени
            'ость' => 'ости', // радость -> радости
            'ь$' => 'и',     // General soft sign rule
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
            'мя' => 'мена',  // Special case for neuter nouns ending in "мя" - must come first
            'о' => 'а',
            'е' => 'я',
        ]
    ];
}