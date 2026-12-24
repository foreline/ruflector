<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

use Ruflector\Reference\ReferenceDataLoader;
use ValueError;

/**
 * Detects parts of speech for Russian words
 */
class SpeechPartDetector
{
    /**
     * Detects the part of speech for a russian word
     *
     * @param string $word
     * @return SpeechPart
     * @throws \JsonException
     * @throws ValueError
     */
    public static function detect(string $word): SpeechPart
    {
        self::validateInput($word);
    
        // Remove case endings for analysis
        $baseForm = mb_strtolower(self::getBaseForm($word));
        $originalWord = mb_strtolower(trim($word));

        // Check compound words first
        /*if ( self::isCompoundWord($baseForm) ) {
            return SpeechPart::COMPOUND;
        }*/
        
        // Check prepositions first since they are invariable and should not be declined
        if ( Preposition::isPreposition($originalWord) ) {
            return SpeechPart::PREPOSITION;
        }
        
        // Special handling for words ending in "-ой": could be masculine adjective or noun
        // Check for adjective morphology based on stem patterns (e.g. типовой, геоинформационной)
        if ( mb_substr($originalWord, -2) === 'ой' && mb_strlen($originalWord) >= 6 ) {
            $stem = mb_substr($originalWord, 0, -2);
            if ( preg_match('/(ов|н|ск|чн|жн|шн|щн|тн)$/u', $stem) ) {
                return SpeechPart::ADJECTIVE;
            }
        }
        
        if ( Adjective::isAdjective($baseForm) ) {
            return SpeechPart::ADJECTIVE;
        }
        
        // Check adjective patterns on the original word (before base form stripping)
        if ( Adjective::isAdjective($originalWord) ) {
            return SpeechPart::ADJECTIVE;
        }
        
        if ( Noun::isNoun($baseForm) || ReferenceDataLoader::isInvariableNoun($originalWord) ) {
            return SpeechPart::NOUN;
        }
        
        $speechPartPatterns = self::getSpeechPartPatterns();
    
        // Check each part of speech in priority order
        foreach ( $speechPartPatterns as $speechPart => $patterns ) {
            foreach ( $patterns as $pattern ) {
                if ( preg_match("/$pattern/u", $baseForm) ) {
                    return SpeechPart::from($speechPart);
                }
            }
        }
    
        // If no pattern matches, throw an exception
        throw new ValueError("Unable to determine part of speech for word: $word");
    }
    
    /**
     * Validates the input string
     *
     * @param string $word The word to validate
     */
    private static function validateInput(string $word): void
    {
        if (empty(trim($word))) {
            throw new ValueError('Word cannot be empty');
        }
    }
    
    /**
     * Removes case endings for analysis
     *
     * @param string $word The word to process
     * @return string The base form of the word
     */
    private static function getBaseForm(string $word): string
    {
        // Remove common case endings
        return preg_replace('/(а|и|ы|ом|ой|ю)$/u', '', $word);
    }
    
    /**
     * Determines if a word is compound
     *
     * @param string $word The word to check
     * @return bool True if the word is compound, false otherwise
     */
    private static function isCompoundWord(string $word): bool
    {
        // Check for compound word markers
        return str_contains($word, '-') || preg_match('/[а-я]{2,}[ио]([а-я]+)$/u', $word);
    }
    
    /**
     * @return array<string, array>
     */
    private static function getSpeechPartPatterns(): array
    {
        return [
            SpeechPart::NOUN->value         => Noun::NOUN_PATTERNS,
            SpeechPart::ADJECTIVE->value    => Adjective::ADJECTIVE_PATTERNS,
            SpeechPart::VERB->value         => Verb::VERB_PATTERNS,
            SpeechPart::PRONOUN->value      => Pronoun::PRONOUN_PATTERNS,
            SpeechPart::NUMERAL->value      => Numeral::NUMERAL_PATTERNS,
            SpeechPart::PARTICIPLE->value   => Participle::PARTICIPLE_PATTERNS,
            SpeechPart::ADVERBIAL_PARTICIPLE->value => AdverbialParticiple::ADVERBIAL_PARTICIPLE_PATTERNS,
            SpeechPart::ADVERB->value       => Adverb::ADVERB_PATTERNS,
            SpeechPart::PREPOSITION->value  => Preposition::PREPOSITION_PATTERNS
        ];
    }
}
