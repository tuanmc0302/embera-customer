<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentNewsArticleRepository implements NewsArticleRepositoryInterface
{
    public function paginateForAdmin(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return NewsArticle::query()
            ->with('category')
            ->when($filters['keyword'] ?? null, function (Builder $query, string $keyword) {
                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('slug', 'like', '%'.$keyword.'%');
                });
            })
            ->when($filters['locale'] ?? null, fn (Builder $query, string $locale) => $query->where('locale', $locale))
            ->when(isset($filters['status']) && $filters['status'] !== '', function (Builder $query) use ($filters) {
                $query->where('status', $filters['status'] === 'published');
            })
            ->when(isset($filters['display_status']) && $filters['display_status'] !== '', function (Builder $query) use ($filters) {
                $query->where('display_status', $filters['display_status'] === 'visible');
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?NewsArticle
    {
        return NewsArticle::query()->find($id);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return NewsArticle::query()
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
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
        $article->forceFill([
            'display_status' => false,
            'status' => false,
        ])->save();
    }

    public function paginatePublishedByLocale(string $locale, int $perPage = 9): LengthAwarePaginator
    {
        return NewsArticle::query()
            ->with('category')
            ->where('locale', $locale)
            ->where('status', true)
            ->where('display_status', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function findPublishedByLocaleAndSlug(string $locale, string $slug): ?NewsArticle
    {
        return NewsArticle::query()
            ->with('category')
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('status', true)
            ->where('display_status', true)
            ->first();
    }

    public function findPublishedBySlug(string $slug): ?NewsArticle
    {
        return NewsArticle::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('status', true)
            ->where('display_status', true)
            ->orderByRaw("CASE WHEN locale = 'vi' THEN 0 ELSE 1 END")
            ->first();
    }

    public function getRelatedPublishedArticles(NewsArticle $article, int $limit = 3): Collection
    {
        if (! $article->category_id) {
            return collect();
        }

        return NewsArticle::query()
            ->with('category')
            ->where('locale', $article->locale)
            ->where('category_id', $article->category_id)
            ->where('status', true)
            ->where('display_status', true)
            ->whereKeyNot($article->id)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
