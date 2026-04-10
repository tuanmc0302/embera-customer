<?php

namespace App\Presentation\Http\Controllers\Backend\About;

use App\Presentation\Http\Controllers\Backend\BackendController;
use App\Presentation\Http\Requests\Backend\About\UpdateAboutPageSettingsRequest;
use App\UseCases\About\GetAboutPageSettings;
use App\UseCases\About\UpdateAboutPageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AboutPageController extends BackendController
{
    public function edit(GetAboutPageSettings $getAboutPageSettings): View
    {
        $settings = $getAboutPageSettings->handle();

        return view('backend.about.edit', [
            'settings' => [
                'vi' => [
                    'hero_title' => $settings['vi']['hero_title'] ?? '',
                    'hero_excerpt' => $settings['vi']['hero_excerpt'] ?? '',
                    'sections' => $settings['vi']['sections'] ?? [],
                ],
                'en' => [
                    'hero_title' => $settings['en']['hero_title'] ?? '',
                    'hero_excerpt' => $settings['en']['hero_excerpt'] ?? '',
                    'sections' => $settings['en']['sections'] ?? [],
                ],
            ],
        ]);
    }

    public function update(UpdateAboutPageSettingsRequest $request, UpdateAboutPageSettings $updateAboutPageSettings): RedirectResponse
    {
        $validated = $request->validated('settings');

        $updateAboutPageSettings->handle([
            'vi' => [
                'hero_title' => $validated['vi']['hero_title'] ?? '',
                'hero_excerpt' => $validated['vi']['hero_excerpt'] ?? '',
                'sections' => $this->normalizeSections($validated['vi']['sections'] ?? []),
            ],
            'en' => [
                'hero_title' => $validated['en']['hero_title'] ?? '',
                'hero_excerpt' => $validated['en']['hero_excerpt'] ?? '',
                'sections' => $this->normalizeSections($validated['en']['sections'] ?? []),
            ],
        ]);

        return $this->redirectWithSuccess('admin.about.edit', 'Đã cập nhật cấu hình trang giới thiệu thành công.');
    }

    private function normalizeSections(array $sections): array
    {
        return collect($sections)
            ->map(function (array $section): ?array {
                $name = trim((string) ($section['name'] ?? ''));
                $content = trim((string) ($section['content'] ?? ''));
                $values = collect($section['values'] ?? [])
                    ->map(function (array $value): ?array {
                        $title = trim((string) ($value['title'] ?? ''));
                        $description = trim((string) ($value['description'] ?? ''));

                        if ($title === '' && $description === '') {
                            return null;
                        }

                        return [
                            'title' => $title,
                            'description' => $description,
                        ];
                    })
                    ->filter()
                    ->values()
                    ->all();

                if ($name === '' && $content === '' && $values === []) {
                    return null;
                }

                return [
                    'name' => $name,
                    'content' => $content,
                    'values' => $values,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
