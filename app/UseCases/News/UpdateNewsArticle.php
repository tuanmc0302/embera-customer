<?php

namespace App\UseCases\News;

use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Models\NewsArticle;
use Illuminate\Support\Str;

class UpdateNewsArticle
{
    public function __construct(
        private readonly NewsArticleRepositoryInterface $newsArticleRepository,
    ) {
    }

    public function handle(NewsArticle $article, array $data): NewsArticle
    {
        return $this->newsArticleRepository->update($article, $this->normalize($data));
    }

    private function normalize(array $data): array
    {
        $slug = $data['slug'] ?: Str::slug($data['title']);

        return [
            'locale' => $data['locale'],
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?: null,
            'thumbnail' => $data['thumbnail'] ?: null,
            'content' => $data['content'] ?: null,
            'is_published' => (bool) ($data['is_published'] ?? false),
            'published_at' => $data['published_at'] ?: null,
            'meta_title' => $data['meta_title'] ?: null,
            'meta_description' => $data['meta_description'] ?: null,
            'meta_keywords' => $data['meta_keywords'] ?: null,
            'og_title' => $data['og_title'] ?: null,
            'og_description' => $data['og_description'] ?: null,
            'og_image' => $data['og_image'] ?: null,
            'canonical_url' => $data['canonical_url'] ?: null,
            'robots' => $data['robots'] ?: 'index,follow',
        ];
    }
}
