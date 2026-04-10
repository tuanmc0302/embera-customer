<?php

namespace App\Infrastructure\Persistence\Guide;

use App\Domain\Guide\Contracts\GuideRepositoryInterface;
use App\Models\GuideItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentGuideRepository implements GuideRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return GuideItem::query()
            ->when($filters['locale'] ?? null, fn ($query, $locale) => $query->where('locale', $locale))
            ->orderBy('locale')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();
    }

    public function getActiveByLocale(string $locale): Collection
    {
        return GuideItem::query()
            ->where('locale', $locale)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findById(int $id): ?GuideItem
    {
        return GuideItem::query()->find($id);
    }

    public function create(array $data): GuideItem
    {
        return GuideItem::query()->create($data);
    }

    public function update(int $id, array $data): void
    {
        GuideItem::query()->whereKey($id)->update($data);
    }

    public function delete(int $id): void
    {
        GuideItem::query()->whereKey($id)->delete();
    }
}
