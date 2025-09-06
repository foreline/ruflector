<?php
declare(strict_types=1);

namespace Tests;

use Ruflector\PluralizationMode;
use Ruflector\Ruflector;
use PHPUnit\Framework\TestCase;

/**
 * Dedicated tests for the specific noun handling issues mentioned in ISSUES.md
 */
class IncorrectNounHandlingTest extends TestCase
{
    private Ruflector $ruflector;
    
    protected function setUp(): void
    {
        $this->ruflector = new Ruflector();
    }
    
    /**
     * Test the specific examples mentioned in ISSUES.md
     */
    public function testIncorrectNounHandlingExamples(): void
    {
        $testCases = [
            // ALL_WORDS mode should preserve grammatical cases
            'протокол доступа' => [
                'all_words' => 'протоколы доступов',
                'main_word_only' => 'протоколы доступа'
            ],
            
            // Preposition handling with correct word pluralization
            'яблоко на снегу' => [
                'all_words' => 'яблоки на снегу',  // "снегу" stays unchanged (prepositional case)
                'main_word_only' => 'яблоки на снегу'
            ],
        ];
        
        foreach ($testCases as $input => $expected) {
            // Test ALL_WORDS mode
            $actualAllWords = $this->ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);
            static::assertEquals($expected['all_words'], $actualAllWords, sprintf(
                'Failed ALL_WORDS pluralization for "%s". Expected "%s", got "%s"',
                $input,
                $expected['all_words'],
                $actualAllWords
            ));
            
            // Test MAIN_WORD_ONLY mode
            $actualMainWordOnly = $this->ruflector->pluralize($input, mode: PluralizationMode::MAIN_WORD_ONLY);
            static::assertEquals($expected['main_word_only'], $actualMainWordOnly, sprintf(
                'Failed MAIN_WORD_ONLY pluralization for "%s". Expected "%s", got "%s"',
                $input,
                $expected['main_word_only'],
                $actualMainWordOnly
            ));
            
            // Test default mode (should be MAIN_WORD_ONLY)
            $actualDefault = $this->ruflector->pluralize($input);
            static::assertEquals($expected['main_word_only'], $actualDefault, sprintf(
                'Failed default pluralization for "%s". Expected "%s", got "%s"',
                $input,
                $expected['main_word_only'],
                $actualDefault
            ));
        }
    }
    
    /**
     * Test individual word pluralization fixes
     */
    public function testIndividualWordPluralization(): void
    {
        $testCases = [
            // Neuter words ending in "ко" should become "ки"
            'яблоко' => 'яблоки',
            
            // Other neuter forms should work correctly
            'время' => 'времена', // Special "мя" -> "мена" rule
            'окно' => 'окна',     // Regular "о" -> "а" rule
            
            // Masculine words should work as before
            'доступ' => 'доступы',
            'протокол' => 'протоколы',
        ];
        
        foreach ($testCases as $input => $expected) {
            $actual = $this->ruflector->pluralize($input);
            static::assertEquals($expected, $actual, sprintf(
                'Failed individual word pluralization for "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
    
    /**
     * Test grammatical case preservation in ALL_WORDS mode
     */
    public function testGrammaticalCasePreservation(): void
    {
        $testCases = [
            // Genitive constructions
            'источник обращения' => 'источники обращений',
            'степень влияния' => 'степени влияний',
            'статус обращения' => 'статусы обращений',
            
            // Mixed cases with prepositions
            'запрос на изменение' => 'запросы на изменения',
        ];
        
        foreach ($testCases as $input => $expected) {
            $actual = $this->ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);
            static::assertEquals($expected, $actual, sprintf(
                'Failed grammatical case preservation for "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
}
