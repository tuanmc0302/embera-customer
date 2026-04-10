<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;

class FindNewsArticle
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(int $id): ?NewsArticle
    {
        return $this->newsArticleRepository->findById($id);
    }
}
