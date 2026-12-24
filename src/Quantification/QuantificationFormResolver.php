<?php
declare(strict_types=1);

namespace Ruflector\Quantification;

final class QuantificationFormResolver
{
    /**
     * @param int $number
     * @return QuantificationForm
     */
    public static function resolve(int $number): QuantificationForm
    {
        // Take the remainder first so PHP_INT_MIN never overflows to a float.
        $lastTwo = abs($number % 100);
        if ( $lastTwo >= 11 && $lastTwo <= 14 ) {
            return QuantificationForm::GENITIVE_PLURAL;
        }

        return match ( $lastTwo % 10 ) {
            1 => QuantificationForm::NOMINATIVE_SINGULAR,
            2, 3, 4 => QuantificationForm::GENITIVE_SINGULAR,
            default => QuantificationForm::GENITIVE_PLURAL,
        };
    }
}
