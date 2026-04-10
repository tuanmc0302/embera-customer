<?php

namespace App\Presentation\Http\Controllers\Backend\Faq;

use Illuminate\Routing\Controller;
use Illuminate\View\View;

class CreateFaqGroupController extends Controller
{
    public function __invoke(): View
    {
        return view('backend.faq.create');
    }
}
