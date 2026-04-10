<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use App\UseCases\Faq\GetAdminFaqGroups;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class FaqManagementController extends Controller
{
    public function __invoke(GetAdminFaqGroups $getAdminFaqGroups): View
    {
        return view('backend.faq.index', [
            'groups' => $getAdminFaqGroups->handle(),
        ]);
    }
}
