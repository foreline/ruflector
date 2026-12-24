<?php
declare(strict_types=1);

namespace Ruflector\Quantification;

enum QuantificationForm: string
{
    case NOMINATIVE_SINGULAR = 'nominative_singular';
    case GENITIVE_SINGULAR = 'genitive_singular';
    case GENITIVE_PLURAL = 'genitive_plural';
}
