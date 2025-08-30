<?php

namespace App\Domain\Auth\Services;

use App\Models\User;
use App\Domain\Auth\DTO\AuthResult;
use Illuminate\Support\Facades\Auth;
use App\Domain\Auth\DTO\RegisterData;
use App\Domain\Auth\Contracts\UserRepository;
use App\Domain\Auth\Contracts\PasswordHasher;
use App\Domain\Auth\Contracts\CredentialsVerifier;

class AuthService
{
    /**
     * @var UserRepository
     */
    protected $users;

    /**
     * @var PasswordHasher
     */
    protected $hasher;

    /**
     * @var CredentialsVerifier
     */
    protected $verifier;

    /**
     * Construct
     * 
     * @param UserRepository $users
     * @param PasswordHasher $hasher
     * @param CredentialsVerifier $verifier
     */
    public function __construct(
        UserRepository $users,
        PasswordHasher $hasher,
        CredentialsVerifier $verifier
    ) {
        $this->users = $users;
        $this->hasher = $hasher;
        $this->verifier = $verifier;
    }

    /**
     * @param RegisterData $data
     * @return User|null
     */
    public function register(RegisterData $data): User
    {
        return $this->users->create([
            'name'     => $data->name,
            'email'    => $data->email,
            'password' => $this->hasher->make($data->password),
        ]);
    }

    /**
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return AuthResult
     */
    public function login(string $email, string $password, bool $remember = false): AuthResult
    {
        $user = $this->users->findByEmail($email);

        if (!$user) {
            return new AuthResult(false, 'Credenciales no válidas.');
        }

        if (!$this->verifier->verify($user, $password)) {
            return new AuthResult(false, 'Credenciales no válidas.');
        }

        if ($this->verifier->needsRehash($user)) {
            $this->users->update($user, ['password' => $this->hasher->make($password)]);
        }

        Auth::login($user, $remember);
        //request()->session()->regenerate();

        return new AuthResult(true, 'Inicio de sesión exitoso.');
    }
}