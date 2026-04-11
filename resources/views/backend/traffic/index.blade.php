@extends('backend.layouts.app')

@section('title', 'Admin | Lưu lượng truy cập')
@section('eyebrow', 'Phân tích dữ liệu')
@section('page_heading', 'Lưu lượng truy cập (Google Analytics)')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Google Analytics 4" title="Báo cáo traffic website">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Dữ liệu được lấy trực tiếp từ Google Analytics Data API theo tài khoản Service Account đã cấu hình.
            </p>
        </x-backend.page-header>

        <form method="GET" class="mt-6 flex flex-wrap items-end gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div>
                <label for="days" class="mb-2 block text-sm font-medium text-slate-700">Khoảng thời gian</label>
                <select id="days" name="days" class="rounded-xl border border-slate-300 px-4 py-2 text-sm text-slate-900 shadow-sm">
                    @foreach ([7 => '7 ngày', 14 => '14 ngày', 30 => '30 ngày', 60 => '60 ngày', 90 => '90 ngày'] as $value => $label)
                        <option value="{{ $value }}" @selected($days === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Xem báo cáo
            </button>
        </form>

        @if (!($report['connected'] ?? false))
            <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                {{ $report['message'] ?? 'Không lấy được dữ liệu traffic từ Google Analytics.' }}
                <div class="mt-2">
                    <a href="{{ route('admin.settings.index') }}" class="font-semibold underline">Mở cấu hình chung</a>
                </div>
            </div>
        @else
            <section class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Active Users</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($report['summary']['active_users'] ?? 0) }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">New Users</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($report['summary']['new_users'] ?? 0) }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Sessions</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($report['summary']['sessions'] ?? 0) }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Page Views</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($report['summary']['page_views'] ?? 0) }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Engagement Rate</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $report['summary']['engagement_rate'] ?? '0,00%' }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Average Session Duration</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $report['summary']['avg_session_duration'] ?? '00:00' }}</p>
                </article>
            </section>

            <section class="mt-6 grid gap-6 xl:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Phiên theo ngày</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-slate-600">Ngày</th>
                                    <th class="px-4 py-3 text-right font-semibold text-slate-600">Sessions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($report['daily_sessions'] as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-700">{{ \Illuminate\Support\Carbon::createFromFormat('Ymd', $item['date'])->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ number_format($item['sessions']) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-3 text-center text-slate-500">Không có dữ liệu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Top nguồn truy cập</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-slate-600">Nguồn</th>
                                    <th class="px-4 py-3 text-right font-semibold text-slate-600">Sessions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($report['top_channels'] as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-700">{{ $item['channel'] }}</td>
                                        <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ number_format($item['sessions']) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-3 text-center text-slate-500">Không có dữ liệu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Top trang được xem</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-slate-600">Đường dẫn</th>
                                <th class="px-4 py-3 text-right font-semibold text-slate-600">Page Views</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($report['top_pages'] as $item)
                                <tr>
                                    <td class="px-4 py-3 text-slate-700">{{ $item['path'] }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ number_format($item['views']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-center text-slate-500">Không có dữ liệu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </x-backend.panel>
@endsection
