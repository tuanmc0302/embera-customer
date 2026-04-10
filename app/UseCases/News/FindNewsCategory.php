<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;

class FindNewsCategory
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(int $id): ?NewsCategory
    {
        return $this->newsCategoryRepository->findById($id);
    }
}
