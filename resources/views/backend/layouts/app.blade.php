@php
    $backendUser = auth()->user();
    $hasPermission = function (?string $permission) use ($backendUser): bool {
        return ! $permission || $backendUser?->hasPermission($permission);
    };

    $filterMenuItems = function (array $items) use (&$filterMenuItems, $hasPermission): array {
        return collect($items)
            ->map(function (array $item) use (&$filterMenuItems, $hasPermission) {
                if (! $hasPermission($item['permission'] ?? null)) {
                    return null;
                }

                $children = $item['children'] ?? [];
                if ($children) {
                    $filteredChildren = $filterMenuItems($children);
                    if (count($filteredChildren) === 0) {
                        return null;
                    }
                    $item['children'] = $filteredChildren;
                }

                return $item;
            })
            ->filter()
            ->values()
            ->all();
    };

    $isMenuItemActive = function (array $item) use (&$isMenuItemActive): bool {
        $patterns = (array) ($item['active_patterns'] ?? []);

        if (! empty($item['route'])) {
            $patterns[] = $item['route'];

            if (str_ends_with($item['route'], '.index')) {
                $patterns[] = str_replace('.index', '.*', $item['route']);
            }
        }

        if ($patterns && request()->routeIs(...array_values(array_unique($patterns)))) {
            return true;
        }

        foreach ($item['children'] ?? [] as $child) {
            if ($isMenuItemActive($child)) {
                return true;
            }
        }

        return false;
    };

    $menuItems = $filterMenuItems(config('menu_aside_backend', []));

    $iconMap = [
        'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75V21h13.5V9.75"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="11" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 19a4 4 0 0 0-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 8a3 3 0 1 1 0 6"/></svg>',
        'map-pin' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>',
        'about' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01"/><path stroke-linecap="round" stroke-linejoin="round" d="M11 12h1v4h1"/><circle cx="12" cy="12" r="9"/></svg>',
        'faq' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.09 9a3 3 0 1 1 5.82 1c0 2-3 3-3 3"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12c0 4.97-4.03 9-9 9a8.96 8.96 0 0 1-4.26-1.07L3 21l1.07-4.74A8.96 8.96 0 0 1 3 12c0-4.97 4.03-9 9-9s9 4.03 9 9Z"/></svg>',
        'shield' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-2.9 7.74-7 9-4.1-1.26-7-4.5-7-9V6l7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9.5 12 1.7 1.7L14.8 10"/></svg>',
        'seo' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h8"/><path stroke-linecap="round" stroke-linejoin="round" d="m17 14 3 3m0-3-3 3"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.36-6.36-2.12 2.12M7.76 16.24l-2.12 2.12m0-12.72 2.12 2.12m10.6 8.48 2.12 2.12"/><circle cx="12" cy="12" r="3.5"/></svg>',
        'chart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20h16"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 16v-5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V8"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 16V4"/></svg>',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bảng làm việc nội dung')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--multiple,
        .select2-container--default .select2-selection--single {
            min-height: 48px;
            border-radius: 0.75rem;
            border: 1px solid rgb(226 232 240);
            background: white;
            padding: 0.375rem 0.5rem;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            border: 1px solid rgb(191 219 254);
            background: rgb(239 246 255);
            color: rgb(30 41 59);
            border-radius: 9999px;
            padding: 0.2rem 0.6rem;
        }
        .select2-dropdown {
            border: 1px solid rgb(226 232 240);
            border-radius: 0.75rem;
            overflow: hidden;
            background: white;
        }
        .select2-results__option {
            padding: 0.75rem 1rem;
            color: rgb(30 41 59);
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background: rgb(37 99 235);
            color: white;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <div class="flex min-h-screen">
            <aside class="hidden w-72 border-r border-slate-200 bg-white lg:block">
                <div class="border-b border-slate-200 px-6 py-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-600">Bảng làm việc</p>
                    <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $backendUser?->full_name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $backendUser?->username }}</p>
                </div>

                <nav class="space-y-2 px-4 py-4">
                    @foreach ($menuItems as $item)
                        @php
                            $active = $isMenuItemActive($item);
                            $icon = $iconMap[$item['icon']] ?? $iconMap['home'];
                        @endphp
                        @if (!empty($item['children']))
                            <details class="group rounded-xl border {{ $active ? 'border-blue-200 bg-blue-50/60' : 'border-slate-200 bg-white' }}" @if($active) open @endif>
                                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold {{ $active ? 'text-blue-700' : 'text-slate-700' }}">
                                    <span class="shrink-0">{!! $icon !!}</span>
                                    <span class="flex-1">{{ $item['title'] }}</span>
                                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 transition group-open:rotate-180">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 8 5 5 5-5"/>
                                    </svg>
                                </summary>
                                <div class="space-y-1 px-2 pb-2">
                                    @foreach ($item['children'] as $child)
                                        @php
                                            $childActive = $isMenuItemActive($child);
                                            $childIcon = $iconMap[$child['icon'] ?? 'home'] ?? $iconMap['home'];
                                        @endphp
                                        <a href="{{ route($child['route']) }}" class="{{ $childActive ? 'bg-blue-100 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition">
                                            <span class="shrink-0">{!! $childIcon !!}</span>
                                            <span>{{ $child['title'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        @else
                            <a href="{{ route($item['route']) }}" class="{{ $active ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition">
                                <span class="shrink-0">{!! $icon !!}</span>
                                <span>{{ $item['title'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            </aside>

            <div class="flex-1">
                <header class="border-b border-slate-200 bg-white">
                    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-600">@yield('eyebrow', 'Bảng làm việc nội dung')</p>
                            <h1 class="mt-2 text-2xl font-bold text-slate-900">@yield('page_heading', 'Không gian làm việc')</h1>
                        </div>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </header>

                <main class="mx-auto w-full max-w-7xl px-6 py-8">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <div id="confirm-delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/40 px-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="confirm-delete-title" class="text-lg font-semibold text-slate-900">Xác nhận xóa</h3>
                    <p id="confirm-delete-message" class="mt-2 text-sm leading-6 text-slate-500">Bạn có chắc chắn muốn xóa dữ liệu này không?</p>
                </div>
                <button type="button" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" data-close-confirm-delete>
                    <span class="sr-only">Đóng</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6 18 18M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <form id="confirm-delete-form" method="POST" class="mt-6 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100" data-close-confirm-delete>Hủy</button>
                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Xác nhận xóa</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('.js-select2').each(function () {
                const $select = $(this);
                $select.select2({
                    width: '100%',
                    placeholder: $select.data('placeholder') || '',
                    closeOnSelect: !$select.prop('multiple'),
                });
            });

            const modal = document.getElementById('confirm-delete-modal');
            const form = document.getElementById('confirm-delete-form');
            const titleElement = document.getElementById('confirm-delete-title');
            const messageElement = document.getElementById('confirm-delete-message');

            if (!modal || !form || !titleElement || !messageElement) return;

            const closeModal = function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                form.setAttribute('action', '#');
            };

            document.querySelectorAll('[data-confirm-delete="true"]').forEach(function (button) {
                button.addEventListener('click', function () {
                    form.setAttribute('action', button.dataset.action || '#');
                    titleElement.textContent = button.dataset.title || 'Xác nhận xóa';
                    messageElement.textContent = button.dataset.message || 'Bạn có chắc chắn muốn xóa dữ liệu này không?';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            document.querySelectorAll('[data-close-confirm-delete]').forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
