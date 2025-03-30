<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

class Adverb
{
    public const ADVERB_PATTERNS = [
        'о$' => true,
        'е$' => true,
        'и$' => true,
    ];
}