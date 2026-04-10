<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;

class DeleteNewsArticle
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(NewsArticle $article): void
    {
        $this->newsArticleRepository->delete($article);
    }
}
