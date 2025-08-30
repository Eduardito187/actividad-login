<?php

namespace App\Domain\Auth\Contracts;

interface PasswordHasher
{
    /**
     * @param string $plain
     * @return string
     */
    public function make(string $plain): string;

    /**
     * @param string $plain
     * @param string $hashed
     * @return bool
     */
    public function check(string $plain, string $hashed): bool;
}