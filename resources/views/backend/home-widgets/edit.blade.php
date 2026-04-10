@extends('backend.layouts.app')

@section('title', 'Widget trang chủ')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Widget trang chủ')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Trang chủ" title="Cấu hình widget và thứ tự hiển thị">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Bật hoặc tắt từng component, kéo thả để thay đổi vị trí hiển thị và chỉnh sửa title riêng cho từng ngôn ngữ.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="success" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.home-widgets.update') }}" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            @foreach (['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh'] as $locale => $label)
                <section class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="mb-5 flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">{{ $label }}</h2>
                            <p class="mt-1 text-sm text-slate-500">Kéo thả để thay đổi thứ tự widget hiển thị trên trang chủ {{ strtolower($label) }}.</p>
                        </div>
                    </div>

                    <div class="space-y-4" data-widget-sortable="{{ $locale }}">
                        @foreach ($settings[$locale] as $index => $widget)
                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" data-widget-item>
                                <input type="hidden" name="settings[{{ $locale }}][widgets][{{ $index }}][component_key]" value="{{ $widget['component_key'] }}" data-field="component_key">
                                <input type="hidden" name="settings[{{ $locale }}][widgets][{{ $index }}][sort_order]" value="{{ $widget['sort_order'] }}" data-field="sort_order">

                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                    <div class="flex items-start gap-4">
                                        <button type="button" class="mt-1 cursor-grab rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-slate-400" data-drag-handle aria-label="Kéo thả widget">
                                            <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                                <circle cx="8" cy="6" r="1.5" />
                                                <circle cx="16" cy="6" r="1.5" />
                                                <circle cx="8" cy="12" r="1.5" />
                                                <circle cx="16" cy="12" r="1.5" />
                                                <circle cx="8" cy="18" r="1.5" />
                                                <circle cx="16" cy="18" r="1.5" />
                                            </svg>
                                        </button>

                                        <div>
                                            <p class="text-base font-semibold text-slate-900">{{ $widget['label'] }}</p>
                                            <p class="mt-1 text-sm text-slate-500">Mã component: <code>{{ $widget['component_key'] }}</code></p>
                                        </div>
                                    </div>

                                    <label class="inline-flex items-center gap-3 text-sm font-medium text-slate-700">
                                        <input type="hidden" name="settings[{{ $locale }}][widgets][{{ $index }}][is_enabled]" value="0">
                                        <input type="checkbox" name="settings[{{ $locale }}][widgets][{{ $index }}][is_enabled]" value="1" @checked($widget['is_enabled']) class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        Hiển thị widget
                                    </label>
                                </div>

                                <div class="mt-5 rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-4">
                                    @if ($widget['supports_title'])
                                        <label class="mb-2 block text-sm font-medium text-slate-700">Title hiển thị</label>
                                        <input
                                            type="text"
                                            name="settings[{{ $locale }}][widgets][{{ $index }}][title_override]"
                                            value="{{ $widget['title_override'] }}"
                                            placeholder="{{ $widget['default_title'] }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                        <p class="mt-2 text-xs text-slate-400">Để trống nếu muốn dùng title mặc định: {{ $widget['default_title'] }}</p>
                                    @else
                                        <p class="text-sm text-slate-500">Widget này không có title hiển thị để chỉnh sửa.</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu cấu hình widget
            </button>
        </form>
    </x-backend.panel>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.3/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-widget-sortable]').forEach(function (container) {
                const syncOrders = function () {
                    container.querySelectorAll('[data-widget-item]').forEach(function (item, index) {
                        const sortInput = item.querySelector('[data-field="sort_order"]');
                        const componentInput = item.querySelector('[data-field="component_key"]');
                        const locale = container.dataset.widgetSortable;

                        if (sortInput) {
                            sortInput.value = index + 1;
                            sortInput.name = `settings[${locale}][widgets][${index}][sort_order]`;
                        }

                        if (componentInput) {
                            componentInput.name = `settings[${locale}][widgets][${index}][component_key]`;
                        }

                        item.querySelectorAll('input[type="hidden"], input[type="checkbox"], input[type="text"]').forEach(function (field) {
                            if (!field.name.includes('[widgets]') || field.dataset.field) return;

                            if (field.name.endsWith('[is_enabled]')) {
                                field.name = `settings[${locale}][widgets][${index}][is_enabled]`;
                            }

                            if (field.name.endsWith('[title_override]')) {
                                field.name = `settings[${locale}][widgets][${index}][title_override]`;
                            }
                        });
                    });
                };

                new Sortable(container, {
                    animation: 150,
                    handle: '[data-drag-handle]',
                    ghostClass: 'opacity-60',
                    onSort: syncOrders,
                });

                syncOrders();
            });
        });
    </script>
@endpush
