@extends('backend.layouts.app')

@section('title', 'Cấu hình chung')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Cấu hình chung')

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Website" title="Thiết lập thông tin dùng chung">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Cập nhật logo, favicon, liên kết mạng xã hội và thông tin liên hệ để dùng chung trên toàn bộ website.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            @foreach ($sections as $section)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $section['title'] }}</h2>
                        @if (!empty($section['description']))
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ $section['description'] }}</p>
                        @endif
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach ($section['fields'] as $field)
                            <div class="space-y-3">
                                <label class="block text-sm font-medium text-slate-700" for="settings_{{ $field['key'] }}">{{ $field['label'] }}</label>

                                @if ($field['type'] === 'image')
                                    <input
                                        id="settings_{{ $field['key'] }}"
                                        name="settings[{{ $field['key'] }}]"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp,.gif,.svg,.ico"
                                        class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition file:mr-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                    />
                                    @if (!empty($field['value']))
                                        <div class="rounded-2xl border border-slate-200 bg-white p-3">
                                            <p class="mb-3 text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Ảnh hiện tại</p>
                                            <img src="{{ $field['value'] }}" alt="{{ $field['label'] }}" class="h-20 max-w-full rounded-xl object-contain">
                                        </div>
                                    @endif
                                @elseif ($field['type'] === 'textarea')
                                    <textarea
                                        id="settings_{{ $field['key'] }}"
                                        name="settings[{{ $field['key'] }}]"
                                        rows="4"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                    >{{ old('settings.'.$field['key'], $field['value']) }}</textarea>
                                @else
                                    <input
                                        id="settings_{{ $field['key'] }}"
                                        name="settings[{{ $field['key'] }}]"
                                        type="{{ $field['type'] === 'email' ? 'email' : ($field['type'] === 'url' ? 'url' : 'text') }}"
                                        value="{{ old('settings.'.$field['key'], $field['value']) }}"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                                    />
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu cấu hình chung
            </button>
        </form>
    </x-backend.panel>
@endsection
