<?php

namespace App\UseCases\Seo;

use App\Domain\Seo\Contracts\SeoSettingRepositoryInterface;

class UpdateSeoSettings
{
    public function __construct(
        private readonly SeoSettingRepositoryInterface $seoSettingRepository
    ) {
    }

    public function handle(array $settings): void
    {
        $this->seoSettingRepository->updateMany($settings);
    }
}
