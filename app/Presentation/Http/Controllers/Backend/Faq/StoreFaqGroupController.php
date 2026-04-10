<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Faq\StoreFaqGroupRequest;
use App\UseCases\Faq\CreateFaqGroup;
use Illuminate\Http\RedirectResponse;

class StoreFaqGroupController extends BackendController
{
    public function __invoke(StoreFaqGroupRequest $request, CreateFaqGroup $createFaqGroup): RedirectResponse
    {
        $createFaqGroup->handle($request->validated());

        return $this->redirectWithSuccess('admin.faq.index', 'Đã tạo nhóm FAQ thành công.');
    }
}
