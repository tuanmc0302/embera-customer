<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;
use Illuminate\Support\Str;

class UpdateNewsCategory
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(NewsCategory $category, array $data): NewsCategory
    {
        return $this->newsCategoryRepository->update($category, $this->normalize($data));
    }

    private function normalize(array $data): array
    {
        $name = trim($data['name']);
        $slug = $this->generateUniqueSlug($data['slug'] ?: $name, $data['id'] ?? null);

        return [
            'locale' => $data['locale'],
            'name' => $name,
            'slug' => $slug,
            'description' => $data['description'] ?: null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'status' => (bool) ($data['status'] ?? true),
        ];
    }

    private function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value) ?: 'danh-muc';
        $slug = $baseSlug;
        $suffix = 1;

        while ($this->newsCategoryRepository->slugExists($slug, $ignoreId)) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
