@extends('backend.layouts.app')

@section('title', 'Thêm mới bài viết')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Thêm mới bài viết')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Tin tức & Sự kiện" title="Tạo bài viết mới">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Soạn thảo nội dung bài viết, cấu hình SEO riêng và xuất bản theo từng ngôn ngữ.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @include('backend.news.form')

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu bài viết
            </button>
        </form>
    </x-backend.panel>
@endsection
