<?php

namespace App\Presentation\Http\Controllers\Backend\Setting;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Setting\UpdateSiteSettingsRequest;
use App\UseCases\Setting\GetSiteSettings;
use App\UseCases\Setting\UpdateSiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends BackendController
{
    public function index(GetSiteSettings $getSiteSettings): View
    {
        return view('backend.settings.index', [
            'sections' => $getSiteSettings->handle(),
        ]);
    }

    public function update(UpdateSiteSettingsRequest $request, UpdateSiteSettings $updateSiteSettings): RedirectResponse
    {
        $updateSiteSettings->handle($request->validated('settings', []));

        return $this->redirectWithSuccess('admin.settings.index', 'Đã cập nhật cấu hình chung.');
    }
}
