<?php

namespace App\Presentation\Http\Controllers\Backend\Seo;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Seo\UpdateSeoSettingsRequest;
use App\UseCases\Seo\GetSeoSettings;
use App\UseCases\Seo\UpdateSeoSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeoController extends BackendController
{
    public function index(GetSeoSettings $getSeoSettings): View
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

    public function update(UpdateSeoSettingsRequest $request, UpdateSeoSettings $updateSeoSettings): RedirectResponse
    {
        $updateSeoSettings->handle($request->validated('settings'));

        return $this->redirectWithSuccess('admin.seo.index', 'Đã cập nhật cấu hình SEO thành công.');
    }
}
