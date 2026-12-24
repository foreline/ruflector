<?php
declare(strict_types=1);

namespace Ruflector\Gender;

use Ruflector\SpeechPart\Noun;
use Ruflector\Reference\ReferenceDataLoader;
use ValueError;

/**
 * Detects grammatical gender of nouns in russian language
 */
class NounGenderDetector extends GenderDetector
{
    /**
     * @param string $word Nominative singular noun.
     * @return Gender
     * @throws \JsonException
     * @throws ValueError
     */
    public static function detect(string $word): Gender
    {
        self::validateInput($word);
        $lower = mb_strtolower($word);

        // Названия лиц по действию (учитель, пользователь).
        if ( preg_match('/[аиыя]тель$/u', $lower) ) {
            return Gender::MASCULINE;
        }
        if ( in_array($lower, ReferenceDataLoader::load('nouns/special_masculine_words.json5'), true) ) {
            return Gender::MASCULINE;
        }
        if ( ReferenceDataLoader::isIndeclinableNoun($lower) ) {
            return Gender::NEUTER;
        }

        // Keep the nominative ending: -мя must be checked before the general -я rule.
        foreach ( Noun::NEUTER_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $lower) ) {
                return Gender::NEUTER;
            }
        }

        foreach ( Noun::FEMININE_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $lower) ) {
                return Gender::FEMININE;
            }
        }

        foreach ( Noun::MASCULINE_ENDINGS as $ending ) {
            if ( preg_match("/{$ending}/u", $lower) ) {
                return Gender::MASCULINE;
            }
        }

        throw new ValueError("Unable to determine gender for word: $word");
    }
}
