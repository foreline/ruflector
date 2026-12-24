<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Ruflector\Ruflector;
use Ruflector\Reference\ReferenceDataLoader;
use Ruflector\GrammaticalCase\GrammaticalCaseDetector;
use Ruflector\GrammaticalCase\GrammaticalCaseConverter;
use JsonException;

/**
 * Tests for the JSON5-based reference data system
 */
class ReferenceDataTest extends TestCase
{
    protected function tearDown(): void
    {
        // Clear cache after each test
        ReferenceDataLoader::clearCache();
    }

    /** @return void */
    public function testPluralizationUsesSharedNounDictionaries(): void
    {
        // Arrange
        ReferenceDataLoader::clearCache();
        $cache = new ReflectionProperty(ReferenceDataLoader::class, 'cache');
        $ruflector = new Ruflector();

        // Act
        $singular = $ruflector->pluralize('Мука');
        $plural = $ruflector->pluralize('Профессор');
        $loaded = $cache->getValue();

        // Assert
        static::assertSame('Мука', $singular);
        static::assertSame('Профессора', $plural);
        static::assertArrayHasKey('nouns/always_singular_nouns.json5', $loaded);
        static::assertArrayHasKey('nouns/special_masculine_plural_forms.json5', $loaded);
        static::assertSame('ПРОФЕССОРА', $ruflector->pluralize('ПРОФЕССОР'));
        static::assertSame($loaded, $cache->getValue());
    }
    
    /**
     * Test that JSON reference files can be loaded correctly
     */
    public function testReferenceDataLoading(): void
    {
        // Test genitive patterns
        $genitivePatterns = ReferenceDataLoader::getGenitivePatterns();
        static::assertIsArray($genitivePatterns);
        static::assertArrayHasKey('masculine_neuter_genitive_singular', $genitivePatterns);
        static::assertContains('доступа', $genitivePatterns['masculine_neuter_genitive_singular']);
        
        // Test prepositional patterns
        $prepositionalPatterns = ReferenceDataLoader::getPrepositionalPatterns();
        static::assertIsArray($prepositionalPatterns);
        static::assertArrayHasKey('common_prepositional_words', $prepositionalPatterns);
        static::assertContains('снегу', $prepositionalPatterns['common_prepositional_words']);
        
        // Test genitive conversions
        $genitiveConversions = ReferenceDataLoader::getGenitiveConversions();
        static::assertIsArray($genitiveConversions);
        static::assertArrayHasKey('singular_to_plural', $genitiveConversions);
        static::assertEquals('доступов', $genitiveConversions['singular_to_plural']['доступа']);
    }
    
    /**
     * Test that the cache system works correctly
     */
    public function testCacheSystem(): void
    {
        // Load data twice to test caching
        $data1 = ReferenceDataLoader::getGenitivePatterns();
        $data2 = ReferenceDataLoader::getGenitivePatterns();
        
        // Should be the same reference (cached)
        static::assertSame($data1, $data2);
        
        // Clear cache and load again
        ReferenceDataLoader::clearCache();
        $data3 = ReferenceDataLoader::getGenitivePatterns();
        
        // Should still be equal but different reference
        static::assertEquals($data1, $data3);
    }
    
    /**
     * Test that grammatical case detection works with JSON data
     */
    public function testCaseDetectionWithJsonData(): void
    {
        $testCases = [
            'доступа' => 'genitive',
            'обращения' => 'genitive', 
            'протокол' => 'nominative',
            'снегу' => 'prepositional',
            'столе' => 'prepositional'
        ];
        
        foreach ($testCases as $word => $expectedCase) {
            $actualCase = GrammaticalCaseDetector::detect($word);
            static::assertEquals($expectedCase, $actualCase->value, 
                "Failed to detect case for word: {$word}");
        }
    }
    
    /**
     * Test that case conversion works with JSON data
     */
    public function testCaseConversionWithJsonData(): void
    {
        $testCases = [
            'доступа' => 'доступов',
            'обращения' => 'обращений',
            'влияния' => 'влияний',
            'приложения' => 'приложений',
            'Сообщения' => 'Сообщений',
            'ПОЛЬЗОВАТЕЛЯ' => 'ПОЛЬЗОВАТЕЛЕЙ',
            'учителя' => 'учителей',
            'словаря' => 'словарей',
            'моря' => 'морей',
            'героя' => 'героев',
            'сценария' => 'сценариев',
            'критерия' => 'критериев',
            'доверия' => 'доверий',
            'платья' => 'платьев',
            'статьи' => 'статей',
            'статуса' => 'статусов'
        ];
        
        foreach ($testCases as $input => $expected) {
            $actual = GrammaticalCaseConverter::genitivesSingularToPlural($input);
            static::assertEquals($expected, $actual, 
                "Failed to convert genitive singular to plural for: {$input}");
        }
    }
    
    /**
     * Test fallback behavior when JSON files are not available
     */
    public function testFallbackBehavior(): void
    {
        // This test verifies that the system has fallback patterns
        // We can't easily simulate missing files in this context,
        // but we can verify that the fallback patterns work
        
        // These words should be handled by fallback patterns
        $result = GrammaticalCaseConverter::genitivesSingularToPlural('доступа');
        static::assertNotNull($result);
        static::assertEquals('доступов', $result);
    }
}
