<?php

namespace App\Presentation\Http\Controllers\Backend\Management;

use Illuminate\Routing\Controller;
use Illuminate\View\View;

class CreateShopController extends Controller
{
    public function __invoke(): View
    {
        return view('backend.management.shops-create');
    }
}
