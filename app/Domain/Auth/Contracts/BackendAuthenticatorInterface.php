<?php

namespace App\Domain\Auth\Contracts;

use App\Application\Auth\DataTransferObjects\BackendLoginData;
use App\Models\User;

interface BackendAuthenticatorInterface
{
    public function attempt(BackendLoginData $data): ?User;

    public function logout(): void;
}
