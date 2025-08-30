<?php

namespace App\Domain\Auth\Contracts;

use App\Models\User;

interface CredentialsVerifier
{
    /**
     * @param User $user
     * @param string $plainPassword
     * @return bool
     */
    public function verify(User $user, string $plainPassword): bool;

    /**
     * @param User $user
     * @return bool
     */
    public function needsRehash(User $user): bool;
}