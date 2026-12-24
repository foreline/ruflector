<?php
declare(strict_types=1);

namespace Tests;

use Ruflector\PluralizationMode;
use Ruflector\Gender\Gender;
use Ruflector\Ruflector;
use Ruflector\SpeechPart\Preposition;
use Ruflector\SpeechPart\SpeechPartDetector;
use Ruflector\SpeechPart\SpeechPart;
use Ruflector\SpeechPart\InvariableWordDetector;
use PHPUnit\Framework\TestCase;

/**
 * Tests specifically for preposition handling and the fix for "Некорректное склонение предлогов"
 */
class PrepositionHandlingTest extends TestCase
{
    /** @return void */
    public function testHeadAfterModifiedPrepositionalPhrase(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $input = 'в новом доме новая книга';

        // Act
        $gender = $ruflector->detectPhraseGender($input);
        $few = $ruflector->quantify(2, $input);
        $many = $ruflector->quantify(5, $input);
        $singular = $ruflector->singularize('в новом доме новые книги');

        // Assert
        static::assertSame(Gender::FEMININE, $gender);
        static::assertSame('в новом доме новые книги', $few);
        static::assertSame('в новом доме новых книг', $many);
        static::assertSame($input, $singular);
    }

    /**
     * Test that prepositions are correctly identified
     */
    public function testPrepositionDetection(): void
    {
        $prepositions = ['на', 'в', 'с', 'за', 'под', 'над', 'о', 'об', 'при', 'про', 'для', 'до', 'из', 'к', 'ко', 'от', 'ото', 'по', 'у', 'через', 'без'];
        
        foreach ($prepositions as $preposition) {
            static::assertTrue(
                Preposition::isPreposition($preposition), 
                "Failed to detect '$preposition' as a preposition"
            );
        }
    }

    /**
     * Test that SpeechPartDetector correctly identifies prepositions
     */
    public function testSpeechPartDetectorPrepositions(): void
    {
        $prepositions = ['на', 'в', 'с', 'за', 'под'];
        
        foreach ($prepositions as $preposition) {
            $speechPart = SpeechPartDetector::detect($preposition);
            static::assertTrue(
                $speechPart->isPreposition(), 
                "SpeechPartDetector failed to identify '$preposition' as a preposition, got: " . $speechPart->value
            );
        }
    }

    /**
     * Test that InvariableWordDetector correctly identifies prepositions as invariable
     */
    public function testInvariableWordDetection(): void
    {
        $prepositions = ['на', 'в', 'с', 'за', 'под'];
        
        foreach ($prepositions as $preposition) {
            static::assertTrue(
                InvariableWordDetector::shouldNotBePluralized($preposition), 
                "InvariableWordDetector should mark '$preposition' as not to be pluralized"
            );
        }
    }

    /** @return void */
    public function testIssuesMdPrepositionCases(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'запрос на изменение' => 'запросы на изменение',
            'Ошибка в системе' => 'Ошибки в системе',
            'Птица с крыльями' => 'Птицы с крыльями',
            'книга в доме' => 'книги в доме',
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->pluralize($input, mode: PluralizationMode::MAIN_WORD_ONLY);

            // Assert
            static::assertSame($expected, $actual, sprintf(
                'MAIN_WORD_ONLY: "%s" expected "%s", got "%s"', $input, $expected, $actual
            ));
        }
    }

    /** @return void */
    public function testAllWordsModeRespectsPrepositions(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'запрос на изменение' => 'запросы на изменения',
            'книга в доме' => 'книги в домах',
            'птица с крыльями' => 'птицы с крыльями',
            'Ошибка в системе' => 'Ошибки в системах',
            "КНИГА  В\tДОМЕ" => "КНИГИ  В\tДОМАХ",
            'книга о море' => 'книги о морях',
            'зал в музее' => 'залы в музеях',
            'офис в здании' => 'офисы в зданиях',
            'книга в кафе' => 'книги в кафе',
            'книга в домах' => 'книги в домах',
            'яблоко на снегу' => 'яблоки на снегу',
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);

            // Assert
            static::assertSame($expected, $actual, sprintf(
                'ALL_WORDS: "%s" expected "%s", got "%s"', $input, $expected, $actual
            ));
        }
    }

    /** @return void */
    public function testPrepositionEdgeCases(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'книга на столе в комнате' => ['книги на столе в комнате', 'книги на столах в комнатах'],
            'в доме книга' => ['в доме книги', 'в домах книги'],
            'в доме новая книга' => ['в доме новые книги', 'в домах новые книги'],
            'в новом доме книга' => ['в новом доме книги', 'в новых домах книги'],
            'книга в старом доме' => ['книги в старом доме', 'книги в старых домах'],
            'в новом большом доме новая книга' => [
                'в новом большом доме новые книги', 'в новых больших домах новые книги',
            ],
            'книга в новой школе' => ['книги в новой школе', 'книги в новых школах'],
            'книга о синем море' => ['книги о синем море', 'книги о синих морях'],
            'книга о последней версии' => ['книги о последней версии', 'книги о последних версиях'],
            'стол в новом кафе' => ['столы в новом кафе', 'столы в новых кафе'],
            'в новых домах книга' => ['в новых домах книги', 'в новых домах книги'],
            'для нового проекта книга' => ['для нового проекта книги', 'для новых проектов книги'],
            'для новых проектов книга' => ['для новых проектов книги', 'для новых проектов книги'],
            'билет в музей города' => ['билеты в музей города', 'билеты в музеи городов'],
            'книга на старом столе в новой комнате' => [
                'книги на старом столе в новой комнате', 'книги на старых столах в новых комнатах',
            ],
            "КНИГА  В\tНОВОМ ДОМЕ" => ["КНИГИ  В\tНОВОМ ДОМЕ", "КНИГИ  В\tНОВЫХ ДОМАХ"],
        ];

        foreach ( $cases as $input => [$main, $all] ) {
            // Act
            $actualMain = $ruflector->pluralize($input);
            $actualAll = $ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS);

            // Assert
            static::assertSame($main, $actualMain, sprintf(
                'MAIN_WORD_ONLY: "%s" expected "%s", got "%s"', $input, $main, $actualMain
            ));
            static::assertSame($all, $actualAll, sprintf(
                'ALL_WORDS: "%s" expected "%s", got "%s"', $input, $all, $actualAll
            ));
        }
    }
}
