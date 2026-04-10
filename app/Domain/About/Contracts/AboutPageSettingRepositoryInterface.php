<?php

namespace App\Domain\About\Contracts;

interface AboutPageSettingRepositoryInterface
{
    public function getAll(): array;

    public function getByLocale(string $locale): ?array;

    public function updateMany(array $settings): void;
}
