<?php
declare(strict_types=1);

namespace Tests;

use Ruflector\Ruflector;
use PHPUnit\Framework\TestCase;

/**
 *
 */
class RuflectorTest extends TestCase
{
    // Singular to plural
    private array $s2PAssets = [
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
        'сложный тест'  => 'сложные тесты'
        //'корень дерева' => 'корни деревьев',
        //'корень петрушки' => 'корни петрушки',
    ];
    
    /**
     * @return void
     */
    public function testPluralize(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        
        $pluralizations = $this->s2PAssets;
        
        // Act and Assert
        foreach ( $pluralizations as $input => $expected ) {
            static::assertEquals($expected, $ruflector->pluralize($input), sprintf(
                'Failed pluralizing "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $ruflector->pluralize($input)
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
            static::assertEquals($expected, $ruflector->singularize($input), sprintf(
                'Failed singularizing "%s". Expected "%s", got "%s"',
                $input,
                $expected,
                $ruflector->singularize($input)
            ));
        }
    }
}
