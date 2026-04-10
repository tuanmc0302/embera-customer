<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Models\NewsCategory;
use Illuminate\Support\Str;

class CreateNewsCategory
{
    public function __construct(
        private readonly NewsCategoryRepositoryInterface $newsCategoryRepository,
    ) {
    }

    public function handle(array $data): NewsCategory
    {
        return $this->newsCategoryRepository->create($this->normalize($data));
    }

    private function normalize(array $data): array
    {
        $name = trim($data['name']);
        $slug = $this->generateUniqueSlug($data['slug'] ?: $name);

        return [
            'locale' => $data['locale'],
            'name' => $name,
            'slug' => $slug,
            'description' => $data['description'] ?: null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'status' => (bool) ($data['status'] ?? true),
        ];
    }

    private function generateUniqueSlug(string $value): string
    {
        $baseSlug = Str::slug($value) ?: 'danh-muc';
        $slug = $baseSlug;
        $suffix = 1;

        while ($this->newsCategoryRepository->slugExists($slug)) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
