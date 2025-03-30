<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

class Adjective
{
    public const ADJECTIVE_PATTERNS = [
        'ый$' => true,     // Masculine adjectives
        'ая$' => true,     // Feminine adjectives
        'ое$' => true,     // Neuter adjectives
        'ий$' => true,     // Masculine possessive adjectives
    ];
    
    private const MASCULINE_ENDINGS = [
        // @todo
    ];
    
    private const FEMININE_ENDINGS = [
        // @todo
    ];
    
    private const NEUTER_ENDINGS = [
        // @todo
    ];
    
}