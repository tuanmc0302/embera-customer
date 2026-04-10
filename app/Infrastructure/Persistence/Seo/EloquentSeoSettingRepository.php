<?php

namespace App\Infrastructure\Persistence\Seo;

use App\Domain\Seo\Contracts\SeoSettingRepositoryInterface;
use App\Models\SeoSetting;

class EloquentSeoSettingRepository implements SeoSettingRepositoryInterface
{
    public function getSettingsByPages(array $pages): array
    {
        $storedSettings = SeoSetting::query()->get()->keyBy(fn (SeoSetting $setting) => "{$setting->page_key}.{$setting->locale}");

        return collect($pages)->mapWithKeys(function (array $page, string $key) use ($storedSettings) {
            return [
                $key => [
                    'title' => $page['title'],
                    'vi' => $this->mapSetting($storedSettings->get("{$key}.vi")),
                    'en' => $this->mapSetting($storedSettings->get("{$key}.en")),
                ],
            ];
        })->all();
    }

    public function updateMany(array $settings): void
    {
        foreach ($settings as $pageKey => $locales) {
            foreach (['vi', 'en'] as $locale) {
                SeoSetting::query()->updateOrCreate(
                    [
                        'page_key' => $pageKey,
                        'locale' => $locale,
                    ],
                    $locales[$locale]
                );
            }
        }
    }

    public function getPageTitle(string $pageKey, string $locale): ?string
    {
        return SeoSetting::query()
            ->where('page_key', $pageKey)
            ->where('locale', $locale)
            ->value('page_title');
    }

    private function mapSetting(?SeoSetting $setting): array
    {
        return [
            'page_title' => $setting?->page_title ?? '',
            'meta_title' => $setting?->meta_title ?? '',
            'meta_description' => $setting?->meta_description ?? '',
            'meta_keywords' => $setting?->meta_keywords ?? '',
            'og_title' => $setting?->og_title ?? '',
            'og_description' => $setting?->og_description ?? '',
            'canonical_url' => $setting?->canonical_url ?? '',
            'robots' => $setting?->robots ?? 'index,follow',
        ];
    }
}
