<?php

namespace App\Exceptions;

use RuntimeException;

class RoutingException extends RuntimeException
{
    public function __construct(
        private string $errorCode,
        string $message,
        private int $httpStatus = 503,
        private bool $retryable = false
    ) {
        parent::__construct($message);
    }

    public function errorCode(): string
    {
        return $this->errorCode;
    }

    public function httpStatus(): int
    {
        return $this->httpStatus;
    }

    public function retryable(): bool
    {
        return $this->retryable;
    }

    public function toArray(): array
    {
        return [
            'status' => 'error',
            'code' => $this->errorCode,
            'message' => $this->getMessage(),
            'retryable' => $this->retryable,
        ];
    }
}