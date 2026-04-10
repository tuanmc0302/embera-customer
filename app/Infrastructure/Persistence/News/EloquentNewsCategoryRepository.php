<?php

namespace App\Infrastructure\Persistence\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentNewsCategoryRepository implements NewsCategoryRepositoryInterface
{
    public function paginateForAdmin(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return NewsCategory::query()
            ->when($filters['keyword'] ?? null, function (Builder $query, string $keyword) {
                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery
                        ->where('name', 'like', '%'.$keyword.'%')
                        ->orWhere('slug', 'like', '%'.$keyword.'%');
                });
            })
            ->when($filters['locale'] ?? null, fn (Builder $query, string $locale) => $query->where('locale', $locale))
            ->when(isset($filters['status']) && $filters['status'] !== '', function (Builder $query) use ($filters) {
                $query->where('status', $filters['status'] === 'active');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getActiveByLocale(string $locale): Collection
    {
        return NewsCategory::query()
            ->where('locale', $locale)
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getAllActive(): Collection
    {
        return NewsCategory::query()
            ->where('status', true)
            ->orderBy('locale')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?NewsCategory
    {
        return NewsCategory::query()->find($id);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return NewsCategory::query()
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
    }

    public function create(array $data): NewsCategory
    {
        return NewsCategory::query()->create($data);
    }

    public function update(NewsCategory $category, array $data): NewsCategory
    {
        $category->fill($data);
        $category->save();

        return $category->refresh();
    }

    public function delete(NewsCategory $category): void
    {
        $category->delete();
    }
}
