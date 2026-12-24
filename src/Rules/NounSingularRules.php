<?php
declare(strict_types=1);

namespace Ruflector\Rules;

/**
 * Правила склонения существительных в единственное число
 */
class NounSingularRules
{
    // Both nominative plural and genitive singular end in -а for these neuter nouns.
    public const NEUTER_A_TO_O = '(^(?:дерев|лиц|окн|слов|письм|числ|зеркал|дел)|ств|мест)а';
    public const NEUTER_TSA_TO_TSE = '^(блюд|крыль|окон|полотен|серд|солн)ца';

    // The gender is unknown until the singular noun has been recovered.
    // Apply the first matching ending, from specific to general.
    public const FROM_NOMINATIVE_PLURAL = [
        // Neuter -мя and masculine plurals in -а.
        '^(бре|вре|вы|зна|и|пла|пле|се|стре|те)мена' => '$1мя',
        '^(дом|лес|глаз|голос|доктор)а' => '$1',
        '^яблоки' => 'яблоко',
        self::NEUTER_TSA_TO_TSE => '$1це',
        self::NEUTER_A_TO_O => '$1о',
        // Avoid reinterpreting feminine singulars like компания and партия.
        '(?<!комп)([еая]ни|стви|ыти|яти|ити|крыти)я' => '$1е',
        '^(мор|пол)я' => '$1е',

        // Distinguish -ий nouns from -ия nouns and й from a soft sign.
        // Most -ории forms are feminine (аудитория, лаборатория, территория).
        '(комментари|критери|планетари|репозитори|санатори|сценари)и' => '$1й',
        'ии' => 'ия',
        'ьи' => 'ья',
        '([аеёиоуыэюя])и' => '$1й',
        '(ноч|вещ|помощ|мыш|печ)и' => '$1ь',

        // Masculine -ик, -чик, -щик vs feminine -ка, -га, -ча.
        '(истик|метрик)и' => '$1а',
        '(ик|рок|шаг|риск|врач|мяч|ключ|этаж|нож|плащ|карандаш|долг)и' => '$1',
        '([гкхжчшщ])и' => '$1а',
        '^дяди' => 'дядя',
        '([бвдзлмнпрстфц])и' => '$1ь',

        // Feminine -а and masculine consonant stems both produce -ы.
        '(иц|машин|мужчин|женщин|причин|групп|систем|форм|школ|квартир|комнат)ы' => '$1а',
        '^(зон|карт|ламп|мам|пап|рыб|цен)ы' => '$1а',
        '([бвдзлмнпрстфц])ы' => '$1',
    ];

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
