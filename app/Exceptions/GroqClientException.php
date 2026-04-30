<?php

namespace App\Exceptions;

use RuntimeException;

class GroqClientException extends RuntimeException
{
    public function __construct(string $message, protected int $status = 502)
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->status;
    }
}
