@extends('backend.layouts.app')

@section('title', 'Chỉnh sửa danh mục bài viết')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Chỉnh sửa danh mục bài viết')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Tin tức & Sự kiện" title="Cập nhật danh mục bài viết">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Chỉnh sửa thông tin danh mục để nhóm bài viết liên quan hiển thị đúng trên frontend.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.news-categories.update', $category) }}" class="mt-8 space-y-6">
            @csrf
            @method('PUT')
            @include('backend.news-categories.form')

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Cập nhật danh mục
                </button>

                <button
                    type="button"
                    data-confirm-delete="true"
                    data-action="{{ route('admin.news-categories.destroy', $category) }}"
                    data-title="Xóa danh mục bài viết"
                    data-message="Danh mục sẽ bị xóa khỏi hệ thống. Bài viết đã gán danh mục này sẽ trở về trạng thái chưa có danh mục."
                    class="inline-flex items-center rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                >
                    Xóa danh mục
                </button>
            </div>
        </form>
    </x-backend.panel>
@endsection
