<?php

namespace App\UseCases\About;

use App\Domain\About\Contracts\AboutPageSettingRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class GetAboutPageContent
{
    public function __construct(
        private readonly AboutPageSettingRepositoryInterface $aboutPageSettingRepository
    ) {
    }

    public function handle(string $locale): array
    {
        $fallback = [
            'hero_title' => trans('frontend.pages.about.hero.title', [], $locale),
            'hero_excerpt' => trans('frontend.pages.about.hero.excerpt', [], $locale),
            'sections' => trans('frontend.pages.about.sections', [], $locale),
        ];

        if (! Schema::hasTable('about_page_settings')) {
            return $fallback;
        }

        $setting = $this->aboutPageSettingRepository->getByLocale($locale);

        if (! $setting) {
            return $fallback;
        }

        return [
            'hero_title' => $setting['hero_title'] ?: $fallback['hero_title'],
            'hero_excerpt' => $setting['hero_excerpt'] ?: $fallback['hero_excerpt'],
            'sections' => ! empty($setting['sections']) ? $setting['sections'] : $fallback['sections'],
        ];
    }
}
