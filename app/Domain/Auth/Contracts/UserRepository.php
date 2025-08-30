<?php

namespace App\Domain\Auth\Contracts;

use App\Models\User;

interface UserRepository
{
    /**
     * @param string $email
     * @return null|User
     */
    public function findByEmail(string $email): ?User;

    /**
     * @param array $attributes
     * @return null|User
     */
    public function create(array $attributes): User;

    /**
     * @param User $user
     * @param array $attributes
     * @return void
     */
    public function update(User $user, array $attributes): void;
}