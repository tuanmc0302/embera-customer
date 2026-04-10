<?php

namespace App\Presentation\Http\Controllers\Backend\Seo;

use App\UseCases\Seo\GetSeoSettings;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class SeoSettingsController extends Controller
{
    public function __invoke(GetSeoSettings $getSeoSettings): View
    {
        return view('backend.seo.index', [
            'pages' => $getSeoSettings->handle(config('frontend_seo_pages', [])),
            'robotsOptions' => [
                'index,follow' => 'Index, Follow',
                'noindex,follow' => 'Noindex, Follow',
                'noindex,nofollow' => 'Noindex, Nofollow',
            ],
        ]);
    }
}
