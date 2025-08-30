<?php

namespace App\Domain\Auth\DTO;

class AuthResult
{
    public function __construct(
        public bool $ok,
        public ?string $message = null
    ) {}
}