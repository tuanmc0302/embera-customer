@extends('backend.layouts.app')

@section('title', 'Thêm mới danh mục bài viết')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Thêm mới danh mục bài viết')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Tin tức & Sự kiện" title="Tạo danh mục bài viết">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Tổ chức bài viết theo từng nhóm nội dung để liên kết bài viết và điều hướng người đọc tốt hơn.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.news-categories.store') }}" class="mt-8 space-y-6">
            @csrf
            @include('backend.news-categories.form')

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu danh mục
            </button>
        </form>
    </x-backend.panel>
@endsection
