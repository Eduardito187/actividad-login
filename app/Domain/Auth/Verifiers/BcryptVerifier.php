<?php

namespace App\Domain\Auth\Verifiers;

use App\Models\User;
use App\Domain\Auth\Contracts\PasswordHasher;
use App\Domain\Auth\Contracts\CredentialsVerifier;

class BcryptVerifier implements CredentialsVerifier
{
    /**
     * @var PasswordHasher
     */
    protected $hasher;

    /**
     * Constructor
     * 
     * @param PasswordHasher $hasher
     */
    public function __construct(PasswordHasher $hasher) {
        $this->hasher = $hasher;
    }

    /**
     * @param User $user
     * @param string $plainPassword
     * @return bool
     */
    public function verify(User $user, string $plainPassword): bool
    {
        return $this->hasher->check($plainPassword, $user->password);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function needsRehash(User $user): bool
    {
        return false;
    }
}