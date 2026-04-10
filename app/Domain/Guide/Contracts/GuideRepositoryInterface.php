<?php

namespace App\Domain\Guide\Contracts;

use App\Models\GuideItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface GuideRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator;

    public function getActiveByLocale(string $locale): Collection;

    public function findById(int $id): ?GuideItem;

    public function create(array $data): GuideItem;

    public function update(int $id, array $data): void;

    public function delete(int $id): void;
}
