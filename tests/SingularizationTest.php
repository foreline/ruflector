<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Ruflector\Ruflector;

final class SingularizationTest extends TestCase
{
    /** @return void */
    public function testNominativePluralsAndAgreement(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'Страницы' => 'Страница',
            'книги' => 'книга',
            'столы' => 'стол',
            'НОВЫЕ ПРОЕКТЫ' => 'НОВЫЙ ПРОЕКТ',
            'новые проекты' => 'новый проект',
            'новые  открытые задачи' => 'новая  открытая задача',
            'Большие дома' => 'Большой дом',
            'большие окна' => 'большое окно',
            'хорошие окна' => 'хорошее окно',
            'русские книги' => 'русская книга',
            'хорошие машины' => 'хорошая машина',
            'новые магазины' => 'новый магазин',
            'новые категории' => 'новая категория',
            'истории' => 'история',
            'улицы' => 'улица',
            'типовые инциденты' => 'типовой инцидент',
            'синие тетради' => 'синяя тетрадь',
            'рабочие места' => 'рабочее место',
            'последние действия' => 'последнее действие',
            'новые пользователи' => 'новый пользователь',
            'новые критерии отбора' => 'новый критерий отбора',
            'протоколы доступа' => 'протокол доступа',
            'запросы на изменения' => 'запрос на изменения',
            'листы бумаги' => 'лист бумаги',
            'листья растений' => 'лист растения',
            'книги на столе' => 'книга на столе',
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->singularize($input);

            // Assert
            static::assertSame($expected, $actual, sprintf(
                'singularize("%s") expected "%s", got "%s"', $input, $expected, $actual
            ));
        }
    }

    /** @return void */
    public function testUnchangedWords(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $words = [
            '', '  ', 'обои', 'новые весы', 'бусы', 'такси', 'меню', 'мука', 'книга', 'страница', 'проект',
            'улица', 'партия', 'компания', 'категория', 'описание книги',
        ];

        foreach ( $words as $input ) {
            // Act
            $actual = $ruflector->singularize($input);

            // Assert
            static::assertSame($input, $actual, sprintf(
                'singularize("%s") expected "%s", got "%s"', $input, $input, $actual
            ));
        }
    }
}
