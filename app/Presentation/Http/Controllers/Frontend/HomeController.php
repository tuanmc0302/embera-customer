<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\UseCases\Guide\GetActiveGuideItems;
use App\UseCases\HomeWidget\GetHomeWidgetsForLocale;
use App\UseCases\Map\GetActiveShopsGroupedByArea;
use App\UseCases\Product\GetActiveProductItems;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly GetHomeWidgetsForLocale $getHomeWidgetsForLocale,
        private readonly GetActiveGuideItems $getActiveGuideItems,
        private readonly GetActiveProductItems $getActiveProductItems,
        private readonly GetActiveShopsGroupedByArea $getActiveShopsGroupedByArea,
    ) {
    }

    public function __invoke(): View
    {
        $this->applyLocale();

        return view('frontend.home', [
            'widgets' => $this->homeWidgets(),
            'rentalSteps' => $this->rentalSteps(),
            'stationDesigns' => $this->stationDesigns(),
            'stationListAreas' => $this->getActiveShopsGroupedByArea->handle(),
        ]);
    }

    private function homeWidgets(): array
    {
        return $this->getHomeWidgetsForLocale->handle(app()->getLocale());
    }

    private function rentalSteps(): array
    {
        if (Schema::hasTable('guide_items')) {
            $guideItems = $this->getActiveGuideItems->handle(app()->getLocale());

            if ($guideItems->isNotEmpty()) {
                return $guideItems->map(fn ($item) => [
                    'image' => $item->image_path,
                    'title' => $item->title,
                    'description' => $item->description,
                ])->all();
            }
        }

        $images = [
            asset('frontend/embera/assets/images/Mockup-Web/Mock2.jpg'),
            asset('frontend/embera/assets/images/Mockup-Web/Mock3.jpg'),
            asset('frontend/embera/assets/images/Mockup-Web/Mock1.jpg'),
        ];

        return collect(trans('frontend.home.rental_steps'))
            ->values()
            ->map(function (array $item, int $index) use ($images) {
                return [
                    'image' => $images[$index] ?? null,
                    'title' => $item['title'],
                    'description' => $item['description'],
                ];
            })
            ->all();
    }

    private function stationDesigns(): array
    {
        $labels = trans('frontend.home.station_specs');

        if (Schema::hasTable('product_items')) {
            $productItems = $this->getActiveProductItems->handle(app()->getLocale());

            if ($productItems->isNotEmpty()) {
                return $productItems->map(fn ($item) => [
                    'image' => $item->image_path,
                    'title' => $item->title,
                    'subtitle' => $item->subtitle,
                    'specs' => [
                        $labels['size'] => $item->size_spec,
                        $labels['slots'] => $item->slots_spec,
                        $labels['power'] => $item->power_spec,
                    ],
                ])->all();
            }
        }

        $images = [
            asset('frontend/embera/assets/images/8-PIN.png'),
            asset('frontend/embera/assets/images/16-PIN.png'),
            asset('frontend/embera/assets/images/32-PIN.png'),
        ];

        $labels = trans('frontend.home.station_specs');

        return collect(trans('frontend.home.station_designs'))
            ->values()
            ->map(function (array $item, int $index) use ($images, $labels) {
                return [
                    'image' => $images[$index] ?? null,
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'],
                    'specs' => [
                        $labels['size'] => $item['specs']['size'],
                        $labels['slots'] => $item['specs']['slots'],
                        $labels['power'] => $item['specs']['power'],
                    ],
                ];
            })
            ->all();
    }

    private function applyLocale(): void
    {
        $routeName = request()->route()?->getName() ?? '';
        app()->setLocale(str_starts_with($routeName, 'frontend.en.') ? 'en' : 'vi');
    }
}
