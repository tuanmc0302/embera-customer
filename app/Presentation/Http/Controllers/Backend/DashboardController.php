<?php

namespace App\Presentation\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('backend.dashboard.index', [
            'stats' => [
                ['label' => 'Application Layer', 'value' => 'Use case first'],
                ['label' => 'Auth Guard', 'value' => 'Laravel session'],
                ['label' => 'UI Stack', 'value' => 'Blade + Tailwind CDN'],
            ],
        ]);
    }
}
