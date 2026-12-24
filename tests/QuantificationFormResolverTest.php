<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Ruflector\Quantification\QuantificationForm;
use Ruflector\Quantification\QuantificationFormResolver;

final class QuantificationFormResolverTest extends TestCase
{
    /** @return void */
    public function testFormSelection(): void
    {
        // Arrange
        $cases = [
            [QuantificationForm::NOMINATIVE_SINGULAR, [1, 21, 101, 121, 1001]],
            [QuantificationForm::GENITIVE_SINGULAR, [2, 3, 4, 22, 23, 24, 104, 122]],
            [QuantificationForm::GENITIVE_PLURAL, [
                0, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 20, 25, 100,
                111, 112, 113, 114, 1000, 1011, PHP_INT_MAX, PHP_INT_MIN,
            ]],
        ];

        // Act and Assert
        foreach ( $cases as [$expected, $numbers] ) {
            foreach ( $numbers as $number ) {
                static::assertSame($expected, QuantificationFormResolver::resolve($number), (string)$number);
                if ( $number > 0 ) {
                    static::assertSame($expected, QuantificationFormResolver::resolve(-$number), (string)-$number);
                }
            }
        }
    }
}
