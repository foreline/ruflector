<?php
declare(strict_types=1);

namespace Ruflector\Exception;

use Exception;
use Throwable;

/**
 *
 */
class NotImplementedException extends Exception
{
    /**
     * @param string $message
     * @param int $code
     * @param ?Throwable $previous
     */
    public function __construct(string $message = 'not implemented', int $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}