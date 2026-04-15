@props([
    'title',
    'image',
    'excerpt' => null,
])

@php
    $serviceBannerImage = asset('frontend/embera/assets/images/banner-bg.png');
@endphp

<section class="frontend-page-banner" style="background-image: linear-gradient(180deg, rgba(7, 18, 52, 0.30), rgba(7, 18, 52, 0.78)), url('{{ $serviceBannerImage }}');">
    <div class="frontend-page-banner__overlay" aria-hidden="true"></div>
    <div class="uk-container frontend-page-banner__content">
        <h1 class="frontend-page-banner__title">{{ $title }}</h1>
        @if ($excerpt)
            <p class="frontend-page-banner__excerpt">{{ $excerpt }}</p>
        @endif
    </div>
</section>

<style>
    .frontend-page-banner {
        position: relative;
        min-height: 380px;
        display: flex;
        align-items: flex-end;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        isolation: isolate;
    }

    .frontend-page-banner__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(7, 18, 52, 0.10), rgba(7, 18, 52, 0.70));
        z-index: 0;
        pointer-events: none;
    }

    .frontend-page-banner__content {
        position: relative;
        z-index: 1;
        padding-top: 132px;
        padding-bottom: 52px;
        pointer-events: none;
    }

    .frontend-page-banner__title {
        margin: 0;
        max-width: 960px;
        font-size: clamp(2rem, 4vw, 4rem);
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #fff;
        text-wrap: balance;
    }

    .frontend-page-banner__excerpt {
        max-width: 760px;
        margin: 16px 0 0;
        color: rgba(255, 255, 255, 0.88);
        font-size: 1.02rem;
        line-height: 1.75;
    }

    @media (max-width: 959px) {
        .frontend-page-banner {
            min-height: 300px;
        }

        .frontend-page-banner__content {
            padding-top: 112px;
            padding-bottom: 34px;
        }

        .frontend-page-banner__title {
            font-size: clamp(1.65rem, 7vw, 2.6rem);
            line-height: 1.18;
        }
    }
</style>
