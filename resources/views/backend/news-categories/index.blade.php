@extends('backend.layouts.app')

@section('title', 'Danh mục bài viết')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Danh mục bài viết')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Tin tức & Sự kiện" title="Quản lý danh mục bài viết">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Sắp xếp danh mục cho bài viết theo ngôn ngữ để dùng cho điều hướng và khối bài viết liên quan.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />

        <form method="GET" action="{{ route('admin.news-categories.index') }}" class="mt-6 grid gap-4 md:grid-cols-4">
            <x-backend.form.input id="keyword" name="keyword" label="Tìm kiếm" :value="$filters['keyword'] ?? ''" />

            <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
                <option value="">Tất cả</option>
                <option value="vi" @selected(($filters['locale'] ?? '') === 'vi')>Tiếng Việt</option>
                <option value="en" @selected(($filters['locale'] ?? '') === 'en')>Tiếng Anh</option>
            </x-backend.form.select>

            <x-backend.form.select id="status" name="status" label="Trạng thái">
                <option value="">Tất cả</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Đang hoạt động</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Đang ẩn</option>
            </x-backend.form.select>

            <div class="flex items-end gap-3">
                <button type="submit" class="inline-flex h-12 items-center rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Lọc dữ liệu
                </button>
                <a href="{{ route('admin.news-categories.create') }}" class="inline-flex h-12 items-center rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Thêm danh mục
                </a>
            </div>
        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 bg-white text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Danh mục</th>
                        <th class="px-5 py-4 font-semibold">Ngôn ngữ</th>
                        <th class="px-5 py-4 font-semibold">Trạng thái</th>
                        <th class="px-5 py-4 font-semibold">Thứ tự</th>
                        <th class="px-5 py-4 text-right font-semibold">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-5 py-4 align-top">
                                <p class="font-semibold text-slate-900">{{ $category->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $category->slug }}</p>
                            </td>
                            <td class="px-5 py-4 align-top">{{ strtoupper($category->locale) }}</td>
                            <td class="px-5 py-4 align-top">
                                <span class="{{ $category->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $category->status ? 'Đang hoạt động' : 'Đang ẩn' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 align-top text-slate-600">{{ $category->sort_order }}</td>
                            <td class="px-5 py-4 align-top">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.news-categories.edit', $category) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Sửa</a>
                                    <button
                                        type="button"
                                        data-confirm-delete="true"
                                        data-action="{{ route('admin.news-categories.destroy', $category) }}"
                                        data-title="Xóa danh mục bài viết"
                                        data-message="Danh mục sẽ bị xóa khỏi hệ thống. Bài viết đã gán danh mục này sẽ trở về trạng thái chưa có danh mục."
                                        class="text-sm font-semibold text-rose-600 hover:text-rose-800"
                                    >
                                        Xóa
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Chưa có danh mục bài viết nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        @endif
    </x-backend.panel>
@endsection
