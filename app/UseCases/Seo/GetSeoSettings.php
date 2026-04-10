<?php

namespace App\UseCases\Seo;

use App\Domain\Seo\Contracts\SeoSettingRepositoryInterface;

class GetSeoSettings
{
    public function __construct(
        private readonly SeoSettingRepositoryInterface $seoSettingRepository
    ) {
    }

    public function handle(array $pages): array
    {
        return $this->seoSettingRepository->getSettingsByPages($pages);
    }
}
