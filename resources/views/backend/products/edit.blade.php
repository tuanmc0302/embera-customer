@extends('backend.layouts.app')

@section('title', 'Sửa mẫu trạm sạc')
@section('eyebrow', 'Nội dung trang chủ')
@section('page_heading', 'Sửa mẫu trạm sạc')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Product" title="Thiết kế trạm sạc đa dạng" />

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.products.update', $item) }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
            @include('backend.products.form', ['item' => $item])
            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Cập nhật mẫu trạm
            </button>
        </form>
    </x-backend.panel>
@endsection
