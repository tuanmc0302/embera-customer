<?php

namespace App\Presentation\Http\Controllers\Backend\News;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\News\UpdateNewsArticleOrderRequest;
use App\Presentation\Http\Requests\Backend\News\StoreNewsArticleRequest;
use App\Presentation\Http\Requests\Backend\News\UploadNewsArticleImageRequest;
use App\Presentation\Http\Requests\Backend\News\UpdateNewsArticleRequest;
use App\UseCases\News\CreateNewsArticle;
use App\UseCases\News\DeleteNewsArticle;
use App\UseCases\News\FindNewsArticle;
use App\UseCases\News\GetActiveNewsCategories;
use App\UseCases\News\GetPaginatedNewsArticlesForAdmin;
use App\UseCases\News\UploadNewsArticleImage;
use App\UseCases\News\UpdateNewsArticle;
use App\UseCases\News\UpdateNewsArticleOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class NewsArticleController extends BackendController
{
    public function __construct(
        private readonly GetPaginatedNewsArticlesForAdmin $getPaginatedNewsArticlesForAdmin,
        private readonly FindNewsArticle $findNewsArticle,
        private readonly GetActiveNewsCategories $getActiveNewsCategories,
        private readonly CreateNewsArticle $createNewsArticle,
        private readonly UpdateNewsArticle $updateNewsArticle,
        private readonly UpdateNewsArticleOrder $updateNewsArticleOrder,
        private readonly DeleteNewsArticle $deleteNewsArticle,
        private readonly UploadNewsArticleImage $uploadNewsArticleImage,
    ) {
    }

    public function index(): View
    {
        $filters = request()->only(['keyword', 'locale', 'status', 'display_status']);

        return view('backend.news.index', [
            'articles' => $this->getPaginatedNewsArticlesForAdmin->handle($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('backend.news.create', [
            'article' => null,
            'categories' => $this->getActiveNewsCategories->handle(),
            'robotsOptions' => $this->robotsOptions(),
        ]);
    }

    public function store(StoreNewsArticleRequest $request): RedirectResponse
    {
        $article = $this->createNewsArticle->handle(array_merge(
            $request->validated(),
            [
                'thumbnail' => $request->file('thumbnail'),
                'author_name' => auth()->user()?->full_name ?: auth()->user()?->username ?: 'Embera',
            ],
        ));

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
            'categories' => $this->getActiveNewsCategories->handle(),
            'robotsOptions' => $this->robotsOptions(),
        ]);
    }

    public function update(UpdateNewsArticleRequest $request, int $article): RedirectResponse
    {
        $newsArticle = $this->findNewsArticle->handle($article);

        abort_if(! $newsArticle, 404);

        $this->updateNewsArticle->handle($newsArticle, array_merge(
            $request->validated(),
            [
                'id' => $newsArticle->id,
                'thumbnail' => $request->file('thumbnail'),
                'current_thumbnail' => $newsArticle->thumbnail,
                'current_author_name' => $newsArticle->author_name,
            ],
        ));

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

    public function updateOrder(UpdateNewsArticleOrderRequest $request, int $article): RedirectResponse
    {
        $newsArticle = $this->findNewsArticle->handle($article);

        abort_if(! $newsArticle, 404);

        $this->updateNewsArticleOrder->handle($newsArticle, (int) $request->validated('sort_order'));

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Đã cập nhật thứ tự bài viết.');
    }

    public function uploadImage(UploadNewsArticleImageRequest $request): JsonResponse
    {
        $result = $this->uploadNewsArticleImage->handle($request->file('upload'));

        return response()->json([
            'uploaded' => true,
            'url' => $result['url'],
        ]);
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
