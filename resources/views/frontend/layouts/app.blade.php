@php
    $currentRouteName = request()->route()?->getName() ?? 'frontend.home';
    $currentRouteParameters = request()->route()?->parameters() ?? [];
    $isEnglish = str_starts_with($currentRouteName, 'frontend.en.');
    $currentPage = $isEnglish
        ? str_replace('frontend.en.', '', $currentRouteName)
        : str_replace('frontend.', '', $currentRouteName);
    $localizedRouteName = fn (string $page) => ($isEnglish ? 'frontend.en.' : 'frontend.').$page;
    $englishRouteName = 'frontend.en.'.$currentPage;
    $vietnameseRouteName = 'frontend.'.$currentPage;
    $englishUrl = \Illuminate\Support\Facades\Route::has($englishRouteName)
        ? route($englishRouteName, $currentRouteParameters)
        : route('frontend.en.home');
    $vietnameseUrl = \Illuminate\Support\Facades\Route::has($vietnameseRouteName)
        ? route($vietnameseRouteName, $currentRouteParameters)
        : route('frontend.home');
    $seo = \Illuminate\Support\Facades\Schema::hasTable('seo_settings')
        ? \App\Models\SeoSetting::query()
            ->where('page_key', $currentPage)
            ->where('locale', app()->getLocale())
            ->first()
        : null;
    $viewTitle = trim(\Illuminate\Support\Facades\View::yieldContent('title'));
    $viewMetaTitle = trim(\Illuminate\Support\Facades\View::yieldContent('meta_title'));
    $viewMetaDescription = trim(\Illuminate\Support\Facades\View::yieldContent('meta_description'));
    $viewMetaKeywords = trim(\Illuminate\Support\Facades\View::yieldContent('meta_keywords'));
    $viewOgTitle = trim(\Illuminate\Support\Facades\View::yieldContent('og_title'));
    $viewOgDescription = trim(\Illuminate\Support\Facades\View::yieldContent('og_description'));
    $viewOgImage = trim(\Illuminate\Support\Facades\View::yieldContent('og_image'));
    $viewCanonical = trim(\Illuminate\Support\Facades\View::yieldContent('canonical_url'));
    $viewRobots = trim(\Illuminate\Support\Facades\View::yieldContent('robots'));
    $fallbackSeoDescription = trim((string) __('frontend.footer.brand_description'));
    if ($fallbackSeoDescription === '' || $fallbackSeoDescription === 'frontend.footer.brand_description') {
        $fallbackSeoDescription = $isEnglish
            ? 'Embera provides power bank rental solutions and a convenient charging station network for users and businesses.'
            : 'Embera cung cấp giải pháp pin sạc dự phòng và mạng lưới trạm sạc tiện lợi cho người dùng và doanh nghiệp.';
    }
    $seoTitle = $viewMetaTitle ?: ($seo?->meta_title ?: ($viewTitle ?: __('frontend.meta.default')));
    $seoDescription = $viewMetaDescription ?: ($seo?->meta_description ?: $fallbackSeoDescription);
    $seoKeywords = $viewMetaKeywords ?: $seo?->meta_keywords;
    $seoOgTitle = $viewOgTitle ?: ($seo?->og_title ?: $seoTitle);
    $seoOgDescription = $viewOgDescription ?: ($seo?->og_description ?: $seoDescription);
    $seoOgImage = $viewOgImage;
    $seoCanonical = $viewCanonical ?: ($seo?->canonical_url ?: url()->current());
    $seoRobots = $viewRobots ?: ($seo?->robots ?: 'index,follow');
    $siteLogo = setting('site_logo');
    $siteFooterLogo = setting('site_logo_footer');
    $siteFavicon = setting('site_favicon');
    $facebookUrl = setting('facebook_url');
    $messengerUrl = setting('messenger_url');
    $zaloUrl = setting('zalo_url');
    $companyAddress = setting('company_address');
    $companyHotline = setting('company_hotline');
    $companyHotlineLink = preg_replace('/[^0-9+]/', '', (string) $companyHotline) ?: null;
    $companyEmail = setting('company_email');
@endphp
<!DOCTYPE html>
<html lang="{{ $isEnglish ? 'en' : 'vi' }}">
<head>
    <meta charset="utf-8">
    <script src="https://quge5.com/88/tag.min.js" data-zone="228561" async data-cfasync="false"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @if ($seoKeywords)
        <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seoOgTitle }}">
    @if ($seoOgDescription)
        <meta property="og:description" content="{{ $seoOgDescription }}">
    @endif
    @if ($seoOgImage)
        <meta property="og:image" content="{{ $seoOgImage }}">
    @endif
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta name="twitter:card" content="{{ $seoOgImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $seoOgTitle }}">
    <meta name="twitter:description" content="{{ $seoOgDescription }}">
    @if ($seoOgImage)
        <meta name="twitter:image" content="{{ $seoOgImage }}">
    @endif
    @if ($siteFavicon)
        <link rel="icon" href="{{ $siteFavicon }}">
    @endif
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if ($currentPage === 'home')
        <link rel="dns-prefetch" href="//player.vimeo.com">
        <link rel="preconnect" href="https://player.vimeo.com" crossorigin>
    @endif
    <link rel="preload" href="{{ asset('frontend/embera/assets/dist/css/uikit.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('frontend/embera/assets/style.css') }}" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/embera/assets/dist/css/uikit.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/embera/assets/style.css') }}">
    <style>
        @for ($weight = 100; $weight <= 900; $weight += 100)
            .raleway-{{ $weight }} {
                font-family: "Raleway", sans-serif;
                font-optical-sizing: auto;
                font-weight: {{ $weight }};
                font-style: normal;
            }
        @endfor

        .page-shell .uk-navbar-nav > li > a,
        .page-shell .footer__top__nav > li > a { text-transform: none; }
        .page-shell .footer__heading { margin: 0 0 24px; color: #fff; font-size: 18px; font-weight: 700; line-height: 1.35; }
        .page-shell .footer__brand-description { margin: 16px 0 0; max-width: 420px; color: rgba(255,255,255,.82); font-size: 15px; line-height: 1.75; }
        .page-shell .footer__contact-list,
        .page-shell .footer__top__nav,
        .page-shell .footer__social-list { margin: 0; padding: 0; list-style: none; }
        .page-shell .footer__contact-list li,
        .page-shell .footer__top__nav li { margin-bottom: 10px; }
        .page-shell .footer__top__nav li:last-child { margin-bottom: 0; }
        .page-shell .footer__contact-list a,
        .page-shell .footer__contact-list span,
        .page-shell .footer__top__nav a { color: rgba(255,255,255,.88); text-decoration: none; font-size: 16px; line-height: 1.45; }
        .page-shell .footer__top__nav a { color: rgba(255,255,255,.88) !important; padding: 0 !important; }
        .page-shell .footer__contact-list a:hover,
        .page-shell .footer__top__nav a:hover { color: #fff; }
        .page-shell .footer__facebook-frame { margin-top: 18px; border-radius: 16px; overflow: hidden; background: rgba(255,255,255,.08); }
        .page-shell .footer__legal { margin-top: 18px; color: rgba(255,255,255,.7); font-size: 14px; line-height: 1.7; }
        .page-shell .footer__download__item { width: 100%; }
        .page-shell .footer__download__item .uk-grid { margin-left: 0; }
        .page-shell .footer__download__item .uk-grid > * { padding-left: 0; }
        .page-shell .footer__download__item .uk-width-auto { margin-right: 14px; }
        .page-shell .footer__download__item img { display: block; }
        .page-shell .floating-actions { position: fixed; right: 18px; bottom: 42px; z-index: 1400; display: flex; flex-direction: column; gap: 14px; }
        .page-shell .floating-actions__link,
        .page-shell .floating-actions__button { display: inline-flex; align-items: center; justify-content: center; width: 60px; height: 60px; border: 0; border-radius: 22px; background: #fff; box-shadow: 0 18px 36px rgba(18,30,57,.18); transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease; color: #172c55; cursor: pointer; }
        .page-shell .floating-actions__link:hover,
        .page-shell .floating-actions__button:hover { transform: translateY(-2px); box-shadow: 0 22px 40px rgba(18,30,57,.22); }
        .page-shell .floating-actions__button { background: #f0d53a; color: #172c55; }
        @media (max-width: 640px) {
            .page-shell .floating-actions { right: 12px; bottom: 28px; gap: 10px; }
            .page-shell .floating-actions__link,
            .page-shell .floating-actions__button { width: 52px; height: 52px; border-radius: 18px; }
        }
        .page-shell .footer__quick-links { max-width: 220px; }
        .page-shell .footer__quick-links .footer__top__nav li { margin-bottom: 8px; }
        .page-shell .footer__quick-links .footer__top__nav a { line-height: 1.45; }
        .page-shell .header__nav > li.uk-active > a,
        .page-shell .header__nav > li > a:hover,
        .page-shell .header__nav > li > a:focus { color: #f0d53a !important; }
        .page-shell .header__nav > li.no-click > a { display: inline-flex; align-items: center; gap: 6px; }
        .page-shell .header__nav > li.no-click > a::after { content: ""; width: 7px; height: 7px; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor; transform: rotate(45deg); margin-top: -2px; }
        .page-shell .header__lang a,
        .page-shell .header__lang span { text-transform: uppercase; }
        .page-shell .header__lang { gap: 10px; font-size: 16px; font-weight: 600; letter-spacing: .08em; }
        .page-shell .header__lang a,
        .page-shell .header__lang .languages__item { line-height: 1; }
        .page-shell .header__lang a { color: rgba(132,166,255,.85); transition: color .2s ease; }
        .page-shell .header__lang a:hover,
        .page-shell .header__lang a:focus { color: #fff; text-decoration: none; }
        .page-shell .header__lang .languages__item--current { color: #fff; font-weight: 700; }
        .page-shell .header .uk-container { max-width: 1200px; }
        @media (min-width: 1200px) {
            .page-shell .uk-container,
            .page-shell .header .uk-container { max-width: 1320px; }
        }
        .page-shell .header__brand img { width: 220px; max-width: 100%; }
        .page-shell .header .uk-navbar-left { margin-right: 40px; }
        .page-shell .header .uk-navbar-center { padding-left: 56px; }
        .page-shell .header__mobile-actions { display: flex; align-items: center; gap: 16px; }
        .page-shell .header__toggle { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; padding: 0; border: 1px solid rgba(255,255,255,.2); border-radius: 999px; background: rgba(255,255,255,.06); color: #fff; }
        .page-shell .header__toggle:hover,
        .page-shell .header__toggle:focus { color: #f0d53a; border-color: rgba(240,213,58,.5); background: rgba(255,255,255,.1); }
        .page-shell .header__toggle-icon,
        .page-shell .header__toggle-icon::before,
        .page-shell .header__toggle-icon::after { display: block; width: 18px; height: 2px; border-radius: 999px; background: currentColor; content: ""; }
        .page-shell .header__toggle-icon { position: relative; }
        .page-shell .header__toggle-icon::before { position: absolute; top: -6px; left: 0; }
        .page-shell .header__toggle-icon::after { position: absolute; top: 6px; left: 0; }
        .page-shell .mobile-menu { position: absolute; top: 100%; left: 0; right: 0; z-index: 1200; padding: 0 16px 16px; display: none; }
        .page-shell .mobile-menu.is-open { display: block; }
        .page-shell .mobile-menu__panel { padding: 18px 16px 16px; border: 1px solid rgba(255,255,255,.08); border-radius: 20px; background: radial-gradient(circle at top left, rgba(28,91,255,.22), transparent 34%), radial-gradient(circle at bottom right, rgba(240,213,58,.12), transparent 28%), linear-gradient(180deg, rgba(6,16,56,.98) 0%, rgba(4,11,38,.99) 100%); box-shadow: 0 24px 60px rgba(0,0,0,.35); }
        .page-shell .mobile-menu__list,
        .page-shell .mobile-menu__sublist { margin: 0; padding: 0; list-style: none; }
        .page-shell .mobile-menu__list > li + li { margin-top: 12px; }
        .page-shell .mobile-menu__list a,
        .page-shell .mobile-menu__list button,
        .page-shell .mobile-menu__sublist a { color: #fff; text-decoration: none; }
        .page-shell .mobile-menu__list button { padding: 12px 14px; border: 0; background: transparent; font: inherit; cursor: pointer; }
        .page-shell .mobile-menu__item-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; border: 1px solid rgba(255,255,255,.08); border-radius: 16px; background: rgba(255,255,255,.04); backdrop-filter: blur(14px); font-size: 17px; font-weight: 700; line-height: 1.4; transition: background-color .2s ease, border-color .2s ease, color .2s ease; }
        .page-shell .mobile-menu__item-head:hover,
        .page-shell .mobile-menu__item-head:focus { color: #f0d53a; background: rgba(255,255,255,.08); border-color: rgba(240,213,58,.35); }
        .page-shell .mobile-menu__collapse { display: none; }
        .page-shell .mobile-menu__collapse.is-open { display: block; }
        .page-shell .mobile-menu__sublist { margin-top: 8px; padding: 6px 4px 0 14px; }
        .page-shell .mobile-menu__sublist li + li { margin-top: 8px; }
        .page-shell .mobile-menu__sublist a { display: block; padding: 8px 0; color: rgba(255,255,255,.82); font-size: 15px; line-height: 1.45; }
        .page-shell .mobile-menu__sublist a:hover,
        .page-shell .mobile-menu__sublist a:focus { color: #f0d53a; }
        .page-shell .mobile-menu__chevron { color: rgba(240,213,58,.9); font-size: 14px; }
        .page-shell .mobile-menu__item-head[aria-expanded="true"] .mobile-menu__chevron { transform: rotate(180deg); }
        .page-shell .home__banner,
        .page-shell .home__banner > .uk-position-relative,
        .page-shell .home__banner .home__banner__media { height: 100vh; min-height: 100vh; }
        .page-shell .home__banner { overflow: hidden; }
        .page-shell .home__banner .home__banner__media { background: #050d2f; }
        .page-shell .home__banner .home__banner__media iframe {
            position: absolute;
            top: 44%;
            left: 50%;
            width: 100vw;
            height: 56.25vw;
            min-width: 177.78vh;
            min-height: 100vh;
            max-width: none;
            transform: translate(-50%, -50%);
        }
        @media (max-width: 1199px) {
            .page-shell .header__brand img { width: 150px; }
            .page-shell .header .uk-navbar-left { margin-right: 24px; }
            .page-shell .header .uk-navbar-center { padding-left: 28px; }
            .page-shell .mobile-menu { padding-inline: 12px; }
        }
        @media (max-aspect-ratio: 16/9) {
            .page-shell .home__banner .home__banner__media iframe { width: 177.78vh; height: 100vh; }
        }
        @media (max-width: 1199px) {
            .page-shell .home__banner .home__banner__media iframe { top: 47%; }
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class', '')">
<div id="app" class="page-shell uk-height-viewport uk-offcanvas-content uk-overflow-hidden uk-position-relative">
    <header class="uk-position-top header uk-position-z-index">
        <nav class="uk-navbar-container uk-navbar-transparent">
            <div class="uk-container">
                <div uk-navbar>
                    <div class="uk-navbar-left">
                        <a href="{{ route($localizedRouteName('home')) }}" class="uk-navbar-item uk-logo header__brand">
                            <img src="{{ $siteLogo }}" alt="Embera" width="220" height="63" decoding="async" fetchpriority="high">
                        </a>
                    </div>
                    <div class="uk-navbar-center">
                        <ul class="header__nav uk-navbar-nav uk-light uk-visible@l">
                            <li class="{{ $currentPage === 'home' ? 'uk-active' : '' }}"><a href="{{ route($localizedRouteName('home')) }}">{{ __('frontend.nav.home') }}</a></li>
                            <li class="no-click">
                                <a href="{{ route($localizedRouteName('product')) }}">{{ __('frontend.nav.products_services') }}</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route($localizedRouteName('product')) }}">{{ __('frontend.nav.product') }}</a></li>
                                    <li><a href="{{ route($localizedRouteName('service')) }}">{{ __('frontend.nav.service') }}</a></li>
                                </ul>
                            </li>
                            <li class="no-click">
                                <a href="{{ route($localizedRouteName('partner')) }}">{{ __('frontend.nav.partners_networks') }}</a>
                                <ul class="sub-menu">
                                    <li><a href="{{ route($localizedRouteName('partner')) }}">{{ __('frontend.nav.become_partner') }}</a></li>
                                    <li><a href="{{ route($localizedRouteName('network')) }}">{{ __('frontend.nav.network') }}</a></li>
                                </ul>
                            </li>
                            <li class="{{ $currentPage === 'news' ? 'uk-active' : '' }}"><a href="{{ route($localizedRouteName('news')) }}">{{ __('frontend.nav.news_events') }}</a></li>
                            <li class="{{ $currentPage === 'about' ? 'uk-active' : '' }}"><a href="{{ route($localizedRouteName('about')) }}">{{ __('frontend.nav.about_us') }}</a></li>
                            <li class="{{ $currentPage === 'faqs' ? 'uk-active' : '' }}"><a href="{{ route($localizedRouteName('faqs')) }}">{{ __('frontend.nav.faqs') }}</a></li>
                        </ul>
                    </div>
                    <div class="uk-navbar-right">
                        <div class="uk-navbar-item uk-visible@l">
                            <div class="header__lang uk-flex uk-flex-middle uk-flex-center">
                                @if ($isEnglish)
                                    <a href="{{ $vietnameseUrl }}">vi</a>
                                @else
                                    <span class="languages__item languages__item--current">vi</span>
                                @endif
                                @if ($isEnglish)
                                    <span class="languages__item languages__item--current">en</span>
                                @else
                                    <a href="{{ $englishUrl }}">en</a>
                                @endif
                            </div>
                        </div>
                        <div class="uk-navbar-item uk-hidden@l">
                            <div class="header__mobile-actions">
                                <div class="header__lang uk-flex uk-flex-middle uk-flex-center">
                                    @if ($isEnglish)
                                        <a href="{{ $vietnameseUrl }}">vi</a>
                                    @else
                                        <span class="languages__item languages__item--current">vi</span>
                                    @endif
                                    @if ($isEnglish)
                                        <span class="languages__item languages__item--current">en</span>
                                    @else
                                        <a href="{{ $englishUrl }}">en</a>
                                    @endif
                                </div>
                                <button class="header__toggle" type="button" data-mobile-toggle="mobileMenu" aria-controls="mobileMenu" aria-expanded="false" aria-label="{{ __('frontend.nav.open_menu') }}">
                                    <span class="header__toggle-icon"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div id="mobileMenu" class="mobile-menu uk-hidden@l">
            <div class="mobile-menu__panel">
                <ul class="mobile-menu__list">
                    <li><a class="mobile-menu__item-head" href="{{ route($localizedRouteName('home')) }}">{{ __('frontend.nav.home') }}</a></li>
                    <li>
                        <button class="mobile-menu__item-head" type="button" data-mobile-toggle="mobileProductsMenu" aria-expanded="false" aria-controls="mobileProductsMenu">
                            <span>{{ __('frontend.nav.products_services') }}</span>
                            <span class="mobile-menu__chevron">&#9662;</span>
                        </button>
                        <div class="mobile-menu__collapse" id="mobileProductsMenu">
                            <ul class="mobile-menu__sublist">
                                <li><a href="{{ route($localizedRouteName('product')) }}">{{ __('frontend.nav.product') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('service')) }}">{{ __('frontend.nav.service') }}</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <button class="mobile-menu__item-head" type="button" data-mobile-toggle="mobilePartnersMenu" aria-expanded="false" aria-controls="mobilePartnersMenu">
                            <span>{{ __('frontend.nav.partners_networks') }}</span>
                            <span class="mobile-menu__chevron">&#9662;</span>
                        </button>
                        <div class="mobile-menu__collapse" id="mobilePartnersMenu">
                            <ul class="mobile-menu__sublist">
                                <li><a href="{{ route($localizedRouteName('partner')) }}">{{ __('frontend.nav.become_partner') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('network')) }}">{{ __('frontend.nav.network') }}</a></li>
                            </ul>
                        </div>
                    </li>
                    <li><a class="mobile-menu__item-head" href="{{ route($localizedRouteName('news')) }}">{{ __('frontend.nav.news_events') }}</a></li>
                    <li><a class="mobile-menu__item-head" href="{{ route($localizedRouteName('about')) }}">{{ __('frontend.nav.about_us') }}</a></li>
                    <li><a class="mobile-menu__item-head" href="{{ route($localizedRouteName('faqs')) }}">{{ __('frontend.nav.faqs') }}</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main id="main-content" class="uk-overflow-hidden">
        @yield('content')
    </main>

    <footer class="footer uk-background-norepeat uk-background-center-center uk-background-cover" data-src="{{ asset('frontend/embera/assets/images/Banner-Web-background.png') }}" uk-img>
        <div class="footer__top uk-section">
            <div class="uk-container">
                <div class="uk-child-width-1-2@m uk-child-width-1-4@l" uk-grid>
                    <div>
                        <figure>
                            <a href="{{ route($localizedRouteName('home')) }}">
                                <img src="{{ $siteFooterLogo }}" alt="Embera logo" width="154" height="56" loading="lazy" decoding="async">
                            </a>
                        </figure>
                        <p class="footer__brand-description">{{ __('frontend.footer.brand_description') }}</p>
                    </div>
                    <div>
                        <section aria-labelledby="footer-company-title">
                            <h2 id="footer-company-title" class="footer__heading">{{ __('frontend.footer.company_info') }}</h2>
                            <address class="uk-light fz-16 raleway-600 lh-175">
                                <ul class="footer__contact-list">
                                    <li><span>{{ $companyAddress }}</span></li>
                                    <li>
                                        @if ($companyHotlineLink)
                                            <a href="tel:{{ $companyHotlineLink }}">Hotline: {{ $companyHotline }}</a>
                                        @else
                                            <span>Hotline: {{ $companyHotline }}</span>
                                        @endif
                                    </li>
                                    <li>
                                        @if ($companyEmail)
                                            <a href="mailto:{{ $companyEmail }}">Email: {{ $companyEmail }}</a>
                                        @else
                                            <span>Email:</span>
                                        @endif
                                    </li>
                                </ul>
                            </address>
                            <div class="footer__legal">{{ __('frontend.footer.legal') }}</div>
                        </section>
                    </div>
                    <div>
                        <nav aria-labelledby="footer-nav-title" class="uk-light footer__quick-links">
                            <h2 id="footer-nav-title" class="footer__heading">{{ __('frontend.footer.quick_links') }}</h2>
                            <ul class="footer__top__nav uk-nav uk-nav-default">
                                <li><a href="{{ route($localizedRouteName('product')) }}">{{ __('frontend.nav.product') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('service')) }}">{{ __('frontend.nav.service') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('partner')) }}">{{ __('frontend.nav.become_partner') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('network')) }}">{{ __('frontend.nav.network') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('news')) }}">{{ __('frontend.nav.news_events') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('about')) }}">{{ __('frontend.nav.about_us') }}</a></li>
                                <li><a href="{{ route($localizedRouteName('faqs')) }}">{{ __('frontend.nav.faqs') }}</a></li>
                            </ul>
                        </nav>
                    </div>
                    <div>
                        <section aria-labelledby="footer-app-title">
                            <h2 id="footer-app-title" class="footer__heading">{{ __('frontend.footer.apps_social') }}</h2>
                            <div class="item-12 uk-position-relative footer__download__item uk-background-default rounded-10">
                                <div class="uk-flex-middle uk-grid-12 uk-grid" uk-grid>
                                    <div class="uk-width-auto uk-flex uk-flex-middle">
                                        <div class="width-33 uk-flex uk-flex-left">
                                            <img src="{{ asset('frontend/embera/assets/images/apple_logo.png') }}" alt="Apple App Store" width="33" height="40" loading="lazy" decoding="async">
                                        </div>
                                    </div>
                                    <div class="uk-width-expand text-000">
                                        <div class="fz-16 lh-118">{{ __('frontend.footer.download_from') }}</div>
                                        <div class="fz-18 raleway-600 lh-116">Apple Store</div>
                                    </div>
                                </div>
                                <a href="https://apps.apple.com/vn/app/soudian/id1578622199" target="_blank" class="uk-position-cover" rel="noopener"></a>
                            </div>
                            <div class="item-12 uk-position-relative footer__download__item uk-background-default rounded-10">
                                <div class="uk-flex-middle uk-grid-12 uk-grid" uk-grid>
                                    <div class="uk-width-auto uk-flex uk-flex-middle">
                                        <div class="width-33 uk-flex uk-flex-left">
                                            <img src="{{ asset('frontend/embera/assets/images/google.png') }}" alt="Google Play Store" width="33" height="37" loading="lazy" decoding="async">
                                        </div>
                                    </div>
                                    <div class="uk-width-expand text-000">
                                        <div class="fz-16 lh-118">{{ __('frontend.footer.download_from') }}</div>
                                        <div class="fz-18 raleway-600 lh-116">Google Play</div>
                                    </div>
                                </div>
                                <a href="https://play.google.com/store/apps/details?id=com.sdinternational" target="_blank" class="uk-position-cover" rel="noopener"></a>
                            </div>
                            <div class="footer__facebook-frame">
                                <iframe title="Facebook Embera" src="https://www.facebook.com/plugins/page.php?href={{ urlencode($facebookUrl) }}&tabs=&width=420&height=130&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="420" height="130" style="border:none;overflow:hidden;width:100%;max-width:100%;" scrolling="no" frameborder="0" loading="lazy" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer__bottom uk-text-center uk-section-xsmall uk-light">
            <div class="uk-container">
                <div class="raleway-600 fz-18">{{ __('frontend.footer.copyright') }}</div>
            </div>
        </div>
    </footer>

    <div class="floating-actions" aria-label="{{ __('frontend.footer.quick_contact') }}">
        <button class="floating-actions__button" type="button" aria-label="{{ __('frontend.floating.back_to_top') }}" data-back-to-top>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 18V6M12 6L7 11M12 6L17 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <a class="floating-actions__link floating-actions__link--facebook" href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="{{ __('frontend.floating.facebook') }}">
            <svg width="30" height="30" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true"><circle cx="250" cy="250" r="250" fill="#0866FF"/><path d="M289.608 411.545V268.864H337.489L344.661 213.262H289.608V177.768C289.608 161.671 294.075 150.698 317.162 150.698L346.6 150.686V100.95C341.51 100.289 324.046 98.7578 303.721 98.7578C261.278 98.7578 232.216 124.668 232.216 172.238V213.262H184.208V268.864H232.216V411.545H289.608Z" fill="#FFFFFF"/></svg>
        </a>
        <a class="floating-actions__link floating-actions__link--messenger" href="{{ $messengerUrl }}" target="_blank" rel="noopener" aria-label="{{ __('frontend.floating.messenger') }}">
            <svg width="28" height="28" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true"><path d="M24 0C10.7451 0 0 9.94918 0 22.2222C0 29.2156 3.48999 35.4535 8.9441 39.527L8.9441 48L17.1159 43.5151C19.2967 44.1187 21.6072 44.4444 24 44.4444C37.2549 44.4444 48 34.4953 48 22.2222C48 9.94918 37.2549 0 24 0Z" fill="#007FFF"/><path d="M26.3851 29.9259L20.2733 23.4074L8.34783 29.9259L21.4658 16L27.7267 22.5185L39.5031 16L26.3851 29.9259Z" fill="white"/></svg>
        </a>
        <a class="floating-actions__link floating-actions__link--zalo" href="{{ $zaloUrl }}" target="_blank" rel="noopener" aria-label="{{ __('frontend.floating.zalo') }}">
            <svg width="28" height="28" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M22.782 0.166016H27.199C33.2653 0.166016 36.8103 1.05701 39.9572 2.74421C43.1041 4.4314 45.5875 6.89585 47.2557 10.0428C48.9429 13.1897 49.8339 16.7347 49.8339 22.801V27.1991C49.8339 33.2654 48.9429 36.8104 47.2557 39.9573C45.5685 43.1042 43.1041 45.5877 39.9572 47.2559C36.8103 48.9431 33.2653 49.8341 27.199 49.8341H22.8009C16.7346 49.8341 13.1896 48.9431 10.0427 47.2559C6.89583 45.5687 4.41243 43.1042 2.7442 39.9573C1.057 36.8104 0.166016 33.2654 0.166016 27.1991V22.801C0.166016 16.7347 1.057 13.1897 2.7442 10.0428C4.43139 6.89585 6.89583 4.41245 10.0427 2.74421C13.1707 1.05701 16.7346 0.166016 22.782 0.166016Z" fill="#0068FF"/><path opacity="0.12" fill-rule="evenodd" clip-rule="evenodd" d="M49.8336 26.4736V27.1994C49.8336 33.2657 48.9427 36.8107 47.2555 39.9576C45.5683 43.1045 43.1038 45.5879 39.9569 47.2562C36.81 48.9434 33.265 49.8344 27.1987 49.8344H22.8007C17.8369 49.8344 14.5612 49.2378 11.8104 48.0966L7.27539 43.4267L49.8336 26.4736Z" fill="#001A33"/><path fill-rule="evenodd" clip-rule="evenodd" d="M7.779 43.5892C10.1019 43.846 13.0061 43.1836 15.0682 42.1825C24.0225 47.1318 38.0197 46.8954 46.4923 41.4732C46.8209 40.9803 47.1279 40.4677 47.4128 39.9363C49.1062 36.7779 50.0004 33.22 50.0004 27.1316V22.7175C50.0004 16.629 49.1062 13.0711 47.4128 9.91273C45.7385 6.75436 43.2461 4.28093 40.0877 2.58758C36.9293 0.894239 33.3714 0 27.283 0H22.8499C17.6644 0 14.2982 0.652754 11.4699 1.89893C11.3153 2.03737 11.1636 2.17818 11.0151 2.32135C2.71734 10.3203 2.08658 27.6593 9.12279 37.0782C9.13064 37.0921 9.13933 37.1061 9.14889 37.1203C10.2334 38.7185 9.18694 41.5154 7.55068 43.1516C7.28431 43.399 7.37944 43.5512 7.779 43.5892Z" fill="white"/><path d="M20.5632 17H10.8382V19.0853H17.5869L10.9329 27.3317C10.7244 27.635 10.5728 27.9194 10.5728 28.5639V29.0947H19.748C20.203 29.0947 20.5822 28.7156 20.5822 28.2606V27.1421H13.4922L19.748 19.2938C19.8428 19.1801 20.0134 18.9716 20.0893 18.8768L20.1272 18.8199C20.4874 18.2891 20.5632 17.8341 20.5632 17.2844V17Z" fill="#0068FF"/><path d="M32.9416 29.0947H34.3255V17H32.2402V28.3933C32.2402 28.7725 32.5435 29.0947 32.9416 29.0947Z" fill="#0068FF"/><path d="M25.814 19.6924C23.1979 19.6924 21.0747 21.8156 21.0747 24.4317C21.0747 27.0478 23.1979 29.171 25.814 29.171C28.4301 29.171 30.5533 27.0478 30.5533 24.4317C30.5723 21.8156 28.4491 19.6924 25.814 19.6924ZM25.814 27.2184C24.2785 27.2184 23.0273 25.9672 23.0273 24.4317C23.0273 22.8962 24.2785 21.645 25.814 21.645C27.3495 21.645 28.6007 22.8962 28.6007 24.4317C28.6007 25.9672 27.3685 27.2184 25.814 27.2184Z" fill="#0068FF"/><path d="M40.4867 19.6162C37.8516 19.6162 35.7095 21.7584 35.7095 24.3934C35.7095 27.0285 37.8516 29.1707 40.4867 29.1707C43.1217 29.1707 45.2639 27.0285 45.2639 24.3934C45.2639 21.7584 43.1217 19.6162 40.4867 19.6162ZM40.4867 27.2181C38.9322 27.2181 37.681 25.9669 37.681 24.4124C37.681 22.8579 38.9322 21.6067 40.4867 21.6067C42.0412 21.6067 43.2924 22.8579 43.2924 24.4124C43.2924 25.9669 42.0412 27.2181 40.4867 27.2181Z" fill="#0068FF"/><path d="M29.4562 29.0944H30.5747V19.957H28.6221V28.2793C28.6221 28.7153 29.0012 29.0944 29.4562 29.0944Z" fill="#0068FF"/></svg>
        </a>
    </div>
</div>
<script nonce="{{ $cspNonce ?? '' }}" src="{{ asset('frontend/embera/assets/dist/js/uikit.min.js') }}"></script>
<script nonce="{{ $cspNonce ?? '' }}">
    document.addEventListener('DOMContentLoaded', function () {
        const lazyHeroVideo = () => {
            const iframe = document.querySelector('.home__banner__media iframe[data-src]');
            if (!iframe || iframe.getAttribute('src')) return;

            iframe.setAttribute('src', iframe.getAttribute('data-src'));
            iframe.removeAttribute('data-src');

            ['pointerdown', 'keydown', 'touchstart', 'mousemove'].forEach((eventName) => {
                window.removeEventListener(eventName, lazyHeroVideo, { passive: true });
            });
        };

        ['pointerdown', 'keydown', 'touchstart', 'mousemove'].forEach((eventName) => {
            window.addEventListener(eventName, lazyHeroVideo, { passive: true });
        });

        const backToTopButton = document.querySelector('[data-back-to-top]');
        if (backToTopButton) {
            backToTopButton.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        document.querySelectorAll('[data-mobile-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = button.getAttribute('data-mobile-toggle');
                const target = document.getElementById(targetId);
                if (!target) return;

                const isOpen = target.classList.toggle('is-open');
                button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
