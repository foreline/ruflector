<?php
declare(strict_types=1);

namespace Ruflector\GrammaticalCase;

use JsonException;
use Ruflector\Gender\Gender;
use Ruflector\Quantification\QuantificationForm;
use Ruflector\Reference\ReferenceDataLoader;
use Ruflector\Rules\NounPluralRules;
use Ruflector\Rules\NounSingularRules;

/**
 * Converts words between different grammatical cases
 */
class GrammaticalCaseConverter
{
    /**
     * @param string $word Nominative singular noun.
     * @param Gender $gender
     * @return string
     * @throws JsonException
     */
    public static function nominativeToGenitiveSingular(string $word, Gender $gender): string
    {
        return self::toGenitive($word, $gender, QuantificationForm::GENITIVE_SINGULAR);
    }

    /**
     * @param string $word Nominative singular noun.
     * @param Gender $gender
     * @return string
     * @throws JsonException
     */
    public static function nominativeToGenitivePlural(string $word, Gender $gender): string
    {
        return self::toGenitive($word, $gender, QuantificationForm::GENITIVE_PLURAL);
    }

    private static function toGenitive(string $word, Gender $gender, QuantificationForm $form): string
    {
        $lower = mb_strtolower($word);
        if ( ReferenceDataLoader::isInvariableNoun($lower) ) {
            return $word;
        }

        $exceptions = ReferenceDataLoader::load('nouns/quantification_exceptions.json5');
        if ( isset($exceptions[$form->value][$lower]) ) {
            return self::preserveCase($word, $exceptions[$form->value][$lower]);
        }

        $plural = $form === QuantificationForm::GENITIVE_PLURAL;
        if ( $plural && in_array($lower, ReferenceDataLoader::load('nouns/zero_genitive_plural.json5'), true) ) {
            return $word;
        }

        // Masculine nouns in -а/-я (папа, мужчина) follow the first declension.
        if ( $gender->isMasculine() && preg_match('/[ая]$/u', $lower) ) {
            $gender = Gender::FEMININE;
        }
        $rules = match ( $gender ) {
            Gender::MASCULINE => $plural ? NounPluralRules::MASCULINE : NounSingularRules::MASCULINE,
            Gender::FEMININE => $plural ? NounPluralRules::FEMININE : NounSingularRules::FEMININE,
            Gender::NEUTER => $plural ? NounPluralRules::NEUTER : NounSingularRules::NEUTER,
        };

        // Only the original ending participates in rule selection.
        foreach ( $rules['genitive'] as $pattern => $replacement ) {
            $result = preg_replace("/$pattern$/u", $replacement, $lower, 1, $count);
            if ( $count > 0 ) {
                return self::preserveCase($word, $result);
            }
        }

        return $word;
    }

    /**
     * Converts genitive singular to genitive plural for common words.
     *
     * @param string $word
     * @return string|null
     * @throws JsonException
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
        
        // Recover irregular stems such as ребёнка → ребёнок before guessing from endings.
        $exceptions = ReferenceDataLoader::load('nouns/quantification_exceptions.json5');
        $noun = array_search($lowerWord, $exceptions['genitive_singular'], true);
        if ( $noun !== false && isset($exceptions['genitive_plural'][$noun]) ) {
            return self::preserveCase($word, $exceptions['genitive_plural'][$noun]);
        }

        $stem = mb_substr($lowerWord, 0, -1);
        if ( preg_match('/[иь]и$/u', $lowerWord) ) {
            return self::preserveCase($word, self::nominativeToGenitivePlural($stem . 'я', Gender::FEMININE));
        }

        if ( preg_match('/[гкхжчшщ]и$/u', $lowerWord) ) {
            // Recover заявка, книга, задача before applying the existing genitive rules.
            $noun = $stem . 'а';
            return self::preserveCase($word, self::nominativeToGenitivePlural($noun, Gender::FEMININE));
        }

        if ( str_ends_with($lowerWord, 'а') ) {
            if ( preg_match('/' . NounSingularRules::NEUTER_TSA_TO_TSE . '$/u', $lowerWord) ) {
                return self::preserveCase($word, self::nominativeToGenitivePlural($stem . 'е', Gender::NEUTER));
            }
            if ( preg_match('/' . NounSingularRules::NEUTER_A_TO_O . '$/u', $lowerWord) ) {
                return self::preserveCase($word, self::nominativeToGenitivePlural($stem . 'о', Gender::NEUTER));
            }

            return self::preserveCase($word, self::nominativeToGenitivePlural($stem, Gender::MASCULINE));
        }

        if ( str_ends_with($lowerWord, 'я') ) {
            // Recover neuter -ие/-ье before handling masculine -ий (сценария, критерия).
            if ( preg_match('/[иь]$/u', $stem) && !preg_match('/([ао]ри|критери)$/u', $stem) ) {
                return self::preserveCase($word, self::nominativeToGenitivePlural($stem . 'е', Gender::NEUTER));
            }
            if ( preg_match('/[аеёиоуыэюя]$/u', $stem) ) {
                // герой, сценарий, край: keep the dictionary overrides for -й.
                return self::preserveCase($word, self::nominativeToGenitivePlural($stem . 'й', Gender::MASCULINE));
            }
            // пользователя → пользователей, моря → морей.
            return self::preserveCase($word, $stem . 'ей');
        }

        return null;
    }
    
    /**
     * @param string $word Noun immediately following the preposition.
     * @param string $preposition
     * @return string|null Plural form, or null when another case may apply.
     * @throws JsonException
     */
    public static function pluralizeAfterPreposition(string $word, string $preposition): ?string
    {
        $patterns = ReferenceDataLoader::getPrepositionalPatterns();
        if ( !in_array(mb_strtolower($preposition), $patterns['prepositions'], true) ) {
            return null;
        }

        $lower = mb_strtolower($word);
        if ( ReferenceDataLoader::isInvariableNoun($lower) || preg_match('/[ая]х$/u', $lower) ) {
            return $word;
        }

        foreach ( $patterns['singular_to_plural'] as $pattern => $replacement ) {
            $result = preg_replace("/$pattern/u", $replacement, $lower, 1, $count);
            if ( $count > 0 ) {
                return self::preserveCase($word, $result);
            }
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
