<?php

namespace App\Domain\Shop\Contracts;

use App\Models\WpShop;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ShopRepositoryInterface
{
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function getProvinces(): Collection;

    public function findById(int $id): ?WpShop;

    public function create(array $data): WpShop;

    public function update(int $id, array $data): WpShop;

    public function delete(int $id): void;
}
