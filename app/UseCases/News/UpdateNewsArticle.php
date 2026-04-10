<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UpdateNewsArticle
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
        private readonly StoreNewsThumbnail $storeNewsThumbnail,
    ) {
    }

    public function handle(NewsArticle $article, array $data): NewsArticle
    {
        return $this->newsArticleRepository->update($article, $this->normalize($data));
    }

    private function normalize(array $data): array
    {
        $title = trim($data['title']);
        $slug = $this->generateUniqueSlug($data['slug'] ?: $title, $data['id'] ?? null);
        $metaTitle = trim((string) ($data['meta_title'] ?? '')) ?: $title;
        $metaDescription = trim((string) ($data['meta_description'] ?? '')) ?: $title;
        $thumbnail = $this->resolveThumbnail($data['thumbnail'] ?? null, $data['current_thumbnail'] ?? null, $slug);

        return [
            'locale' => $data['locale'],
            'title' => $title,
            'author_name' => trim((string) ($data['author_name'] ?? '')) ?: ($data['current_author_name'] ?? 'Embera'),
            'category_id' => $data['category_id'] ?? null,
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?: null,
            'thumbnail' => $thumbnail,
            'content' => $data['content'] ?: null,
            'status' => (bool) ($data['status'] ?? false),
            'display_status' => (bool) ($data['display_status'] ?? true),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'meta_keywords' => $data['meta_keywords'] ?: null,
            'og_title' => $data['og_title'] ?: null,
            'og_description' => $data['og_description'] ?: null,
            'og_image' => $data['og_image'] ?: null,
            'canonical_url' => $data['canonical_url'] ?: null,
            'robots' => $data['robots'] ?: 'index,follow',
        ];
    }

    private function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value) ?: 'bai-viet';
        $slug = $baseSlug;
        $suffix = 1;

        while ($this->newsArticleRepository->slugExists($slug, $ignoreId)) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function resolveThumbnail(mixed $thumbnail, ?string $currentThumbnail, string $slug): ?string
    {
        if ($thumbnail instanceof UploadedFile) {
            return $this->storeNewsThumbnail->handle($thumbnail, $slug)['url'];
        }

        return $currentThumbnail ?: null;
    }
}
