<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\UseCases\HomeWidget\GetHomeWidgetsForLocale;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly GetHomeWidgetsForLocale $getHomeWidgetsForLocale,
    ) {
    }

    public function __invoke(): View
    {
        $this->applyLocale();

        return view('frontend.home', [
            'widgets' => $this->homeWidgets(),
            'rentalSteps' => $this->rentalSteps(),
            'stationDesigns' => $this->stationDesigns(),
        ]);
    }

    private function homeWidgets(): array
    {
        return $this->getHomeWidgetsForLocale->handle(app()->getLocale());
    }

    private function rentalSteps(): array
    {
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
