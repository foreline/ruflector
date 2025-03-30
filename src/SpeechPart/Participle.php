<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

class Participle
{
    public const PARTICIPLE_PATTERNS = [
        'ущий$' => true,
        'ащий$' => true,
        'ящий$' => true,
        'ющий$' => true,
        'ий$' => true,
    ];
}