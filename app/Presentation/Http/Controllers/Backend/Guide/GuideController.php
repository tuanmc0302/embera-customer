<?php

namespace App\Presentation\Http\Controllers\Backend\Guide;

use App\Models\GuideItem;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Guide\StoreGuideItemRequest;
use App\UseCases\Guide\CreateGuideItem;
use App\UseCases\Guide\DeleteGuideItem;
use App\UseCases\Guide\FindGuideItem;
use App\UseCases\Guide\GetPaginatedGuideItems;
use App\UseCases\Guide\UpdateGuideItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends BackendController
{
    public function index(Request $request, GetPaginatedGuideItems $getPaginatedGuideItems): View
    {
        return view('backend.guides.index', $getPaginatedGuideItems->handle([
            'locale' => $request->string('locale')->toString(),
        ]));
    }

    public function create(): View
    {
        return view('backend.guides.create');
    }

    public function store(StoreGuideItemRequest $request, CreateGuideItem $createGuideItem): RedirectResponse
    {
        $createGuideItem->handle($request->validated());

        return $this->redirectWithSuccess('admin.guides.index', 'Đã tạo mục hướng dẫn thành công.');
    }

    public function edit(GuideItem $guide, FindGuideItem $findGuideItem): View
    {
        return view('backend.guides.edit', [
            'item' => $findGuideItem->handle($guide->id),
        ]);
    }

    public function update(GuideItem $guide, StoreGuideItemRequest $request, UpdateGuideItem $updateGuideItem): RedirectResponse
    {
        $updateGuideItem->handle($guide->id, $request->validated());

        return $this->redirectWithSuccess('admin.guides.index', 'Đã cập nhật mục hướng dẫn thành công.');
    }

    public function destroy(GuideItem $guide, DeleteGuideItem $deleteGuideItem): RedirectResponse
    {
        $deleteGuideItem->handle($guide->id);

        return $this->redirectWithSuccess('admin.guides.index', 'Đã xóa mục hướng dẫn thành công.');
    }
}
