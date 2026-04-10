<?php

namespace App\Presentation\Http\Controllers\Backend\HomeWidget;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\HomeWidget\UpdateHomeWidgetsRequest;
use App\UseCases\HomeWidget\GetHomeWidgetsForAdmin;
use App\UseCases\HomeWidget\UpdateHomeWidgets;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeWidgetController extends BackendController
{
    public function edit(GetHomeWidgetsForAdmin $getHomeWidgetsForAdmin): View
    {
        return view('backend.home-widgets.edit', [
            'settings' => $getHomeWidgetsForAdmin->handle(),
        ]);
    }

    public function update(UpdateHomeWidgetsRequest $request, UpdateHomeWidgets $updateHomeWidgets): RedirectResponse
    {
        $settings = $request->validated('settings');

        $updateHomeWidgets->handle([
            'vi' => $this->normalizeWidgets($settings['vi']['widgets'] ?? []),
            'en' => $this->normalizeWidgets($settings['en']['widgets'] ?? []),
        ]);

        return $this->redirectWithSuccess('admin.home-widgets.edit', 'Đã cập nhật widget trang chủ thành công.');
    }

    private function normalizeWidgets(array $widgets): array
    {
        return collect($widgets)
            ->map(function (array $widget) {
                return [
                    'component_key' => (string) ($widget['component_key'] ?? ''),
                    'title_override' => trim((string) ($widget['title_override'] ?? '')),
                    'is_enabled' => (bool) ($widget['is_enabled'] ?? false),
                    'sort_order' => (int) ($widget['sort_order'] ?? 0),
                ];
            })
            ->filter(fn (array $widget) => $widget['component_key'] !== '')
            ->sortBy('sort_order')
            ->values()
            ->all();
    }
}
