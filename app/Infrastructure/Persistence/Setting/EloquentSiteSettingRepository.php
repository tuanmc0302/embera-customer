<?php

namespace App\Infrastructure\Persistence\Setting;

use App\Domain\Setting\Contracts\SiteSettingRepositoryInterface;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;

class EloquentSiteSettingRepository implements SiteSettingRepositoryInterface
{
    public function getAllIndexed(): Collection
    {
        return SiteSetting::query()
            ->get()
            ->keyBy('key');
    }

    public function upsert(string $key, string $type, ?string $value): void
    {
        SiteSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'type' => $type,
                'value' => $value,
            ],
        );
    }
}
