<?php

namespace App\Domain\News\Contracts;

use App\Models\NewsArticle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface NewsArticleRepositoryInterface
{
    public function paginateForAdmin(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function findById(int $id): ?NewsArticle;

    public function slugExists(string $slug, ?int $ignoreId = null): bool;

    public function create(array $data): NewsArticle;

    public function update(NewsArticle $article, array $data): NewsArticle;

    public function delete(NewsArticle $article): void;

    public function paginatePublishedByLocale(string $locale, int $perPage = 9): LengthAwarePaginator;

    public function findPublishedByLocaleAndSlug(string $locale, string $slug): ?NewsArticle;

    public function findPublishedBySlug(string $slug): ?NewsArticle;

    public function getRelatedPublishedArticles(NewsArticle $article, int $limit = 3): Collection;
}
