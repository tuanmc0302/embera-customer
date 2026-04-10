@extends('backend.layouts.app')

@section('title', 'Admin | Cập nhật điểm đặt máy')
@section('eyebrow', 'Điểm đặt máy')
@section('page_heading', 'Cập nhật điểm đặt máy')

@section('content')
    <x-backend.panel class="mx-auto max-w-4xl">
        <x-backend.page-header kicker="Chỉnh sửa" title="{{ $shop->shop_name }}">
            <a href="{{ route('admin.shops.index') }}" class="inline-flex items-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                Xem danh sách
            </a>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.shops.update', $shop) }}" class="mt-8 space-y-5">
            @csrf
            @method('PUT')
            @include('backend.management.shops-form')

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu thay đổi
            </button>
        </form>
    </x-backend.panel>
@endsection
