<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 * Parts of speech list in russian language
 */
enum SpeechPart: string
{
    // существительное
    case NOUN = 'noun';
    // прилагательное
    case ADJECTIVE = 'adjective';
    // числительное
    case NUMERAL = 'numeral';
    // местоимение
    case PRONOUN = 'pronoun';
    // глагол
    case VERB = 'verb';
    // причастие
    case PARTICIPLE = 'participle';
    // деепричастие
    case ADVERBIAL_PARTICIPLE = 'adverbial_participle';
    // наречие
    case ADVERB = 'adverb';
    // предлог
    case PREPOSITION = 'preposition';
    
    /**
     * Checks if the current speech part represents a noun
     * @return bool
     */
    public function isNoun(): bool
    {
        return $this === self::NOUN;
    }
    
    /**
     * Checks if the current speech part represents an adjective
     * @return bool
     */
    public function isAdjective(): bool
    {
        return $this === self::ADJECTIVE;
    }
    
    /**
     * Checks if the current speech part represents a numeral
     * @return bool
     */
    public function isNumeral(): bool
    {
        return $this === self::NUMERAL;
    }
    
    /**
     * Checks if the current speech part represents a pronoun
     * @return bool
     */
    public function isPronoun(): bool
    {
        return $this === self::PRONOUN;
    }
    
    /**
     * Checks if the current speech part represents a verb
     * @return bool
     */
    public function isVerb(): bool
    {
        return $this === self::VERB;
    }
    
    /**
     * Checks if the current speech part represents a participle
     * @return bool
     */
    public function isParticiple(): bool
    {
        return $this === self::PARTICIPLE;
    }
    
    /**
     * Checks if the current speech part represents an adverbial participle
     * @return bool
     */
    public function isAdverbialParticiple(): bool
    {
        return $this === self::ADVERBIAL_PARTICIPLE;
    }
    
    /**
     * Checks if the current speech part represents an adverb
     * @return bool
     */
    public function isAdverb(): bool
    {
        return $this === self::ADVERB;
    }
    
    /**
     * Checks if the current speech part represents a preposition
     * @return bool
     */
    public function isPreposition(): bool
    {
        return $this === self::PREPOSITION;
    }
}