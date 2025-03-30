<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

class Verb
{
    public const VERB_PATTERNS = [
        'ить$' => true,
        'ать$' => true,
        'еть$' => true,
        'оть$' => true,
        'уть$' => true,
        'ти$' => true,
        'си$' => true,
        'чи$' => true,
    ];
}