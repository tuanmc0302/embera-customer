<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('frontend.home', [
            'frontendFlow' => [
                'Client -> web route',
                'Presentation Controller',
                'Blade/ViewModel',
                'HTML response',
            ],
            'backendFlow' => [
                'Client -> api route',
                'API Controller',
                'Application Use Case',
                'Domain Contract',
                'Infrastructure Repository',
                'JSON response',
            ],
        ]);
    }
}
