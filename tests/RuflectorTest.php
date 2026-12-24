<?php
declare(strict_types=1);

namespace Tests;

use JsonException;
use Ruflector\Gender\Gender;
use Ruflector\GrammaticalCase\GrammaticalCase;
use Ruflector\Reference\ReferenceDataLoader;
use Ruflector\Ruflector;
use PHPUnit\Framework\TestCase;

/**
 *
 */
class RuflectorTest extends TestCase
{
    /** @return void */
    public function testFirstDeclensionMasculineNouns(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'мужчина' => 'мужчины',
            'Папа' => 'Папы',
            'дядя' => 'дяди',
            'ДЕДУШКА' => 'ДЕДУШКИ',
            'взрослый мужчина' => 'взрослые мужчины',
            'новая задача' => 'новые задачи',
            'новое имя' => 'новые имена',
        ];

        // Act
        $gender = $ruflector->detectPhraseGender('взрослый мужчина');

        // Assert
        static::assertSame(Gender::MASCULINE, $gender);
        $this->assertNominativePairs($ruflector, $cases);
    }

    /** @return void */
    public function testIrregularNominativesInBothDirections(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'брат' => 'братья',
            'дерево' => 'деревья',
            'Ребёнок' => 'Дети',
            'рабочий день' => 'рабочие дни',
            'друг' => 'друзья',
            'корень' => 'корни',
            'ЧЕЛОВЕК' => 'ЛЮДИ',
            'стул' => 'стулья',
            'лист бумаги' => 'листы бумаги',
        ];

        // Act
        $children = $ruflector->pluralizeWord('ребенок');
        $leaf = $ruflector->singularize('листья');
        $friends = $ruflector->pluralizeWord('друг', GrammaticalCase::GENITIVE);

        // Assert
        static::assertSame('дети', $children);
        static::assertSame('лист', $leaf);
        static::assertSame('друзей', $friends);
        $this->assertNominativePairs($ruflector, $cases);
    }

    /** @param array<string, string> $cases */
    private function assertNominativePairs(Ruflector $ruflector, array $cases): void
    {
        foreach ( $cases as $input => $expected ) {
            $actual = $ruflector->pluralize($input);
            $singular = $ruflector->singularize($expected);

            static::assertSame($expected, $actual, sprintf(
                'pluralize("%s") expected "%s", got "%s"', $input, $expected, $actual
            ));
            static::assertSame($input, $singular, sprintf(
                'singularize("%s") expected "%s", got "%s"', $expected, $input, $singular
            ));
        }
    }

    /** @return void */
    public function testNeuterNounsEndingInTse(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'сердце' => 'сердца',
            'Солнце' => 'Солнца',
            'ПОЛОТЕНЦЕ' => 'ПОЛОТЕНЦА',
            'новое полотенце' => 'новые полотенца',
            'блюдце' => 'блюдца',
            'море' => 'моря',
            'страница' => 'страницы',
        ];

        // Act and Assert
        $this->assertNominativePairs($ruflector, $cases);
    }

    // Singular to plural
    private array $s2PAssets = [
        //'Зона хранения' => 'Зоны хранения',
        'время' => 'времена',
        'имя' => 'имена',
        'пламя' => 'пламена',
        'река'  => 'реки',
        'лампа' => 'лампы',
        'книга' => 'книги',
        'зона'  => 'зоны',
        'склад' => 'склады',
        'город' => 'города',
        'пруд'  => 'пруды',
        'лед'   => 'льды',
        'обращение' => 'обращения',
        'услуга'    => 'услуги',
        'актив'     => 'активы',
        'задача'    => 'задачи',
        'поставщик' => 'поставщики',
        'документ'  => 'документы',
        'ссылка'    => 'ссылки',
        'организация'   => 'организации',
        'объект'    => 'объекты',
        'источник'  => 'источники',
        'местоположение'    => 'местоположения',
        'Контактное лицо' => 'Контактные лица',
        'страница'  => 'страницы',
        'мука'  => 'мука',
        'обрыв' => 'обрывы',
        'вызов' => 'вызовы',
        'сложный тест'  => 'сложные тесты',
        //'корень дерева' => 'корни деревьев',
        //'корень петрушки' => 'корни петрушки',
    ];

    /** @return void */
    public function testNounCapitalization(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'Город' => 'Города',
            'ГОРОД' => 'ГОРОДА',
            'ЭЛЕМЕНТ' => 'ЭЛЕМЕНТЫ',
            'Дом' => 'Дома',
            'ДОМ' => 'ДОМА',
            'Яблоко' => 'Яблоки',
            'КНИГА' => 'КНИГИ',
            'ПЛАМЯ' => 'ПЛАМЕНА',
            'Профессор' => 'Профессора',
            'ЛЕД' => 'ЛЬДЫ',
            'МУКА' => 'МУКА',
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->pluralize($input);

            // Assert
            static::assertSame($expected, $actual, sprintf(
                'pluralize("%s") expected "%s", got "%s"', $input, $expected, $actual
            ));
        }
    }

    /** @return void */
    public function testPhraseGenderPreservesNominativeEndings(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $cases = [
            'НОВАЯ СТРАНИЦА' => Gender::FEMININE,
            'ТЕТРАДЬ' => Gender::FEMININE,
            'ЗДАНИЕ' => Gender::NEUTER,
            'ВРЕМЯ' => Gender::NEUTER,
            'Дом' => Gender::MASCULINE,
            'МУЖЧИНА' => Gender::MASCULINE,
            'ПОЛЬЗОВАТЕЛЬ' => Gender::MASCULINE,
            'новое такси' => Gender::NEUTER,
            'новое меню' => Gender::NEUTER,
            'маленький кенгуру' => Gender::MASCULINE,
            'чёрный кофе' => Gender::MASCULINE,
        ];

        foreach ( $cases as $input => $expected ) {
            // Act
            $actual = $ruflector->detectPhraseGender($input);

            // Assert
            static::assertSame($expected, $actual, sprintf(
                'detectPhraseGender("%s") expected "%s", got "%s"', $input, $expected->value, $actual->value
            ));
        }
    }

    /**
     * @return void
     * @throws JsonException
     */
    public function testPluralize(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        
        $pluralizations = $this->s2PAssets;
        
        // Act and Assert
        foreach ( $pluralizations as $input => $expected ) {
            $actual = $ruflector->pluralize($input);
            static::assertEquals($expected, $actual, sprintf(
                'Failed pluralizing "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
    
    /**
     * @return void
     * @throws JsonException
     */
    public function testInvariableNounsAcrossPublicMethods(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        $words = array_merge(
            ReferenceDataLoader::load('nouns/indeclinable_nouns.json5'),
            ReferenceDataLoader::load('nouns/always_plural_nouns.json5'),
            ['Кафе', 'ПАЛЬТО', 'ТАКСИ']
        );

        foreach ( $words as $word ) {
            // Act
            $results = [
                'pluralize' => $ruflector->pluralize($word),
                'pluralizeWord' => $ruflector->pluralizeWord($word),
                'genitive' => $ruflector->pluralizeWord($word, GrammaticalCase::GENITIVE),
                'singularize' => $ruflector->singularize($word),
                'quantify' => $ruflector->quantify(5, $word),
            ];

            // Assert
            foreach ( $results as $method => $actual ) {
                static::assertSame($word, $actual, sprintf(
                    '%s("%s") expected "%s", got "%s"', $method, $word, $word, $actual
                ));
            }
        }
    }

    /** @return void */
    public function testSingularize(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        
        $singularizations = array_flip($this->s2PAssets);
        
        // Act and Assert
        foreach ( $singularizations as $input => $expected ) {
            $actual = $ruflector->singularize($input);
            static::assertEquals($expected, $actual, sprintf(
                'Failed singularizing "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $actual
            ));
        }
    }
}
