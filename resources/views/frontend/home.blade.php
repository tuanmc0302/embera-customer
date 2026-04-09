@extends('frontend.layouts.app')

@section('title', 'Homepage - Embera')
@section('body_class', 'home')

@section('content')
    <x-frontend.home.hero />
    <x-frontend.home.rental-steps :steps="$rentalSteps" />
    <x-frontend.home.station-designs :stations="$stationDesigns" />
    <x-frontend.home.network />
    <x-frontend.home.contact />
@endsection
