@extends('frontend.layouts.app')

@section('title', __('frontend.meta.support'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />

    <section class="support-page uk-light" style="padding: 60px 0 80px; background: linear-gradient(180deg, #0d2f78 0%, #0b1f4a 100%);">
        <div class="uk-container">
            <div style="display: flex; justify-content: center; gap: 36px; flex-wrap: wrap;">
                @foreach ($supports as $support)
                    <div style="text-align: center;">
                        <a href="{{ $support['href'] }}" target="_blank" rel="noopener">
                            <img src="{{ $support['image'] }}" alt="{{ $support['title'] }}" width="160" height="160" loading="lazy" decoding="async" style="width: 160px; height: 160px; object-fit: contain;">
                        </a>
                        <div style="margin-top: 14px; font-size: 22px; font-weight: 700; color: #fff;">{{ $support['title'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
