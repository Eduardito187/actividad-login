<?php

namespace App\Domain\Auth\Verifiers;

use App\Models\User;
use App\Domain\Auth\Contracts\CredentialsVerifier;

class CompositeVerifier implements CredentialsVerifier
{
    /**
     * @var array
     */
    protected $verifiers;

    /** 
     * Constructor
     * 
     * @param CredentialsVerifier[] $verifiers
     */
    public function __construct(array $verifiers) {
        $this->verifiers = $verifiers;
    }

    /**
     * @param User $user
     * @param string $plainPassword
     * @return bool
     */
    public function verify(User $user, string $plainPassword): bool
    {
        foreach ($this->verifiers as $v) {
            if ($v->verify($user, $plainPassword)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param User $user
     * @return bool
     */
    public function needsRehash(User $user): bool
    {
        foreach ($this->verifiers as $v) {
            if ($v->needsRehash($user)) {
                return true;
            }
        }
        return false;
    }
}