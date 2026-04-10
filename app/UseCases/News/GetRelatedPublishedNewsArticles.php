<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;
use Illuminate\Support\Collection;

class GetRelatedPublishedNewsArticles
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(NewsArticle $article, int $limit = 3): Collection
    {
        return $this->newsArticleRepository->getRelatedPublishedArticles($article, $limit);
    }
}
