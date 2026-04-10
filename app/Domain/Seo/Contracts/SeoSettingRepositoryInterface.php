<?php

namespace App\Domain\Seo\Contracts;

interface SeoSettingRepositoryInterface
{
    public function getSettingsByPages(array $pages): array;

    public function updateMany(array $settings): void;

    public function getPageTitle(string $pageKey, string $locale): ?string;
}
