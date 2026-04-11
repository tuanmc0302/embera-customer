@extends('backend.layouts.app')

@section('title', 'Sửa guide thuê/trả pin')
@section('eyebrow', 'Nội dung trang chủ')
@section('page_heading', 'Sửa guide thuê/trả pin')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Guide" title="Cách thức thuê và trả pin Embera" />

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.guides.update', $item) }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
            @include('backend.guides.form', ['item' => $item])
            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Cập nhật guide
            </button>
        </form>
    </x-backend.panel>
@endsection
