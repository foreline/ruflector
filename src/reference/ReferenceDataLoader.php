<?php
declare(strict_types=1);

namespace Ruflector\Reference;

use JsonException;

/**
 * Utility class for loading and caching JSON reference data
 */
class ReferenceDataLoader
{
    private static array $cache = [];
    
    /**
     * Loads JSON data from a reference file with caching
     * 
     * @param string $relativePath Path relative to src/reference/ directory
     * @return array The decoded JSON data
     * @throws JsonException If the file cannot be read or decoded
     */
    public static function load(string $relativePath): array
    {
        if (isset(self::$cache[$relativePath])) {
            return self::$cache[$relativePath];
        }
        
        $basePath = __DIR__ . '/../reference/';
        $fullPath = $basePath . $relativePath;
        
        if (!file_exists($fullPath)) {
            throw new JsonException("Reference file not found: {$relativePath}");
        }
        
        $content = file_get_contents($fullPath);
        if ($content === false) {
            throw new JsonException("Could not read reference file: {$relativePath}");
        }
        
        $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        
        // Cache the loaded data
        self::$cache[$relativePath] = $data;
        
        return $data;
    }
    
    /**
     * Loads genitive patterns for case detection
     */
    public static function getGenitivePatterns(): array
    {
        $data = self::load('grammatical_cases/genitive_patterns.json');
        return $data['genitive_patterns'] ?? [];
    }
    
    /**
     * Loads prepositional patterns for case detection
     */
    public static function getPrepositionalPatterns(): array
    {
        $data = self::load('grammatical_cases/prepositional_patterns.json');
        return $data['prepositional_patterns'] ?? [];
    }
    
    /**
     * Loads genitive case conversions
     */
    public static function getGenitiveConversions(): array
    {
        $data = self::load('grammatical_cases/genitive_conversions.json');
        return $data['genitive_conversions'] ?? [];
    }
    
    /**
     * Clears the internal cache (useful for testing)
     */
    public static function clearCache(): void
    {
        self::$cache = [];
    }
}
