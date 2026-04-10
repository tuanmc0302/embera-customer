<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetPaginatedNewsArticlesForAdmin
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->newsArticleRepository->paginateForAdmin($filters, $perPage);
    }
}
