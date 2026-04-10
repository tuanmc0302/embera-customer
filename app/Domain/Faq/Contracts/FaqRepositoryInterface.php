<?php

namespace App\Domain\Faq\Contracts;

use App\Models\FaqGroup;
use Illuminate\Support\Collection;

interface FaqRepositoryInterface
{
    public function getAdminGroups(): Collection;

    public function getFrontendGroups(string $locale): Collection;

    public function findGroupById(int $id): ?FaqGroup;

    public function createGroupWithItems(array $data): FaqGroup;

    public function updateGroupWithItems(int $id, array $data): FaqGroup;

    public function deleteGroup(int $id): void;
}
