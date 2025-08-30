<?php

namespace App\Infrastructure\Auth;

use Illuminate\Support\Facades\Hash;
use App\Domain\Auth\Contracts\PasswordHasher;

class VerifyPasswordHasher implements PasswordHasher
{
    /**
     * @param string $plain
     * @return string
     */
    public function make(string $plain): string
    {
        return Hash::make($plain);
    }

    /**
     * @param string $plain
     * @param string $hashed
     * @return bool
     */
    public function check(string $plain, string $hashed): bool
    {
        return Hash::check($plain, $hashed);
    }
}