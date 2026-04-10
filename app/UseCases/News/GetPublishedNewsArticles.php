<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetPublishedNewsArticles
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(string $locale, int $perPage = 9): LengthAwarePaginator
    {
        return $this->newsArticleRepository->paginatePublishedByLocale($locale, $perPage);
    }
}
