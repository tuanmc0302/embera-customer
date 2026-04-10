@extends('backend.layouts.app')

@section('title', 'Tin tức & Sự kiện')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Tin tức & Sự kiện')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Nội dung" title="Quản lý bài viết">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Theo dõi danh sách bài viết, danh mục, trạng thái xuất bản và truy cập nhanh vào cấu hình SEO của từng bài.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />

        <form method="GET" action="{{ route('admin.news.index') }}" class="mt-6 grid gap-4 md:grid-cols-5 xl:grid-cols-6">
            <x-backend.form.input id="keyword" name="keyword" label="Tìm kiếm" :value="$filters['keyword'] ?? ''" />

            <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
                <option value="">Tất cả</option>
                <option value="vi" @selected(($filters['locale'] ?? '') === 'vi')>Tiếng Việt</option>
                <option value="en" @selected(($filters['locale'] ?? '') === 'en')>Tiếng Anh</option>
            </x-backend.form.select>

            <x-backend.form.select id="status" name="status" label="Trạng thái">
                <option value="">Tất cả</option>
                <option value="published" @selected(($filters['status'] ?? '') === 'published')>Đã xuất bản</option>
                <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Bản nháp</option>
            </x-backend.form.select>

            <x-backend.form.select id="display_status" name="display_status" label="Display status">
                <option value="">Tất cả</option>
                <option value="visible" @selected(($filters['display_status'] ?? '') === 'visible')>Đang hiển thị</option>
                <option value="hidden" @selected(($filters['display_status'] ?? '') === 'hidden')>Đang ẩn</option>
            </x-backend.form.select>

            <div class="flex items-end gap-3 md:col-span-2 xl:col-span-2">
                <button type="submit" class="inline-flex h-12 items-center rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Lọc dữ liệu
                </button>
                <a href="{{ route('admin.news.create') }}" class="inline-flex h-12 items-center rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Thêm bài viết
                </a>
            </div>
        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 bg-white text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Bài viết</th>
                        <th class="px-5 py-4 font-semibold">Ngôn ngữ</th>
                        <th class="px-5 py-4 font-semibold">Danh mục</th>
                        <th class="px-5 py-4 font-semibold">Trạng thái</th>
                        <th class="px-5 py-4 font-semibold">Display status</th>
                        <th class="px-5 py-4 font-semibold">Thứ tự</th>
                        <th class="px-5 py-4 font-semibold">Xuất bản</th>
                        <th class="px-5 py-4 font-semibold">SEO</th>
                        <th class="px-5 py-4 text-right font-semibold">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($articles as $article)
                        <tr>
                            <td class="px-5 py-4 align-top">
                                <p class="font-semibold text-slate-900">{{ $article->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $article->slug }}</p>
                            </td>
                            <td class="px-5 py-4 align-top">{{ strtoupper($article->locale) }}</td>
                            <td class="px-5 py-4 align-top text-slate-600">{{ $article->category?->name ?: 'Chưa gán' }}</td>
                            <td class="px-5 py-4 align-top">
                                <span class="{{ $article->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $article->status ? 'Đã xuất bản' : 'Bản nháp' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 align-top text-slate-600">
                                <span class="{{ $article->display_status ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $article->display_status ? 'Đang hiển thị' : 'Đang ẩn' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 align-top text-slate-600">
                                <form method="POST" action="{{ route('admin.news.update-order', $article) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="sort_order"
                                        min="0"
                                        value="{{ $article->sort_order }}"
                                        class="w-20 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    >
                                    <button type="submit" class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                        Lưu
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 align-top text-slate-600">
                                {{ $article->status ? 'Hiển thị ngoài frontend' : 'Không hiển thị ngoài frontend' }}
                            </td>
                            <td class="px-5 py-4 align-top text-slate-600">
                                {{ $article->meta_title ?: 'Chưa cấu hình' }}
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.news.edit', $article) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Sửa</a>
                                    <button
                                        type="button"
                                        data-confirm-delete="true"
                                        data-action="{{ route('admin.news.destroy', $article) }}"
                                        data-title="Xóa bài viết"
                                        data-message="Bài viết sẽ bị xóa vĩnh viễn. Bạn có chắc chắn muốn tiếp tục?"
                                        class="text-sm font-semibold text-rose-600 hover:text-rose-800"
                                    >
                                        Xóa
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-500">Chưa có bài viết nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="mt-6">
                {{ $articles->links() }}
            </div>
        @endif
    </x-backend.panel>
@endsection
