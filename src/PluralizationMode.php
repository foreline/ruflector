<?php
declare(strict_types=1);

namespace Ruflector;

/**
 * Enumeration for compound expression pluralization modes
 */
enum PluralizationMode: string
{
    /**
     * Only pluralize the main (defining) noun in compound expressions
     * Example: "протокол доступа" -> "протоколы доступа"
     */
    case MAIN_WORD_ONLY = 'main_word_only';
    
    /**
     * Pluralize all words in compound expressions
     * Example: "корень дерева" -> "корни деревьев"
     */
    case ALL_WORDS = 'all_words';
}
