@extends('frontend.layouts.app')

@section('title', __('frontend.meta.network'))

@section('content')
    <x-frontend.page-banner :title="$hero['title']" :image="$hero['image']" />
    <x-frontend.home.network />
    <div class="uk-section-small"></div>
@endsection
