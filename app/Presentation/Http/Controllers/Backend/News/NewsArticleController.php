<?php

namespace App\Presentation\Http\Controllers\Backend\News;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\News\StoreNewsArticleRequest;
use App\Presentation\Http\Requests\Backend\News\UpdateNewsArticleRequest;
use App\UseCases\News\CreateNewsArticle;
use App\UseCases\News\DeleteNewsArticle;
use App\UseCases\News\FindNewsArticle;
use App\UseCases\News\GetPaginatedNewsArticlesForAdmin;
use App\UseCases\News\UpdateNewsArticle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NewsArticleController extends BackendController
{
    public function __construct(
        private readonly GetPaginatedNewsArticlesForAdmin $getPaginatedNewsArticlesForAdmin,
        private readonly FindNewsArticle $findNewsArticle,
        private readonly CreateNewsArticle $createNewsArticle,
        private readonly UpdateNewsArticle $updateNewsArticle,
        private readonly DeleteNewsArticle $deleteNewsArticle,
    ) {
    }

    public function index(): View
    {
        $filters = request()->only(['keyword', 'locale', 'status']);

        return view('backend.news.index', [
            'articles' => $this->getPaginatedNewsArticlesForAdmin->handle($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('backend.news.create', [
            'article' => null,
            'robotsOptions' => $this->robotsOptions(),
        ]);
    }

    public function store(StoreNewsArticleRequest $request): RedirectResponse
    {
        $article = $this->createNewsArticle->handle($request->validated());

        return redirect()
            ->route('admin.news.edit', $article->id)
            ->with('status', 'Đã tạo bài viết mới.');
    }

    public function edit(int $article): View
    {
        $newsArticle = $this->findNewsArticle->handle($article);

        abort_if(! $newsArticle, 404);

        return view('backend.news.edit', [
            'article' => $newsArticle,
            'robotsOptions' => $this->robotsOptions(),
        ]);
    }

    public function update(UpdateNewsArticleRequest $request, int $article): RedirectResponse
    {
        $newsArticle = $this->findNewsArticle->handle($article);

        abort_if(! $newsArticle, 404);

        $this->updateNewsArticle->handle($newsArticle, $request->validated());

        return redirect()
            ->route('admin.news.edit', $newsArticle->id)
            ->with('status', 'Đã cập nhật bài viết.');
    }

    public function destroy(int $article): RedirectResponse
    {
        $newsArticle = $this->findNewsArticle->handle($article);

        abort_if(! $newsArticle, 404);

        $this->deleteNewsArticle->handle($newsArticle);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Đã xóa bài viết.');
    }

    private function robotsOptions(): array
    {
        return [
            'index,follow' => 'Index, Follow',
            'noindex,follow' => 'No Index, Follow',
            'index,nofollow' => 'Index, No Follow',
            'noindex,nofollow' => 'No Index, No Follow',
        ];
    }
}
