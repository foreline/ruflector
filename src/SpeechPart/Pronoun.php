<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

class Pronoun
{
    public const PRONOUN_PATTERNS = [
        'он$' => true,
        'она$' => true,
        'оно$' => true,
        'они$' => true,
        'я$' => true,
        'ты$' => true,
        'мы$' => true,
        'вы$' => true,
        'что$' => true,
        'кто$' => true,
        'этот$' => true,
        'тот$' => true,
    ];
    
}