<?php

namespace App\Domain\HomeWidget\Contracts;

interface HomeWidgetRepositoryInterface
{
    public function getForAdmin(): array;

    public function getForLocale(string $locale): array;

    public function updateMany(array $settings): void;
}
