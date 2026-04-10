<?php

namespace App\Support;

use App\Domain\Setting\Contracts\SiteSettingRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSettingsManager
{
    public function __construct(
        private readonly SiteSettingRepositoryInterface $siteSettingRepository,
    ) {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $field = $this->findFieldDefinition($key);
        $fallback = $field['default'] ?? $default;
        $value = $this->all()->get($key);

        if ($field && ($field['type'] ?? null) === 'image' && $fallback && ! $value) {
            return asset($fallback);
        }

        return $value ?? $fallback;
    }

    public function all(): Collection
    {
        return Cache::rememberForever('site_settings.values', function () {
            if (! Schema::hasTable('site_settings')) {
                return collect();
            }

            return $this->siteSettingRepository->getAllIndexed()
                ->mapWithKeys(fn ($setting) => [$setting->key => $setting->value]);
        });
    }

    public function forgetCache(): void
    {
        Cache::forget('site_settings.values');
    }

    public function definitions(): array
    {
        return config('site_settings.sections', []);
    }

    public function findFieldDefinition(string $key): ?array
    {
        foreach ($this->definitions() as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                if (($field['key'] ?? null) === $key) {
                    return $field;
                }
            }
        }

        return null;
    }
}
