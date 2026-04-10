<?php

namespace App\Infrastructure\Persistence\About;

use App\Domain\About\Contracts\AboutPageSettingRepositoryInterface;
use App\Models\AboutPageSetting;

class EloquentAboutPageSettingRepository implements AboutPageSettingRepositoryInterface
{
    public function getAll(): array
    {
        return AboutPageSetting::query()
            ->get()
            ->keyBy('locale')
            ->map(fn (AboutPageSetting $setting) => $this->mapSetting($setting))
            ->all();
    }

    public function getByLocale(string $locale): ?array
    {
        $setting = AboutPageSetting::query()->where('locale', $locale)->first();

        return $setting ? $this->mapSetting($setting) : null;
    }

    public function updateMany(array $settings): void
    {
        foreach (['vi', 'en'] as $locale) {
            AboutPageSetting::query()->updateOrCreate(
                ['locale' => $locale],
                [
                    'hero_title' => $settings[$locale]['hero_title'] ?? null,
                    'hero_excerpt' => $settings[$locale]['hero_excerpt'] ?? null,
                    'sections_json' => $settings[$locale]['sections'] ?? [],
                ]
            );
        }
    }

    private function mapSetting(AboutPageSetting $setting): array
    {
        return [
            'hero_title' => $setting->hero_title ?? '',
            'hero_excerpt' => $setting->hero_excerpt ?? '',
            'sections' => $setting->sections_json ?? [],
        ];
    }
}
