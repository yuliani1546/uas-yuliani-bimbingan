<?php

namespace App\Exceptions;

use RuntimeException;

abstract class ApiException extends RuntimeException
{
    /** @param array<string, list<string>> $errors */
    public function __construct(
        string $message,
        public readonly string $errorCode,
        public readonly int $statusCode,
        public readonly array $errors = [],
    ) {
        parent::__construct($message);
    }
}
