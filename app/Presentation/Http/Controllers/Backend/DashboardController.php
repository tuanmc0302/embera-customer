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
                ['label' => 'Tầng ứng dụng', 'value' => 'Ưu tiên use case'],
                ['label' => 'Xác thực', 'value' => 'Phiên đăng nhập Laravel'],
                ['label' => 'Giao diện', 'value' => 'Blade + Tailwind CDN'],
            ],
        ]);
    }
}
