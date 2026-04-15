<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\UseCases\Map\GetActiveShopsGroupedByArea;
use App\UseCases\Seo\GetSeoPageTitle;
use Illuminate\View\View;

class StationListController extends Controller
{
    public function __construct(
        private readonly GetActiveShopsGroupedByArea $getActiveShopsGroupedByArea,
        private readonly GetSeoPageTitle $getSeoPageTitle,
    ) {
    }

    public function __invoke(): View
    {
        $this->applyLocale();

        return view('frontend.pages.station-list', [
            'hero' => [
                'title' => $this->getSeoPageTitle->handle('station-list', app()->getLocale(), __('frontend.pages.station_list.hero.title')),
                'image' => asset('frontend/embera/assets/images/Banner-Web.png'),
            ],
            'areas' => $this->getActiveShopsGroupedByArea->handle(),
        ]);
    }

    private function applyLocale(): void
    {
        $routeName = request()->route()?->getName() ?? '';
        app()->setLocale(str_starts_with($routeName, 'frontend.en.') ? 'en' : 'vi');
    }
}
