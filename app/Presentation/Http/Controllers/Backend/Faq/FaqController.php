<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\Models\FaqGroup;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Faq\StoreFaqGroupRequest;
use App\UseCases\Faq\CreateFaqGroup;
use App\UseCases\Faq\DeleteFaqGroup;
use App\UseCases\Faq\FindFaqGroup;
use App\UseCases\Faq\GetAdminFaqGroups;
use App\UseCases\Faq\UpdateFaqGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqController extends BackendController
{
    public function index(GetAdminFaqGroups $getAdminFaqGroups): View
    {
        return view('backend.faq.index', [
            'groups' => $getAdminFaqGroups->handle(),
        ]);
    }

    public function create(): View
    {
        return view('backend.faq.create');
    }

    public function store(StoreFaqGroupRequest $request, CreateFaqGroup $createFaqGroup): RedirectResponse
    {
        $createFaqGroup->handle($request->validated());

        return $this->redirectWithSuccess('admin.faq.index', 'Đã tạo nhóm FAQ thành công.');
    }

    public function edit(FaqGroup $faq, FindFaqGroup $findFaqGroup): View
    {
        return view('backend.faq.edit', [
            'group' => $findFaqGroup->handle($faq->id),
        ]);
    }

    public function update(FaqGroup $faq, StoreFaqGroupRequest $request, UpdateFaqGroup $updateFaqGroup): RedirectResponse
    {
        $updateFaqGroup->handle($faq->id, $request->validated());

        return $this->redirectWithSuccess('admin.faq.index', 'Đã cập nhật nhóm FAQ thành công.');
    }

    public function destroy(FaqGroup $faq, DeleteFaqGroup $deleteFaqGroup): RedirectResponse
    {
        $deleteFaqGroup->handle($faq->id);

        return $this->redirectWithSuccess('admin.faq.index', 'Đã xóa nhóm FAQ thành công.');
    }
}
