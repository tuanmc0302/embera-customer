@extends('backend.layouts.app')

@section('title', 'Cấu hình SEO')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Cấu hình SEO')

@section('content')
    <x-backend.panel>
        <x-backend.page-header
            kicker="Thiết lập hiển thị tìm kiếm và chia sẻ"
            title="Cấu hình SEO theo từng trang và từng ngôn ngữ"
        >
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Quản lý title hiển thị, title tag, meta description, keywords, Open Graph, canonical URL và robots cho từng trang.
                Mỗi ngôn ngữ có một bộ cấu hình riêng để tối ưu khả năng hiển thị trên công cụ tìm kiếm, mạng xã hội và trải nghiệm truy cập trang đích.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="success" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.seo.update') }}" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            @foreach ($pages as $pageKey => $page)
                <section class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="mb-5 flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">{{ $page['title'] }}</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Mỗi ngôn ngữ bên dưới là một bộ cấu hình riêng cho trang <code>{{ $pageKey }}</code>.
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-6 xl:grid-cols-2">
                        @foreach (['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh'] as $locale => $localeLabel)
                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="mb-4 flex items-center justify-between gap-3">
                                    <h3 class="text-base font-semibold text-slate-900">{{ $localeLabel }}</h3>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium uppercase tracking-wide text-slate-500">
                                        {{ $locale }}
                                    </span>
                                </div>

                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_page_title" class="block text-sm font-medium text-slate-700">Title</label>
                                        <input
                                            id="settings_{{ $pageKey }}_{{ $locale }}_page_title"
                                            name="settings[{{ $pageKey }}][{{ $locale }}][page_title]"
                                            type="text"
                                            value="{{ old("settings.$pageKey.$locale.page_title", $page[$locale]['page_title']) }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                    </div>

                                    <p class="-mt-2 text-xs text-slate-400">
                                        Tiêu đề hiển thị ở banner, heading hoặc phần tiêu đề chính của trang.
                                    </p>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_meta_title" class="block text-sm font-medium text-slate-700">Title tag</label>
                                        <input
                                            id="settings_{{ $pageKey }}_{{ $locale }}_meta_title"
                                            name="settings[{{ $pageKey }}][{{ $locale }}][meta_title]"
                                            type="text"
                                            value="{{ old("settings.$pageKey.$locale.meta_title", $page[$locale]['meta_title']) }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                    </div>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_meta_description" class="block text-sm font-medium text-slate-700">Meta description</label>
                                        <textarea id="settings_{{ $pageKey }}_{{ $locale }}_meta_description" name="settings[{{ $pageKey }}][{{ $locale }}][meta_description]" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old("settings.$pageKey.$locale.meta_description", $page[$locale]['meta_description']) }}</textarea>
                                        <p class="text-xs text-slate-400">Khuyến nghị 140-160 ký tự để hiển thị tốt trên kết quả tìm kiếm.</p>
                                    </div>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_meta_keywords" class="block text-sm font-medium text-slate-700">Meta keywords</label>
                                        <input
                                            id="settings_{{ $pageKey }}_{{ $locale }}_meta_keywords"
                                            name="settings[{{ $pageKey }}][{{ $locale }}][meta_keywords]"
                                            type="text"
                                            value="{{ old("settings.$pageKey.$locale.meta_keywords", $page[$locale]['meta_keywords']) }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                    </div>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_og_title" class="block text-sm font-medium text-slate-700">Open Graph title</label>
                                        <input
                                            id="settings_{{ $pageKey }}_{{ $locale }}_og_title"
                                            name="settings[{{ $pageKey }}][{{ $locale }}][og_title]"
                                            type="text"
                                            value="{{ old("settings.$pageKey.$locale.og_title", $page[$locale]['og_title']) }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                    </div>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_og_description" class="block text-sm font-medium text-slate-700">Open Graph description</label>
                                        <textarea id="settings_{{ $pageKey }}_{{ $locale }}_og_description" name="settings[{{ $pageKey }}][{{ $locale }}][og_description]" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old("settings.$pageKey.$locale.og_description", $page[$locale]['og_description']) }}</textarea>
                                    </div>

                                    <div class="space-y-2">
                                        <label for="settings_{{ $pageKey }}_{{ $locale }}_canonical_url" class="block text-sm font-medium text-slate-700">Canonical URL</label>
                                        <input
                                            id="settings_{{ $pageKey }}_{{ $locale }}_canonical_url"
                                            name="settings[{{ $pageKey }}][{{ $locale }}][canonical_url]"
                                            type="text"
                                            value="{{ old("settings.$pageKey.$locale.canonical_url", $page[$locale]['canonical_url']) }}"
                                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
                                    </div>

                                    <x-backend.form.select
                                        id="settings_{{ $pageKey }}_{{ $locale }}_robots"
                                        name="settings[{{ $pageKey }}][{{ $locale }}][robots]"
                                        label="Robots directive"
                                    >
                                        @foreach ($robotsOptions as $value => $label)
                                            <option value="{{ $value }}" @selected(old("settings.$pageKey.$locale.robots", $page[$locale]['robots']) === $value)>{{ $label }}</option>
                                        @endforeach
                                    </x-backend.form.select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu cấu hình SEO
            </button>
        </form>
    </x-backend.panel>
@endsection
