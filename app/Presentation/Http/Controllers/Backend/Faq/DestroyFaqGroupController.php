<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\Models\FaqGroup;
use App\Presentation\Http\Controllers\Backend\BackendController;
use App\UseCases\Faq\DeleteFaqGroup;
use Illuminate\Http\RedirectResponse;

class DestroyFaqGroupController extends BackendController
{
    public function __invoke(FaqGroup $faq, DeleteFaqGroup $deleteFaqGroup): RedirectResponse
    {
        $deleteFaqGroup->handle($faq->id);

        return $this->redirectWithSuccess('admin.faq.index', 'Đã xóa nhóm FAQ thành công.');
    }
}
