<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;

class UpdateNewsArticleOrder
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(NewsArticle $article, int $sortOrder): NewsArticle
    {
        return $this->newsArticleRepository->update($article, [
            'sort_order' => $sortOrder,
        ]);
    }
}
