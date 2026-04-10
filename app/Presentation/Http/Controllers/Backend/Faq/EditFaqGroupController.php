<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\Models\FaqGroup;
use App\UseCases\Faq\FindFaqGroup;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class EditFaqGroupController extends Controller
{
    public function __invoke(FaqGroup $faq, FindFaqGroup $findFaqGroup): View
    {
        return view('backend.faq.edit', [
            'group' => $findFaqGroup->handle($faq->id),
        ]);
    }
}
