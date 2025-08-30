<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Auth\Contracts\UserRepository;
use App\Domain\Auth\Contracts\PasswordHasher;
use App\Domain\Auth\Verifiers\BcryptVerifier;
use App\Infrastructure\Auth\MainUserRepository;
use App\Domain\Auth\Verifiers\CompositeVerifier;
use App\Infrastructure\Auth\VerifyPasswordHasher;
use App\Domain\Auth\Contracts\CredentialsVerifier;

class AuthBindingServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(UserRepository::class, MainUserRepository::class);
        $this->app->bind(PasswordHasher::class, VerifyPasswordHasher::class);

        $this->app->bind(CredentialsVerifier::class, function ($app) {
            return new CompositeVerifier([
                new BcryptVerifier($app->make(PasswordHasher::class))
            ]);
        });
    }
}