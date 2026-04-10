<?php

namespace App\Presentation\Http\Controllers\Backend\News;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\News\StoreNewsCategoryRequest;
use App\Presentation\Http\Requests\Backend\News\UpdateNewsCategoryRequest;
use App\UseCases\News\CreateNewsCategory;
use App\UseCases\News\DeleteNewsCategory;
use App\UseCases\News\FindNewsCategory;
use App\UseCases\News\GetPaginatedNewsCategoriesForAdmin;
use App\UseCases\News\UpdateNewsCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NewsCategoryController extends BackendController
{
    public function __construct(
        private readonly GetPaginatedNewsCategoriesForAdmin $getPaginatedNewsCategoriesForAdmin,
        private readonly FindNewsCategory $findNewsCategory,
        private readonly CreateNewsCategory $createNewsCategory,
        private readonly UpdateNewsCategory $updateNewsCategory,
        private readonly DeleteNewsCategory $deleteNewsCategory,
    ) {
    }

    public function index(): View
    {
        $filters = request()->only(['keyword', 'locale', 'status']);

        return view('backend.news-categories.index', [
            'categories' => $this->getPaginatedNewsCategoriesForAdmin->handle($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('backend.news-categories.create', ['category' => null]);
    }

    public function store(StoreNewsCategoryRequest $request): RedirectResponse
    {
        $category = $this->createNewsCategory->handle($request->validated());

        return redirect()
            ->route('admin.news-categories.edit', $category->id)
            ->with('status', 'Đã tạo danh mục bài viết.');
    }

    public function edit(int $category): View
    {
        $newsCategory = $this->findNewsCategory->handle($category);

        abort_if(! $newsCategory, 404);

        return view('backend.news-categories.edit', ['category' => $newsCategory]);
    }

    public function update(UpdateNewsCategoryRequest $request, int $category): RedirectResponse
    {
        $newsCategory = $this->findNewsCategory->handle($category);

        abort_if(! $newsCategory, 404);

        $this->updateNewsCategory->handle($newsCategory, array_merge(
            $request->validated(),
            ['id' => $newsCategory->id],
        ));

        return redirect()
            ->route('admin.news-categories.edit', $newsCategory->id)
            ->with('status', 'Đã cập nhật danh mục bài viết.');
    }

    public function destroy(int $category): RedirectResponse
    {
        $newsCategory = $this->findNewsCategory->handle($category);

        abort_if(! $newsCategory, 404);

        $this->deleteNewsCategory->handle($newsCategory);

        return redirect()
            ->route('admin.news-categories.index')
            ->with('status', 'Đã xóa danh mục bài viết.');
    }
}
