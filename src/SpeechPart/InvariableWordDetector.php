<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

use ValueError;

/**
 * Utility class for detecting invariable (unchanging) parts of speech in Russian
 * 
 * Invariable parts of speech do not change their form when declining, conjugating,
 * or pluralizing. This includes prepositions, conjunctions, particles, and some adverbs.
 */
class InvariableWordDetector
{
    /**
     * Checks if a word is invariable (does not change form during grammatical transformations)
     *
     * @param string $word The word to check
     * @return bool True if the word is invariable, false otherwise
     */
    public static function isInvariable(string $word): bool
    {
        if (empty(trim($word))) {
            return false;
        }

        try {
            $speechPart = SpeechPartDetector::detect($word);
            return self::isInvariableSpeechPart($speechPart);
        } catch (ValueError) {
            // If we can't determine the speech part, assume it's variable
            return false;
        }
    }

    /**
     * Checks if a specific speech part is invariable
     *
     * @param SpeechPart $speechPart The speech part to check
     * @return bool True if the speech part is invariable, false otherwise
     */
    public static function isInvariableSpeechPart(SpeechPart $speechPart): bool
    {
        return match ($speechPart) {
            SpeechPart::PREPOSITION => true,
            // Note: Some adverbs are invariable, but not all
            // For now, we'll only consider prepositions as definitely invariable
            // This can be extended in the future for conjunctions, particles, etc.
            default => false,
        };
    }

    /**
     * Checks if a word should not be pluralized
     * This is a more specific check than general invariability
     *
     * @param string $word The word to check
     * @return bool True if the word should not be pluralized, false otherwise
     */
    public static function shouldNotBePluralized(string $word): bool
    {
        if (empty(trim($word))) {
            return true; // Empty words shouldn't be processed
        }

        // Check if it's an invariable word
        if (self::isInvariable($word)) {
            return true;
        }

        // Additional checks can be added here for special cases
        // For example, words that are already plural, proper nouns, etc.

        return false;
    }

    /**
     * Get all speech parts that are considered invariable
     *
     * @return array<SpeechPart> Array of invariable speech parts
     */
    public static function getInvariableSpeechParts(): array
    {
        return [
            SpeechPart::PREPOSITION,
            // Future: SpeechPart::CONJUNCTION,
            // Future: SpeechPart::PARTICLE,
        ];
    }

    /**
     * Checks if a word is a preposition (convenience method)
     *
     * @param string $word The word to check
     * @return bool True if the word is a preposition, false otherwise
     */
    public static function isPreposition(string $word): bool
    {
        return Preposition::isPreposition($word);
    }
}
