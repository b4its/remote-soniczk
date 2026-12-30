<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class BankBridgeException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 422,
        public readonly bool $unauthorized = false,
    ) {
        parent::__construct($message);
    }
}
