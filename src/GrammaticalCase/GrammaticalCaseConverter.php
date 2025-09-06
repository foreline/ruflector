<?php
declare(strict_types=1);

namespace Ruflector\GrammaticalCase;

use Ruflector\Reference\ReferenceDataLoader;
use JsonException;

/**
 * Converts words between different grammatical cases
 */
class GrammaticalCaseConverter
{
    /**
     * Converts genitive singular to genitive plural for common words
     */
    public static function genitivesSingularToPlural(string $word): ?string
    {
        $lowerWord = mb_strtolower($word);
        
        try {
            $genitiveConversions = ReferenceDataLoader::getGenitiveConversions();
            $mappings = $genitiveConversions['singular_to_plural'] ?? [];
            
            if (isset($mappings[$lowerWord])) {
                // Preserve case from original word
                return self::preserveCase($word, $mappings[$lowerWord]);
            }
        } catch (JsonException) {
            // Fall back to minimal hardcoded mappings if JSON loading fails
            $fallbackMappings = [
                'доступа' => 'доступов',
                'обращения' => 'обращений',
                'влияния' => 'влияний',
            ];
            
            if (isset($fallbackMappings[$lowerWord])) {
                return self::preserveCase($word, $fallbackMappings[$lowerWord]);
            }
        }
        
        // General patterns for genitive singular -> genitive plural
        $ending = mb_substr($lowerWord, -1);
        
        if ($ending === 'а') {
            // Remove 'а' and add 'ов' for masculine nouns
            $stem = mb_substr($word, 0, -1);
            return $stem . 'ов';
        }
        
        if ($ending === 'я') {
            // Remove 'я' and add 'ий' for neuter nouns in -ие
            $stem = mb_substr($word, 0, -1);
            return $stem . 'ий';
        }
        
        return null;
    }
    
    /**
     * Preserves the case pattern from the original word
     */
    private static function preserveCase(string $original, string $transformed): string
    {
        if (mb_strtoupper($original) === $original) {
            return mb_strtoupper($transformed);
        }
        
        if (mb_strtoupper(mb_substr($original, 0, 1)) === mb_substr($original, 0, 1)) {
            return mb_strtoupper(mb_substr($transformed, 0, 1)) . mb_substr($transformed, 1);
        }
        
        return $transformed;
    }
}
