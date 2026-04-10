<?php

namespace App\Presentation\Http\Controllers\Backend\Seo;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\Seo\UpdateSeoSettingsRequest;
use App\UseCases\Seo\UpdateSeoSettings;
use Illuminate\Http\RedirectResponse;

class UpdateSeoSettingsController extends BackendController
{
    public function __invoke(UpdateSeoSettingsRequest $request, UpdateSeoSettings $updateSeoSettings): RedirectResponse
    {
        $updateSeoSettings->handle($request->validated('settings'));

        return $this->redirectWithSuccess('admin.seo.index', 'Đã cập nhật cấu hình SEO thành công.');
    }
}
