@props(['steps'])

<div class="uk-section uk-section-default rental-steps">
    <div class="uk-container rental-steps__container">
        <h2 class="uk-text-center rental-steps__fz-64 rental-steps__text-000 uk-margin-remove lh-117 rental-steps__text-shadow">How to rent Embera batteries</h2>
    </div>
    <div class="rental-steps__item-66-r uk-container rental-steps__container uk-text-center">
        <div class="uk-grid-medium uk-grid-20-m uk-grid-small rental-steps__flex-center rental-steps__grid-match" uk-grid>
            @foreach ($steps as $index => $step)
                <div class="uk-width-1-2@m uk-flex rental-steps__flex-center rental-steps__flex-column uk-width-1-1">
                    <div class="uk-text-center uk-width-1-1 rental-steps__step-card">
                        <div class="rental-steps__card-img uk-box-shadow-medium rental-steps__rounded-10 uk-background-cover"
                             data-src="{{ $step['image'] }}"
                             uk-img="margin: 5% 10%">
                            <canvas width="400" height="450"></canvas>
                        </div>
                        <div class="rental-steps__step-number-container">
                            <h3 class="rental-steps__step-number uk-margin-remove-bottom item-31-r rental-steps__fz-24 rental-steps__text-172C55 lh-0875 uk-text-center">Step {{ $index + 1 }}</h3>
                        </div>
                        <div class="rental-steps__item-12 rental-steps__fz-32 raleway-700 rental-steps__text-FCC04C lh-116 uk-text-center rental-steps__text-content-center rental-steps__step-title">{{ $step['title'] }}</div>
                        <div class="rental-steps__item-12 rental-steps__text-333 rental-steps__fz-18 lh-135 rental-steps__text-content-left rental-steps__step-desc">{!! nl2br(e($step['description'])) !!}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .rental-steps.uk-section-default {
        background: #f8f9fa;
        padding: 60px 0;
    }

    .rental-steps__container {
        padding-left: 15px !important;
        padding-right: 15px !important;
        width: 100%;
        max-width: 1200px;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    .rental-steps__text-shadow {
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
    }

    .rental-steps__item-66-r {
        margin: 0 auto;
        max-width: 1200px;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .rental-steps__flex-center {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .rental-steps__flex-column {
        flex-direction: column;
    }

    .rental-steps__grid-match {
        align-items: stretch;
    }

    .rental-steps__step-card {
        padding: 25px;
        margin: 15px;
        width: 100%;
        max-width: 500px;
        text-align: center;
        height: 100%;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .rental-steps__step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .rental-steps__step-number-container {
        position: relative;
        margin: 15px 0;
    }

    .rental-steps__step-number {
        display: inline-block;
        padding: 10px 20px;
        background: #FCC04C;
        color: #fff;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .rental-steps__step-card:hover .rental-steps__step-number {
        transform: scale(1.1);
    }

    .rental-steps__item-12 {
        margin: 0 auto;
        max-width: 90%;
        word-wrap: break-word;
        white-space: normal;
        text-align: center !important;
    }

    .rental-steps__text-content-center {
        text-align: center !important;
        line-height: 1.4;
        white-space: normal;
    }

    .rental-steps__text-content-left {
        text-align: left !important;
        line-height: 1.4;
        white-space: pre-wrap;
    }

    .rental-steps__step-title {
        margin-bottom: 15px;
    }

    .rental-steps__step-desc {
        margin-bottom: 0;
    }

    .rental-steps__card-img {
        margin: 0 auto;
        display: block;
        width: 100%;
        max-width: 400px;
        border-radius: 10px;
    }

    .rental-steps__fz-64 {
        font-size: 64px;
    }

    .rental-steps__fz-32 {
        font-size: 32px;
    }

    .rental-steps__fz-24 {
        font-size: 24px;
    }

    .rental-steps__fz-18 {
        font-size: 18px;
    }

    .rental-steps__text-000 {
        color: #000;
    }

    .rental-steps__text-172C55 {
        color: #172C55;
    }

    .rental-steps__text-333 {
        color: #333;
    }

    .rental-steps__text-FCC04C {
        color: #FCC04C;
    }

    .rental-steps__rounded-10 {
        border-radius: 10px;
    }

    .rental-steps__rounded-15 {
        border-radius: 15px;
    }

    @media (max-width: 640px) {
        .rental-steps__step-card {
            max-width: 300px;
            padding: 15px;
        }

        .rental-steps__item-12 {
            max-width: 100%;
            padding: 0 10px;
        }

        .rental-steps__fz-64 {
            font-size: 40px;
        }

        .rental-steps__fz-32 {
            font-size: 24px;
        }

        .rental-steps__fz-24 {
            font-size: 18px;
        }

        .rental-steps__fz-18 {
            font-size: 16px;
        }

        .rental-steps__card-img {
            max-width: 250px;
        }

        .rental-steps__container {
            max-width: 100%;
            padding: 0 10px;
        }

        .rental-steps__step-number {
            padding: 8px 16px;
        }
    }
</style>
