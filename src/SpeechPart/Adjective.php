<?php
declare(strict_types=1);

namespace Ruflector\SpeechPart;

/**
 * @todo
 */
class Adjective
{
    // комментарий, критерий, сценарий and санаторий are nouns.
    private const SOFT_MASCULINE_ENDING = '(?<![аео]р)ий$';

    public const ADJECTIVE_PATTERNS = [
        'ый$', // Masculine adjectives
        'ая$', // Feminine adjectives
        'ое$', // Neuter adjectives
        self::SOFT_MASCULINE_ENDING,
        'ые$', // Plural adjectives (nominative)
        'ее$', // Neuter adjectives (soft, e.g. рабочее)
    ];
    
    private const MASCULINE_ENDINGS = [
        self::SOFT_MASCULINE_ENDING,
        'ый$',
        // Only productive adjective endings: слой and герой are nouns.
        '(?:[ое]в|[сц]к|[ншгхтдзс])ой$',
    ];
    
    private const FEMININE_ENDINGS = [
        'ая$',
        'яя$',
    ];
    
    private const NEUTER_ENDINGS = [
        'ое$',
        'ее$',
    ];
    
    private const PLURAL_ENDINGS = [
        'ые$',
    ];
    
    /**
     * @param string $word
     * @return bool
     */
    public static function isAdjective(string $word): bool
    {
        $word = mb_strtolower($word);
        if ( in_array($word, ['застой', 'настой', 'отстой', 'простой'], true) ) {
            return false;
        }

        $patterns = array_merge(
            self::MASCULINE_ENDINGS,
            self::FEMININE_ENDINGS,
            self::NEUTER_ENDINGS,
            self::PLURAL_ENDINGS
        );
        
        foreach ( $patterns as $pattern ) {
            if ( preg_match("/$pattern/u", $word) ) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * @param string $word
     * @param string $nextWord
     * @return bool
     */
    public static function isModifier(string $word, string $nextWord): bool
    {
        if ( $nextWord === '' ) {
            return false;
        }

        // простой проект (adjective) vs простой сервера (noun + genitive).
        if ( mb_strtolower($word) === 'простой' ) {
            return !Preposition::isPreposition($nextWord) && (bool)preg_match('/[бвгджзйклмнпрстфхцчшщь]$/iu', $nextWord);
        }

        return self::isAdjective($word);
    }

    /**
     * @param string $word
     * @param string $nextWord
     * @return bool
     */
    public static function isGenitiveModifier(string $word, string $nextWord): bool
    {
        if ( $nextWord === '' || Preposition::isPreposition($nextWord) ) {
            return false;
        }

        // Restrict -ей to likely adjective stems (синей, рабочей, хорошей vs врачей, пользователей).
        return (bool)preg_match('/(?:ого|его|ой|(?:[жшщн]|[ояу]ч)ей)$/iu', $word);
    }
}
