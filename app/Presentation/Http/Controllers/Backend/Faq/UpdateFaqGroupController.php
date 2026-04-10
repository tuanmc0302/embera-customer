<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\Models\FaqGroup;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Faq\StoreFaqGroupRequest;
use App\UseCases\Faq\UpdateFaqGroup;
use Illuminate\Http\RedirectResponse;

class UpdateFaqGroupController extends BackendController
{
    public function __invoke(FaqGroup $faq, StoreFaqGroupRequest $request, UpdateFaqGroup $updateFaqGroup): RedirectResponse
    {
        $updateFaqGroup->handle($faq->id, $request->validated());

        return $this->redirectWithSuccess('admin.faq.index', 'Đã cập nhật nhóm FAQ thành công.');
    }
}
