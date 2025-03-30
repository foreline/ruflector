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
    /**
     * @return void
     */
    public function testPluralize(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        
        $pluralizations = [
            //'корень дерева' => 'корни деревьев',
            //'корень петрушки' => 'корни петрушки',
            'Контактное лицо' => 'Контактные лица',
            'страница'  => 'страницы',
            'мука'  => 'мука',
        ];
        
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
    public function testSingularize(): void
    {
        // Arrange
        $ruflector = new Ruflector();
        
        $singularizations = [
            'листы бумаги' => 'лист бумаги',
            'Страницы' => 'Страница',
            'листья растений' => 'лист растения',
            'обои'  => 'обои',
        ];
        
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
