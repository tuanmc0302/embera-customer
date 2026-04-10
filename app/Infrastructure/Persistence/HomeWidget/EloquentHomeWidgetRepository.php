<?php

namespace App\Infrastructure\Persistence\HomeWidget;

use App\Domain\HomeWidget\Contracts\HomeWidgetRepositoryInterface;
use App\Models\HomePageWidget;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;

class EloquentHomeWidgetRepository implements HomeWidgetRepositoryInterface
{
    public function getForAdmin(): array
    {
        return [
            'vi' => $this->getForLocale('vi'),
            'en' => $this->getForLocale('en'),
        ];
    }

    public function getForLocale(string $locale): array
    {
        if (! Schema::hasTable('home_page_widgets')) {
            $stored = collect();
        } else {
            $stored = HomePageWidget::query()
                ->where('locale', $locale)
                ->get()
                ->keyBy('component_key');
        }

        $widgets = collect(config('home_page_widgets.widgets', []))
            ->map(function (array $config, string $componentKey) use ($stored, $locale) {
                /** @var HomePageWidget|null $widget */
                $widget = $stored->get($componentKey);

                return [
                    'component_key' => $componentKey,
                    'label' => $config['label'],
                    'supports_title' => (bool) ($config['supports_title'] ?? false),
                    'default_title' => isset($config['title_key']) ? Lang::get($config['title_key'], [], $locale) : null,
                    'title_override' => $widget?->title_override,
                    'is_enabled' => $widget?->is_enabled ?? true,
                    'sort_order' => $widget?->sort_order ?? (int) ($config['default_sort_order'] ?? 0),
                ];
            })
            ->sortBy('sort_order')
            ->values()
            ->all();

        return $widgets;
    }

    public function updateMany(array $settings): void
    {
        foreach (['vi', 'en'] as $locale) {
            $rows = $settings[$locale] ?? [];

            foreach ($rows as $row) {
                $componentKey = $row['component_key'] ?? null;
                $config = config("home_page_widgets.widgets.$componentKey");

                if (! $componentKey || ! is_array($config)) {
                    continue;
                }

                HomePageWidget::query()->updateOrCreate(
                    [
                        'locale' => $locale,
                        'component_key' => $componentKey,
                    ],
                    [
                        'title_override' => ($config['supports_title'] ?? false) ? ($row['title_override'] ?: null) : null,
                        'is_enabled' => (bool) ($row['is_enabled'] ?? false),
                        'sort_order' => (int) ($row['sort_order'] ?? ($config['default_sort_order'] ?? 0)),
                    ]
                );
            }
        }
    }
}
