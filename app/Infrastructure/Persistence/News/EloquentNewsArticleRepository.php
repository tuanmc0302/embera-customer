<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentNewsArticleRepository implements NewsArticleRepositoryInterface
{
    public function paginateForAdmin(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return NewsArticle::query()
            ->when($filters['keyword'] ?? null, function (Builder $query, string $keyword) {
                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('slug', 'like', '%'.$keyword.'%');
                });
            })
            ->when($filters['locale'] ?? null, fn (Builder $query, string $locale) => $query->where('locale', $locale))
            ->when(isset($filters['status']) && $filters['status'] !== '', function (Builder $query) use ($filters) {
                $query->where('is_published', $filters['status'] === 'published');
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?NewsArticle
    {
        return NewsArticle::query()->find($id);
    }

    public function create(array $data): NewsArticle
    {
        return NewsArticle::query()->create($data);
    }

    public function update(NewsArticle $article, array $data): NewsArticle
    {
        $article->fill($data);
        $article->save();

        return $article->refresh();
    }

    public function delete(NewsArticle $article): void
    {
        $article->delete();
    }

    public function paginatePublishedByLocale(string $locale, int $perPage = 9): LengthAwarePaginator
    {
        return NewsArticle::query()
            ->where('locale', $locale)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function findPublishedByLocaleAndSlug(string $locale, string $slug): ?NewsArticle
    {
        return NewsArticle::query()
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->first();
    }
}
