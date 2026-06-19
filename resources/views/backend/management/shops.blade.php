@extends('backend.layouts.app')

@section('title', 'Admin | Danh sách điểm đặt máy')
@section('eyebrow', 'Điểm đặt máy')
@section('page_heading', 'Danh sách điểm đặt máy')

@section('content')
    <x-backend.panel>
        <x-backend.alert class="mb-6" :message="session('status')" />
        <x-backend.alert class="mb-6" type="error" :message="$errors->first()" />

        <x-backend.page-header kicker="Quản lý vị trí máy" title="Danh sách điểm đặt máy Embera">
            <div class="rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-600">
                Tổng số: <span class="font-semibold text-slate-900">{{ $shops->total() }}</span>
            </div>

            <div class="flex items-center gap-3">
                @if (auth()->user()?->hasPermission('admin.shops.edit'))
                    <form method="POST" action="{{ route('admin.shops.sync') }}" class="inline-block">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" onclick="return confirm('Xác nhận đồng bộ trạng thái cửa hàng từ danh sách thiết bị hoạt động?')">
                            <svg class="mr-2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.656 48.656 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M4.5 12l3 3m-3-3l-3 3" />
                            </svg>
                            Đồng bộ thiết bị
                        </button>
                    </form>
                @endif

                @if (auth()->user()?->hasPermission('admin.shops.create'))
                    <a href="{{ route('admin.shops.create') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Thêm mới
                    </a>
                @endif
            </div>
        </x-backend.page-header>

        <form method="GET" action="{{ route('admin.shops.index') }}" class="mt-8 grid gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 md:grid-cols-[minmax(0,1fr),220px,220px,auto]">
            <x-backend.form.input id="keyword" name="keyword" label="Tìm kiếm" :value="$filters['keyword']" placeholder="Nhập tên điểm, mã điểm hoặc địa chỉ" />

            <x-backend.form.select id="province" name="province" label="Tỉnh / thành">
                <option value="">Tất cả khu vực</option>
                @foreach ($provinces as $item)
                    <option value="{{ $item }}" @selected($filters['province'] === $item)>{{ $item }}</option>
                @endforeach
            </x-backend.form.select>

            <x-backend.form.select id="available" name="available" label="Trạng thái">
                <option value="">Tất cả trạng thái</option>
                <option value="1" @selected($filters['available'] === '1')>Đang hoạt động</option>
                <option value="0" @selected($filters['available'] === '0')>Tạm ẩn</option>
            </x-backend.form.select>

            <div class="flex items-end gap-3">
                <button type="submit" class="inline-flex h-12 items-center justify-center rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white transition hover:bg-slate-700">Áp dụng</button>
                <a href="{{ route('admin.shops.index') }}" class="inline-flex h-12 items-center justify-center rounded-xl border border-slate-300 px-5 text-sm font-medium text-slate-700 transition hover:bg-white">Xóa lọc</a>
            </div>
        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Điểm đặt máy</th>
                        <th class="px-5 py-4 font-semibold">Khu vực</th>
                        <th class="px-5 py-4 font-semibold">Tọa độ</th>
                        <th class="px-5 py-4 font-semibold">Trạng thái</th>
                        <th class="px-5 py-4 font-semibold text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                    @forelse ($shops as $shop)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 align-top">
                                <div class="font-medium text-slate-900">{{ $shop->shop_name }}</div>
                                <div class="mt-1 text-xs text-slate-500">Mã điểm: {{ $shop->shop_id }}</div>
                                <div class="mt-2 text-sm text-slate-600">{{ $shop->address ?: 'Chưa có địa chỉ' }}</div>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div>{{ $shop->province ?: 'Chưa có tỉnh / thành' }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $shop->district ?: 'Chưa có quận / huyện' }}</div>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div>{{ $shop->lat ?? '-' }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $shop->lng ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <span class="{{ $shop->available ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $shop->available ? 'Đang hoạt động' : 'Tạm ẩn' }}
                                </span>
                                <div class="mt-2 text-xs text-slate-500">
                                    On: {{ $shop->slots_on }} | Off: {{ $shop->slots_off }}
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    @if (auth()->user()?->hasPermission('admin.shops.edit'))
                                        <a href="{{ route('admin.shops.edit', $shop) }}" class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Sửa</a>
                                    @endif

                                    @if (auth()->user()?->hasPermission('admin.shops.delete'))
                                        <x-backend.confirm-delete-button :action="route('admin.shops.destroy', $shop)" title="Xóa điểm đặt máy" :message="'Bạn có chắc chắn muốn xóa điểm '.$shop->shop_name.' không?'" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Chưa có điểm đặt máy nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex flex-col gap-4 border-t border-slate-200 pt-6 md:flex-row md:items-center md:justify-between">
            <p class="text-sm text-slate-500">
                Hiển thị
                <span class="font-semibold text-slate-900">{{ $shops->firstItem() ?? 0 }}</span>
                -
                <span class="font-semibold text-slate-900">{{ $shops->lastItem() ?? 0 }}</span>
                trên tổng
                <span class="font-semibold text-slate-900">{{ $shops->total() }}</span>
                điểm đặt máy
            </p>

            <div>{{ $shops->links() }}</div>
        </div>
    </x-backend.panel>
@endsection
