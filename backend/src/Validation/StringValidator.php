<?php

namespace App\Validation;

use InvalidArgumentException;

class StringValidator
{
    public function assertIsString(mixed $data, string $message): void
    {
        if (gettype($data) !== 'string')  {
            throw new InvalidArgumentException($message);
        }
    }

    public function assertNotBlank(string $data, string $message): void
    {
        if (trim($data) === "") {
            throw new InvalidArgumentException($message);
        }
    }

    public function assertMaxLength(string $data, int $max_length, string $message): void
    {
        if (mb_strlen($data) > $max_length) {
            throw new InvalidArgumentException($message);
        }
    }

    public function assertMinLength(string $data, int $min_length, string $message): void
    {
        if (mb_strlen($data) < $min_length) {
            throw new InvalidArgumentException($message);
        }
    }
}