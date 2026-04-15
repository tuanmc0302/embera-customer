<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\UseCases\About\GetAboutPageContent;
use App\UseCases\Faq\GetFrontendFaqGroups;
use App\UseCases\Seo\GetSeoPageTitle;
use Illuminate\View\View;

class FrontendPageController extends Controller
{
    public function __construct(
        private readonly GetAboutPageContent $getAboutPageContent,
        private readonly GetSeoPageTitle $getSeoPageTitle,
        private readonly GetFrontendFaqGroups $getFrontendFaqGroups,
    ) {
    }

    public function about(): View
    {
        $this->applyLocale();
        $content = $this->getAboutPageContent->handle(app()->getLocale());

        return view('frontend.pages.about', [
            'hero' => [
                'title' => $this->pageTitle('about', $content['hero_title']),
                'image' => asset('frontend/embera/assets/images/Rectangle11.png'),
                'excerpt' => $content['hero_excerpt'],
            ],
            'aboutSections' => $content['sections'],
        ]);
    }

    public function faqs(): View
    {
        $this->applyLocale();

        return view('frontend.pages.faqs', [
            'hero' => [
                'title' => $this->pageTitle('faqs', __('frontend.pages.faqs.hero.title')),
                'image' => asset('frontend/embera/assets/images/Banner-Web-background.png'),
            ],
            'faqGroups' => $this->getFrontendFaqGroups->handle(app()->getLocale()),
        ]);
    }

    public function network(): View
    {
        $this->applyLocale();

        return view('frontend.pages.network', [
            'hero' => [
                'title' => $this->pageTitle('network', __('frontend.pages.network.hero.title')),
                'image' => asset('frontend/embera/assets/images/Banner-Web.png'),
            ],
        ]);
    }

    public function news(): View
    {
        $this->applyLocale();

        $images = [
            asset('frontend/embera/assets/images/slider1.jpeg'),
            asset('frontend/embera/assets/images/slider2.jpeg'),
            asset('frontend/embera/assets/images/slider3.jpeg'),
            asset('frontend/embera/assets/images/slider4.jpeg'),
            asset('frontend/embera/assets/images/slider5.jpeg'),
            asset('frontend/embera/assets/images/dark.jpg'),
        ];

        $articles = collect(trans('frontend.pages.news.articles'))
            ->values()
            ->map(function (string $title, int $index) use ($images) {
                return [
                    'title' => $title,
                    'image' => $images[$index] ?? null,
                    'href' => '#',
                ];
            })
            ->all();

        return view('frontend.pages.news', [
            'hero' => [
                'title' => $this->pageTitle('news', __('frontend.pages.news.hero.title')),
                'image' => asset('frontend/embera/assets/images/photo.jpg'),
            ],
            'articles' => $articles,
        ]);
    }

    public function partner(): View
    {
        $this->applyLocale();

        return view('frontend.pages.partner', [
            'hero' => [
                'title' => $this->pageTitle('partner', __('frontend.pages.partner.hero.title')),
                'image' => asset('frontend/embera/assets/images/Banner-Web-background.png'),
            ],
            'benefitsTitle' => __('frontend.pages.partner.benefits_title'),
            'benefits' => trans('frontend.pages.partner.benefits'),
            'openLetterImage' => asset('frontend/embera/assets/documents/cooperation/thungo.png'),
            'proposalText' => app()->getLocale() === 'en' ? 'Proposal for cooperation' : 'Đề xuất hợp tác',
            'formTitle' => app()->getLocale() === 'en' ? 'Contact Embera for cooperation' : 'Liên hệ hợp tác với Embera',
            'proposalText' => app()->getLocale() === 'en' ? 'Propose cooperation' : 'Đề xuất hợp tác',
            'proposalUrl' => asset('documents/cooperation/de-xuat-hop-tac.pdf'),
        ]);
    }

    public function product(): View
    {
        $this->applyLocale();

        return view('frontend.pages.product', [
            'hero' => [
                'background' => asset('frontend/embera/assets/images/banner-bg.png'),
                'pinImage' => asset('frontend/embera/assets/images/Pin3DFinal.png'),
                'catImage' => asset('frontend/embera/assets/images/Clippathgroup.png'),
                'title' => $this->pageTitle('product', __('frontend.pages.product.hero.title')),
                'highlight' => __('frontend.pages.product.hero.highlight'),
                'subtitle' => __('frontend.pages.product.hero.subtitle'),
                'features' => trans('frontend.pages.product.hero.features'),
            ],
            'stationDesigns' => $this->stationDesigns(),
        ]);
    }

    public function service(): View
    {
        $this->applyLocale();

        return view('frontend.pages.service', [
            'hero' => [
                'title' => $this->pageTitle('service', __('frontend.pages.service.hero.title')),
                'background' => asset('frontend/embera/assets/images/banner-bg.png'),
                'pinImage' => asset('frontend/embera/assets/images/pin.png'),
            ],
            'cards' => [
                asset('frontend/embera/assets/images/meo-1.png'),
                asset('frontend/embera/assets/images/meo-2.png'),
            ],
        ]);
    }

    public function support(): View
    {
        $this->applyLocale();

        return view('frontend.pages.support', [
            'hero' => [
                'title' => $this->pageTitle('support', __('frontend.pages.support.hero.title')),
                'image' => asset('frontend/embera/assets/images/light.jpg'),
            ],
            'supports' => [
                [
                    'title' => __('frontend.pages.support.items.0.title'),
                    'href' => 'https://zalo.me/1248035524093079044',
                    'image' => asset('frontend/embera/assets/images/social/icons8-zalo-480.png'),
                ],
                [
                    'title' => __('frontend.pages.support.items.1.title'),
                    'href' => 'https://wa.me/84982262004',
                    'image' => asset('frontend/embera/assets/images/social/icons8-whatsapp-100.png'),
                ],
            ],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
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
        app()->setLocale(str_starts_with($routeName, 'frontend.vi.') ? 'vi' : 'en');
    }

    private function pageTitle(string $pageKey, string $fallback): string
    {
        return $this->getSeoPageTitle->handle($pageKey, app()->getLocale(), $fallback);
    }
}
