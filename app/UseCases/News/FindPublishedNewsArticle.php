<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;

class FindPublishedNewsArticle
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(string $locale, string $slug): ?NewsArticle
    {
        return $this->newsArticleRepository->findPublishedByLocaleAndSlug($locale, $slug);
    }
}
