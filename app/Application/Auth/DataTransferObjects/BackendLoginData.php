<?php

namespace App\Application\Auth\DataTransferObjects;

class BackendLoginData
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly bool $remember
    ) {
    }

    /**
     * @param array{email:string,password:string,remember?:bool} $attributes
     */
    public static function fromArray(array $attributes): self
    {
        return new self(
            email: $attributes['email'],
            password: $attributes['password'],
            remember: (bool) ($attributes['remember'] ?? false),
        );
    }
}
