<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;

class DeleteNewsCategory
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(NewsCategory $category): void
    {
        $this->newsCategoryRepository->delete($category);
    }
}
