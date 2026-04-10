<?php

namespace App\Infrastructure\Persistence\Product;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Models\ProductItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return ProductItem::query()
            ->when($filters['locale'] ?? null, fn ($query, $locale) => $query->where('locale', $locale))
            ->orderBy('locale')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();
    }

    public function getActiveByLocale(string $locale): Collection
    {
        return ProductItem::query()
            ->where('locale', $locale)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findById(int $id): ?ProductItem
    {
        return ProductItem::query()->find($id);
    }

    public function create(array $data): ProductItem
    {
        return ProductItem::query()->create($data);
    }

    public function update(int $id, array $data): void
    {
        ProductItem::query()->whereKey($id)->update($data);
    }

    public function delete(int $id): void
    {
        ProductItem::query()->whereKey($id)->delete();
    }
}
