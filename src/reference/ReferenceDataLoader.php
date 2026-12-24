<?php
declare(strict_types=1);

namespace Ruflector\Reference;

use JsonException;

/**
 * Utility class for loading and caching JSON5 reference data
 */
class ReferenceDataLoader
{
    private static array $cache = [];
    
    /**
     * Loads JSON5 data from a reference file with caching
     * 
     * @param string $relativePath Path relative to src/reference/ directory
     * @return array The decoded data
     * @throws JsonException If the file cannot be read or decoded
     */
    public static function load(string $relativePath): array
    {
        if (isset(self::$cache[$relativePath])) {
            return self::$cache[$relativePath];
        }
        
        $basePath = __DIR__ . '/';
        $fullPath = $basePath . $relativePath;
        
        if (!file_exists($fullPath)) {
            throw new JsonException("Reference file not found: {$relativePath}");
        }
        
        $content = file_get_contents($fullPath);
        if ($content === false) {
            throw new JsonException("Could not read reference file: {$relativePath}");
        }
        
        $data = \json5_decode($content, true, 512);
        
        // Cache the loaded data
        self::$cache[$relativePath] = $data;
        
        return $data;
    }
    
    /**
     * Loads genitive patterns for case detection
     */
    public static function getGenitivePatterns(): array
    {
        $data = self::load('grammatical_cases/genitive_patterns.json5');
        return $data['genitive_patterns'] ?? [];
    }
    
    /**
     * Loads prepositional patterns for case detection
     */
    public static function getPrepositionalPatterns(): array
    {
        $data = self::load('grammatical_cases/prepositional_patterns.json5');
        return $data['prepositional_patterns'] ?? [];
    }
    
    /**
     * Loads genitive case conversions
     */
    public static function getGenitiveConversions(): array
    {
        $data = self::load('grammatical_cases/genitive_conversions.json5');
        return $data['genitive_conversions'] ?? [];
    }
    
    /**
     * @param string $word Lowercase noun.
     * @return bool
     * @throws JsonException
     */
    public static function isInvariableNoun(string $word): bool
    {
        return self::isIndeclinableNoun($word)
            || in_array($word, self::load('nouns/always_plural_nouns.json5'), true);
    }

    /**
     * @param string $word Lowercase noun.
     * @return bool
     * @throws JsonException
     */
    public static function isIndeclinableNoun(string $word): bool
    {
        return in_array($word, self::load('nouns/indeclinable_nouns.json5'), true);
    }

    /**
     * Clears the internal cache (useful for testing)
     */
    public static function clearCache(): void
    {
        self::$cache = [];
    }
}
