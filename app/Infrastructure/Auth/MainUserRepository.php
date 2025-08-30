<?php

namespace App\Infrastructure\Auth;

use App\Models\User;
use App\Domain\Auth\Contracts\UserRepository;

class MainUserRepository implements UserRepository
{
    /**
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * @param array $attributes
     * @return User
     */
    public function create(array $attributes): User
    {
        return User::create($attributes);
    }

    /**
     * @param User $user
     * @param array $attributes
     * @return void
     */
    public function update(User $user, array $attributes): void
    {
        $user->fill($attributes)->save();
    }
} 