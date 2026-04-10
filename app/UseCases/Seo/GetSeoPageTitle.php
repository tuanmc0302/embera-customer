<?php

namespace App\UseCases\Seo;

use App\Domain\Seo\Contracts\SeoSettingRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class GetSeoPageTitle
{
    public function __construct(
        private readonly SeoSettingRepositoryInterface $seoSettingRepository
    ) {
    }

    public function handle(string $pageKey, string $locale, string $fallback): string
    {
        if (! Schema::hasTable('seo_settings')) {
            return $fallback;
        }

        return $this->seoSettingRepository->getPageTitle($pageKey, $locale) ?: $fallback;
    }
}
