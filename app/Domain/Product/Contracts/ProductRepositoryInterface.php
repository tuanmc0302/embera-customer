<?php

namespace App\Domain\Product\Contracts;

use App\Models\ProductItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator;

    public function getActiveByLocale(string $locale): Collection;

    public function findById(int $id): ?ProductItem;

    public function create(array $data): ProductItem;

    public function update(int $id, array $data): void;

    public function delete(int $id): void;
}
