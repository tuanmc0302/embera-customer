@extends('backend.layouts.app')

@section('title', 'Mẫu trạm sạc')
@section('eyebrow', 'Nội dung trang chủ')
@section('page_heading', 'Mẫu trạm sạc')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Product" title="Thiết kế trạm sạc đa dạng" />

        <x-backend.alert class="mt-6" :message="session('status')" />

        <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 grid gap-4 md:grid-cols-4">
            <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
                <option value="">Tất cả</option>
                <option value="vi" @selected(($filters['locale'] ?? '') === 'vi')>Tiếng Việt</option>
                <option value="en" @selected(($filters['locale'] ?? '') === 'en')>Tiếng Anh</option>
            </x-backend.form.select>

            <div class="flex items-end gap-3 md:col-span-3">
                <button type="submit" class="inline-flex h-12 items-center rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Lọc dữ liệu
                </button>
                <a href="{{ route('admin.products.create') }}" class="inline-flex h-12 items-center rounded-xl bg-blue-600 px-5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Thêm mẫu trạm
                </a>
            </div>
        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 bg-white text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Ảnh</th>
                        <th class="px-5 py-4 font-semibold">Mẫu trạm</th>
                        <th class="px-5 py-4 font-semibold">Thông số</th>
                        <th class="px-5 py-4 font-semibold">Ngôn ngữ</th>
                        <th class="px-5 py-4 font-semibold">Thứ tự</th>
                        <th class="px-5 py-4 font-semibold">Hiển thị</th>
                        <th class="px-5 py-4 text-right font-semibold">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-5 py-4">
                                @if ($item->image_path)
                                    <img src="{{ $item->image_path }}" alt="{{ $item->title }}" class="h-14 w-20 rounded-lg object-cover">
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                                @if ($item->subtitle)
                                    <p class="mt-1 text-xs text-slate-500">{{ $item->subtitle }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                <p>Kích thước: {{ $item->size_spec ?: '-' }}</p>
                                <p>Số ngăn: {{ $item->slots_spec ?: '-' }}</p>
                                <p>Công suất: {{ $item->power_spec ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4">{{ strtoupper($item->locale) }}</td>
                            <td class="px-5 py-4">{{ $item->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span class="{{ $item->is_active ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $item->is_active ? 'Đang hiển thị' : 'Đang ẩn' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.products.edit', $item) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Sửa</a>
                                    <button
                                        type="button"
                                        data-confirm-delete="true"
                                        data-action="{{ route('admin.products.destroy', $item) }}"
                                        data-title="Xóa mẫu trạm"
                                        data-message="Mẫu trạm này sẽ bị xóa. Bạn có chắc chắn muốn tiếp tục?"
                                        class="text-sm font-semibold text-rose-600 hover:text-rose-800"
                                    >
                                        Xóa
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">Chưa có mẫu trạm nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="mt-6">{{ $items->links() }}</div>
        @endif
    </x-backend.panel>
@endsection
