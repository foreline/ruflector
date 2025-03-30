<?php
declare(strict_types=1);

namespace Ruflector;

use Ruflector\Exception\NotImplementedException;
use Ruflector\Gender\GenderDetector;
use Ruflector\SpeechPart\SpeechPartDetector;

/**
 *
 */
class Ruflector
{
    // @fixme load from /src/reference/always_singular_nouns.json file
    private const ALWAYS_SINGULAR = [
        'мука', 'любовь', 'снег',
        // Add more always-singular words here
    ];
    
    // @fixme load from /src/reference/always/plural_nouns.json file
    private const ALWAYS_PLURAL = [
        'обои', 'бусы', 'весы',
        // Add more always-plural words here
    ];
    
    /**
     *
     */
    public function __construct()
    {
        //mb_internal_encoding(MB_UTF8);
        //mb_regex_encoding(MB_UTF8);
    }
    
    /**
     * Pluralizes a Russian word or phrase
     */
    public function pluralize(string $text): string
    {
        $words = explode(' ', $text);
        
        $pluralizedWords = [];
        
        foreach ( $words as $word ) {
            $pluralizedWords[] = $this->applyPluralRules($word);
        }
        
        return implode(' ', $pluralizedWords);
    }
    
    /**
     * Singularizes a Russian word or phrase
     */
    public function singularize(string $text): string
    {
        $words = preg_split('/\s+/', $text);
        
        $singularizedWords = [];
        
        foreach ( $words as $word ) {
            $singularizedWords[] = $this->applySingularRules($word);
        }
        
        return implode(' ', $singularizedWords);
    }
    
    /**
     * @param string $word
     * @return string
     */
    private function applyPluralRules(string $word): string
    {
        $lowerWord = mb_strtolower($word);
    
        if ( in_array($lowerWord, self::ALWAYS_SINGULAR) ) {
            return $word;
        }
        
        // Handle masculine nouns
        if ( mb_ereg('[бвгджзклмнпрстфхцчшщ]$', $lowerWord) ) {
            return str_replace(['й', 'ь'], 'и', $word) . 'ы';
        }
        
        // Handle feminine nouns
        if ( str_ends_with($lowerWord, 'а') ) {
            return mb_substr($word, 0, -1) . 'ы';
        }
        
        // Handle neuter nouns
        if ( str_ends_with($lowerWord, 'о') ) {
            return mb_substr($word, 0, -1) . 'а';
        }
        
        // Прилагательные
        if ( str_ends_with($lowerWord, 'ое') ) {
            return mb_substr($word, 0, -2) . 'ые';
        }
        
        return $word;
    }
    
    /**
     * @param string $word
     * @return string
     * @throws NotImplementedException
     */
    private function applySingularRules(string $word): string
    {
        $lowerWord = mb_strtolower($word);
        
        $speechPart = SpeechPartDetector::detect($lowerWord);
        
        $gender = GenderDetector::detect($lowerWord);
    
        if ( in_array($lowerWord, self::ALWAYS_PLURAL) ) {
            return $word;
        }
        
        // Handle masculine nouns
        /*if ( str_ends_with($lowerWord, 'ы') ) {
            return str_replace('и', 'ь', mb_substr($word, 0, -1));
        }*/
        
        // Handle feminine nouns
        if ( str_ends_with($lowerWord, 'ы') ) {
            return mb_substr($word, 0, -1) . 'а';
        }
        
        // Handle neuter nouns
        if ( str_ends_with($lowerWord, 'а') ) {
            return mb_substr($word, 0, -1) . 'о';
        }
        
        return $word;
    }
}