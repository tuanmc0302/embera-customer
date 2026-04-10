<?php

namespace App\Infrastructure\Persistence\Shop;

use App\Domain\Shop\Contracts\ShopRepositoryInterface;
use App\Models\WpShop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class EloquentShopRepository implements ShopRepositoryInterface
{
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $province = trim((string) ($filters['province'] ?? ''));
        $available = (string) ($filters['available'] ?? '');

        return WpShop::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($nestedQuery) use ($keyword) {
                    $nestedQuery
                        ->where('shop_name', 'like', "%{$keyword}%")
                        ->orWhere('shop_id', 'like', "%{$keyword}%")
                        ->orWhere('address', 'like', "%{$keyword}%");
                });
            })
            ->when($province !== '', fn ($query) => $query->where('province', $province))
            ->when(in_array($available, ['1', '0'], true), fn ($query) => $query->where('available', (int) $available))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString()
            ->onEachSide(1);
    }

    public function getProvinces(): Collection
    {
        return WpShop::query()
            ->whereNotNull('province')
            ->where('province', '!=', '')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');
    }

    public function findById(int $id): ?WpShop
    {
        return WpShop::query()->find($id);
    }

    public function create(array $data): WpShop
    {
        return WpShop::query()->create($data);
    }

    public function update(int $id, array $data): WpShop
    {
        $shop = $this->findById($id);

        if (! $shop) {
            throw new ModelNotFoundException();
        }

        $shop->update($data);

        return $shop->fresh();
    }

    public function delete(int $id): void
    {
        $shop = $this->findById($id);

        if (! $shop) {
            throw new ModelNotFoundException();
        }

        $shop->delete();
    }
}
