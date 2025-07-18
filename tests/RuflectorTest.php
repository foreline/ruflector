<?php
declare(strict_types=1);

namespace Tests;

use JsonException;
use Ruflector\Ruflector;
use PHPUnit\Framework\TestCase;

/**
 *
 */
class RuflectorTest extends TestCase
{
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
     */
    public function donttestSingularize(): void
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
