<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use Illuminate\Support\Collection;

class GetActiveNewsCategories
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(?string $locale = null): Collection
    {
        if ($locale) {
            return $this->newsCategoryRepository->getActiveByLocale($locale);
        }

        return $this->newsCategoryRepository->getAllActive();
    }
}
