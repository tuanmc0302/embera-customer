<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\UseCases\News\FindPublishedNewsArticle;
use App\UseCases\News\GetPublishedNewsArticles;
use App\UseCases\News\GetRelatedPublishedNewsArticles;
use App\UseCases\Seo\GetSeoPageTitle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(
        private readonly GetPublishedNewsArticles $getPublishedNewsArticles,
        private readonly FindPublishedNewsArticle $findPublishedNewsArticle,
        private readonly GetRelatedPublishedNewsArticles $getRelatedPublishedNewsArticles,
        private readonly GetSeoPageTitle $getSeoPageTitle,
    ) {
    }

    public function index(): View
    {
        $locale = $this->applyLocale();

        return view('frontend.pages.news', [
            'hero' => [
                'title' => $this->getSeoPageTitle->handle('news', $locale, __('frontend.pages.news.hero.title')),
                'image' => asset('frontend/embera/assets/images/photo.jpg'),
            ],
            'articles' => $this->getPublishedNewsArticles->handle($locale, 9),
            'locale' => $locale,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $locale = $this->applyLocale();
        $article = $this->findPublishedNewsArticle->handle($locale, $slug);

        abort_if(! $article, 404);

        return view('frontend.pages.news-show', [
            'article' => $article,
            'hero' => [
                'title' => $article->title,
                'image' => $article->thumbnail ?: asset('frontend/embera/assets/images/photo.jpg'),
            ],
            'canonicalUrl' => $request->url(),
            'relatedArticles' => $this->getRelatedPublishedNewsArticles->handle($article),
        ]);
    }

    private function applyLocale(): string
    {
        $routeName = request()->route()?->getName() ?? '';
        $locale = str_starts_with($routeName, 'frontend.en.') ? 'en' : 'vi';
        app()->setLocale($locale);

        return $locale;
    }
}
