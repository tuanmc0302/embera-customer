<?php

namespace App\Infrastructure\Persistence\Faq;

use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use App\Models\FaqGroup;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentFaqRepository implements FaqRepositoryInterface
{
    public function getAdminGroups(): Collection
    {
        return FaqGroup::query()
            ->with('items')
            ->orderBy('locale')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getFrontendGroups(string $locale): Collection
    {
        return FaqGroup::query()
            ->with('items')
            ->where('locale', $locale)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findGroupById(int $id): ?FaqGroup
    {
        return FaqGroup::query()->with('items')->find($id);
    }

    public function createGroupWithItems(array $data): FaqGroup
    {
        return DB::transaction(function () use ($data) {
            $group = FaqGroup::query()->create([
                'locale' => $data['locale'],
                'title' => $data['title'],
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            $group->items()->createMany($this->normalizeItems($data['items'] ?? []));

            return $group->fresh('items');
        });
    }

    public function updateGroupWithItems(int $id, array $data): FaqGroup
    {
        return DB::transaction(function () use ($id, $data) {
            $group = $this->findGroupById($id);

            if (! $group) {
                throw new ModelNotFoundException();
            }

            $group->update([
                'locale' => $data['locale'],
                'title' => $data['title'],
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            $group->items()->delete();
            $group->items()->createMany($this->normalizeItems($data['items'] ?? []));

            return $group->fresh('items');
        });
    }

    public function deleteGroup(int $id): void
    {
        $group = $this->findGroupById($id);

        if (! $group) {
            throw new ModelNotFoundException();
        }

        $group->delete();
    }

    private function normalizeItems(array $items): array
    {
        return collect($items)
            ->filter(fn (array $item) => trim((string) ($item['question'] ?? '')) !== '' && trim((string) ($item['answer'] ?? '')) !== '')
            ->map(fn (array $item) => [
                'question' => $item['question'],
                'answer' => $item['answer'],
                'sort_order' => $item['sort_order'] ?? 0,
            ])
            ->values()
            ->all();
    }
}
