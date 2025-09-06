<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

use Exception;
use JsonException;

/**
 * Handles Russian preposition detection and related functionality
 */
class Preposition
{
    /**
     * Patterns for detecting Russian prepositions
     */
    public const PREPOSITION_PATTERNS = [
        // Simple prepositions
        '^(в|на|за|под|над|о|об|при|про|для|до|из|к|ко|от|ото|по|с|со|у|через|без)$',
        // Compound prepositions  
        '^(возле|вокруг|впереди|вследствие|между|ради|согласно|среди|несмотря)$',
        // Prepositions with variants
        '^(вблизи|вдоль|вместо|вне|внутри|вопреки|вроде|кроме|мимо|напротив|около|относительно|после|против|сверх|среди)$'
    ];

    /**
     * List of Russian prepositions for exact matching
     * This list is more comprehensive than patterns and includes all common prepositions
     */
    private static array $prepositions = [
        // Simple prepositions
        'в', 'на', 'за', 'под', 'над', 'о', 'об', 'при', 'про', 'для', 'до', 'из', 'к', 'ко', 
        'от', 'ото', 'по', 'с', 'со', 'у', 'через', 'без',
        
        // Compound and derived prepositions
        'возле', 'вокруг', 'впереди', 'вследствие', 'между', 'ради', 'согласно', 'среди',
        'вблизи', 'вдоль', 'вместо', 'вне', 'внутри', 'вопреки', 'вроде', 'кроме', 'мимо', 
        'напротив', 'около', 'относительно', 'после', 'против', 'сверх', 'несмотря',
        
        // Less common but valid prepositions
        'благодаря', 'касательно', 'насчёт', 'посредством', 'путём', 'ввиду', 'навстречу',
        'наподобие', 'посреди', 'спустя', 'вследствие'
    ];

    /**
     * Checks if a word is a Russian preposition
     *
     * @param string $word The word to check
     * @return bool True if the word is a preposition, false otherwise
     */
    public static function isPreposition(string $word): bool
    {
        $word = mb_strtolower(trim($word));
        
        if (empty($word)) {
            return false;
        }

        // First check exact match for performance
        if (in_array($word, self::$prepositions, true)) {
            return true;
        }

        // Then check patterns for edge cases
        foreach (self::PREPOSITION_PATTERNS as $pattern) {
            if (preg_match("/$pattern/u", $word)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get all known prepositions
     *
     * @return array<string> Array of all known Russian prepositions
     */
    public static function getAllPrepositions(): array
    {
        return self::$prepositions;
    }

    /**
     * Load prepositions from a JSON file
     * This method allows for dynamic loading of preposition data
     *
     * @param string $filePath Path to the JSON file containing prepositions
     * @return void
     * @throws JsonException|Exception If file cannot be read or JSON is invalid
     */
    public static function loadFromFile(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new Exception("Preposition file not found: $filePath");
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new Exception("Cannot read preposition file: $filePath");
        }

        $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        
        if (!is_array($data)) {
            throw new Exception("Preposition file must contain an array: $filePath");
        }

        // Merge with existing prepositions, removing duplicates
        self::$prepositions = array_unique(array_merge(self::$prepositions, $data));
    }

    /**
     * Add custom prepositions to the list
     *
     * @param array<string> $prepositions Array of prepositions to add
     * @return void
     */
    public static function addPrepositions(array $prepositions): void
    {
        $normalizedPrepositions = array_map('mb_strtolower', array_map('trim', $prepositions));
        self::$prepositions = array_unique(array_merge(self::$prepositions, $normalizedPrepositions));
    }
}
