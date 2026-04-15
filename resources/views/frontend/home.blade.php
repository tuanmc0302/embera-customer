@extends('frontend.layouts.app')

@section('title', 'Homepage - Embera')
@section('body_class', 'home')

@section('content')
    @foreach ($widgets as $widget)
        @continue(! $widget['is_enabled'])

        @switch($widget['component_key'])
            @case('hero')
                <x-frontend.home.hero />
                @break

            @case('rental_steps')
                <x-frontend.home.rental-steps :steps="$rentalSteps" :title="$widget['title_override'] ?: null" />
                @break

            @case('station_designs')
                <x-frontend.home.station-designs :stations="$stationDesigns" :title="$widget['title_override'] ?: null" />
                @break

            @case('network')
                {{-- Old network component is hidden on the homepage. --}}
                {{-- <x-frontend.home.network :title="$widget['title_override'] ?: null" /> --}}
                <x-frontend.home.station-list
                    :areas="$stationListAreas"
                    :title="app()->getLocale() === 'en' ? 'Machine location list' : 'Danh sách điểm máy'"
                />
                @break

            @case('contact')
                <x-frontend.home.contact :title="$widget['title_override'] ?: null" />
                @break
        @endswitch
    @endforeach
@endsection
