<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;

class FindPublishedNewsArticleBySlug
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(string $slug): ?NewsArticle
    {
        return $this->newsArticleRepository->findPublishedBySlug($slug);
    }
}
