@extends('backend.layouts.app')

@section('title', 'Chỉnh sửa bài viết')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Chỉnh sửa bài viết')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Tin tức & Sự kiện" title="Cập nhật nội dung bài viết">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Chỉnh sửa bài viết, tối ưu SEO và cập nhật lịch xuất bản khi cần.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
            @include('backend.news.form')

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Cập nhật bài viết
                </button>

                <button
                    type="button"
                    data-confirm-delete="true"
                    data-action="{{ route('admin.news.destroy', $article) }}"
                    data-title="Xóa bài viết"
                    data-message="Bài viết sẽ bị xóa vĩnh viễn. Bạn có chắc chắn muốn tiếp tục?"
                    class="inline-flex items-center rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                >
                    Xóa bài viết
                </button>
            </div>
        </form>
    </x-backend.panel>
@endsection
