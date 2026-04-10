<?php

namespace App\Domain\News\Contracts;

use App\Models\NewsCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface NewsCategoryRepositoryInterface
{
    public function paginateForAdmin(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function getActiveByLocale(string $locale): Collection;

    public function getAllActive(): Collection;

    public function findById(int $id): ?NewsCategory;

    public function slugExists(string $slug, ?int $ignoreId = null): bool;

    public function create(array $data): NewsCategory;

    public function update(NewsCategory $category, array $data): NewsCategory;

    public function delete(NewsCategory $category): void;
}
