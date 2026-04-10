<?php

namespace App\Domain\Setting\Contracts;

use Illuminate\Support\Collection;

interface SiteSettingRepositoryInterface
{
    public function getAllIndexed(): Collection;

    public function upsert(string $key, string $type, ?string $value): void;
}
