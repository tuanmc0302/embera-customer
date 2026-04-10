<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetPaginatedNewsCategoriesForAdmin
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->newsCategoryRepository->paginateForAdmin($filters, $perPage);
    }
}
