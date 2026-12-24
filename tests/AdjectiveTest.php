<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Ruflector\GrammaticalCase\GrammaticalCase;
use Ruflector\PluralizationMode;
use Ruflector\Ruflector;
use Ruflector\SpeechPart\SpeechPart;
use Ruflector\SpeechPart\SpeechPartDetector;

final class AdjectiveTest extends TestCase
{
    /** @return void */
    public function testNounsWithAdjectiveEndings(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'настой' => 'настои',
            'застой' => 'застои',
            'критерий' => 'критерии',
            'КРИТЕРИЙ' => 'КРИТЕРИИ',
            'сценарий' => 'сценарии',
            'герой' => 'герои',
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->pluralize($input);

            // Assert
            static::assertSame(SpeechPart::NOUN, SpeechPartDetector::detect($input), $input);
            static::assertSame($expected, $actual, sprintf(
                'pluralize("%s") expected "%s", got "%s"', $input, $expected, $actual
            ));
        }
    }

    /** @return void */
    public function testAmbiguousHeadsAndModifiers(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'критерий отбора' => ['критерии отбора', 'критерии отборов', 'критерия отбора', 'критериев отбора'],
            'простой сервера' => ['простои сервера', 'простои серверов', 'простоя сервера', 'простоев сервера'],
            'простой проект' => ['простые проекты', 'простые проекты', 'простых проекта', 'простых проектов'],
            'пустой дом' => ['пустые дома', 'пустые дома', 'пустых дома', 'пустых домов'],
            'тип русской системы' => ['типы русской системы', 'типы русских систем', 'типа русской системы', 'типов русской системы'],
        ];

        foreach ( $cases as $input => [$main, $all, $few, $many] ) {
            // Act
            $actual = [
                $ruflector->pluralize($input),
                $ruflector->pluralize($input, mode: PluralizationMode::ALL_WORDS),
                $ruflector->quantify(2, $input),
                $ruflector->quantify(5, $input),
            ];

            // Assert
            $expected = [$main, $all, $few, $many];
            static::assertSame($expected, $actual, sprintf(
                '"%s" expected "%s", got "%s"', $input, implode(', ', $expected), implode(', ', $actual)
            ));
        }
    }

    /** @return void */
    public function testPluralAdjectiveAgreementInBothModes(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'новый проект' => ['новые проекты', 'новых проектов'],
            "новый  простой\tпроект" => ["новые  простые\tпроекты", "новых  простых\tпроектов"],
            'большой дом' => ['большие дома', 'больших домов'],
            'русская книга' => ['русские книги', 'русских книг'],
            'хорошая машина' => ['хорошие машины', 'хороших машин'],
            'Большое окно' => ['Большие окна', 'Больших окон'],
            'синяя книга' => ['синие книги', 'синих книг'],
            'последнее действие' => ['последние действия', 'последних действий'],
            'новое здание' => ['новые здания', 'новых зданий'],
            'БОЛЬШОЙ' => ['БОЛЬШИЕ', 'БОЛЬШИХ'],
            'БОЛЬШОЙ ГОРОД' => ['БОЛЬШИЕ ГОРОДА', 'БОЛЬШИХ ГОРОДОВ'],
        ];

        foreach ( PluralizationMode::cases() as $mode ) {
            foreach ( $cases as $input => [$nominative, $genitive] ) {
                // Act
                $actual = $ruflector->pluralize($input, mode: $mode);
                $actualGenitive = $ruflector->pluralize($input, GrammaticalCase::GENITIVE, $mode);

                // Assert
                static::assertSame($nominative, $actual, sprintf(
                    'pluralize("%s", %s) expected "%s", got "%s"', $input, $mode->name, $nominative, $actual
                ));
                static::assertSame($genitive, $actualGenitive, sprintf(
                    'Genitive of "%s" (%s) expected "%s", got "%s"', $input, $mode->name, $genitive, $actualGenitive
                ));
            }
        }
    }
}
