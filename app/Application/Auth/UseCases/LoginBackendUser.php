<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\DataTransferObjects\BackendLoginData;
use App\Domain\Auth\Contracts\BackendAuthenticatorInterface;
use App\Models\User;

class LoginBackendUser
{
    public function __construct(
        private readonly BackendAuthenticatorInterface $backendAuthenticator
    ) {
    }

    public function handle(BackendLoginData $data): ?User
    {
        return $this->backendAuthenticator->attempt($data);
    }
}
