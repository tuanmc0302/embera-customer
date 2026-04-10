@extends('backend.layouts.app')

@section('title', 'Cấu hình trang giới thiệu')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Cấu hình trang giới thiệu')

@php
    $sectionTemplates = [
        [
            'name' => 'Tầm nhìn',
            'content' => '',
            'values' => [],
        ],
        [
            'name' => 'Giá trị cốt lõi',
            'content' => '',
            'values' => [
                ['title' => '', 'description' => ''],
            ],
        ],
    ];
@endphp

@section('content')
    <x-backend.panel>
        <x-backend.page-header kicker="Nội dung hiển thị" title="Cấu hình trang giới thiệu theo từng ngôn ngữ">
            <p class="max-w-3xl text-sm leading-6 text-slate-500">
                Quản lý title, đoạn mô tả nổi bật và các khối nội dung hiển thị trên trang giới thiệu bằng form nhập liệu trực tiếp.
            </p>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" :message="session('status')" />
        <x-backend.alert class="mt-4" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.about.update') }}" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            @foreach (['vi' => 'Tiếng Việt', 'en' => 'Tiếng Anh'] as $locale => $label)
                @php
                    $localeSettings = old("settings.$locale", $settings[$locale] ?? []);
                    $localeSections = $localeSettings['sections'] ?? [];

                    if ($localeSections === []) {
                        $localeSections = $sectionTemplates;
                    }
                @endphp

                <section class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5" data-about-locale="{{ $locale }}">
                    <div class="mb-5 flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">{{ $label }}</h2>
                            <p class="mt-1 text-sm text-slate-500">Quản lý nội dung hiển thị cho trang giới thiệu ở ngôn ngữ {{ strtolower($label) }}.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <x-backend.form.input
                            :id="'settings_'.$locale.'_hero_title'"
                            :name="'settings['.$locale.'][hero_title]'"
                            label="Title"
                            :value="$localeSettings['hero_title'] ?? ''"
                        />

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700" for="settings_{{ $locale }}_hero_excerpt">Excerpt</label>
                            <textarea id="settings_{{ $locale }}_hero_excerpt" name="settings[{{ $locale }}][hero_excerpt]" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ $localeSettings['hero_excerpt'] ?? '' }}</textarea>
                        </div>

                        <div class="space-y-4" data-sections-wrapper>
                            @foreach ($localeSections as $sectionIndex => $section)
                                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" data-section-item>
                                    <div class="mb-4 flex items-center justify-between gap-3">
                                        <h3 class="text-base font-semibold text-slate-900">Khối nội dung {{ $sectionIndex + 1 }}</h3>
                                        <button type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100" data-remove-section>
                                            Xóa khối
                                        </button>
                                    </div>

                                    <div class="space-y-4">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-slate-700">Tên khối</label>
                                            <input type="text" name="settings[{{ $locale }}][sections][{{ $sectionIndex }}][name]" value="{{ $section['name'] ?? '' }}" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                        </div>

                                        <div class="space-y-2">
                                            <label class="block text-sm font-medium text-slate-700">Nội dung mô tả</label>
                                            <textarea name="settings[{{ $locale }}][sections][{{ $sectionIndex }}][content]" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ $section['content'] ?? '' }}</textarea>
                                            <p class="text-xs text-slate-400">Dùng cho các khối chỉ có nội dung văn bản như Tầm nhìn, Sứ mệnh.</p>
                                        </div>

                                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
                                            <div class="mb-3 flex items-center justify-between gap-3">
                                                <h4 class="text-sm font-semibold text-slate-800">Danh sách giá trị</h4>
                                                <button type="button" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-slate-700" data-add-value>
                                                    Thêm mục
                                                </button>
                                            </div>

                                            <div class="space-y-3" data-values-wrapper>
                                                @foreach (($section['values'] ?? []) as $valueIndex => $value)
                                                    <div class="rounded-xl border border-slate-200 bg-white p-4" data-value-item>
                                                        <div class="mb-3 flex items-center justify-between gap-3">
                                                            <p class="text-sm font-semibold text-slate-700">Mục {{ $valueIndex + 1 }}</p>
                                                            <button type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100" data-remove-value>
                                                                Xóa mục
                                                            </button>
                                                        </div>

                                                        <div class="grid gap-4 md:grid-cols-2">
                                                            <div class="space-y-2">
                                                                <label class="block text-sm font-medium text-slate-700">Title</label>
                                                                <input type="text" name="settings[{{ $locale }}][sections][{{ $sectionIndex }}][values][{{ $valueIndex }}][title]" value="{{ $value['title'] ?? '' }}" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                                            </div>

                                                            <div class="space-y-2">
                                                                <label class="block text-sm font-medium text-slate-700">Description</label>
                                                                <textarea name="settings[{{ $locale }}][sections][{{ $sectionIndex }}][values][{{ $valueIndex }}][description]" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ $value['description'] ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100" data-add-section>
                            Thêm khối nội dung
                        </button>
                    </div>
                </section>
            @endforeach

            <button type="submit" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu cấu hình trang giới thiệu
            </button>
        </form>
    </x-backend.panel>

    <template id="about-section-template">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" data-section-item>
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-base font-semibold text-slate-900" data-section-title>Khối nội dung</h3>
                <button type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100" data-remove-section>
                    Xóa khối
                </button>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Tên khối</label>
                    <input type="text" data-name="name" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Nội dung mô tả</label>
                    <textarea data-name="content" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"></textarea>
                    <p class="text-xs text-slate-400">Dùng cho các khối chỉ có nội dung văn bản như Tầm nhìn, Sứ mệnh.</p>
                </div>

                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h4 class="text-sm font-semibold text-slate-800">Danh sách giá trị</h4>
                        <button type="button" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-slate-700" data-add-value>
                            Thêm mục
                        </button>
                    </div>

                    <div class="space-y-3" data-values-wrapper></div>
                </div>
            </div>
        </div>
    </template>

    <template id="about-value-template">
        <div class="rounded-xl border border-slate-200 bg-white p-4" data-value-item>
            <div class="mb-3 flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-700" data-value-title>Mục</p>
                <button type="button" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100" data-remove-value>
                    Xóa mục
                </button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Title</label>
                    <input type="text" data-name="title" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea data-name="description" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"></textarea>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sectionTemplate = document.getElementById('about-section-template');
            const valueTemplate = document.getElementById('about-value-template');

            const refreshNames = function (localeSection) {
                const locale = localeSection.dataset.aboutLocale;
                const sections = localeSection.querySelectorAll('[data-section-item]');

                sections.forEach(function (sectionItem, sectionIndex) {
                    const sectionTitle = sectionItem.querySelector('[data-section-title]');
                    if (sectionTitle) {
                        sectionTitle.textContent = 'Khối nội dung ' + (sectionIndex + 1);
                    }

                    const nameInput = sectionItem.querySelector('[data-name="name"]');
                    const contentInput = sectionItem.querySelector('[data-name="content"]');

                    if (nameInput) {
                        nameInput.name = `settings[${locale}][sections][${sectionIndex}][name]`;
                    }

                    if (contentInput) {
                        contentInput.name = `settings[${locale}][sections][${sectionIndex}][content]`;
                    }

                    const valueItems = sectionItem.querySelectorAll('[data-value-item]');
                    valueItems.forEach(function (valueItem, valueIndex) {
                        const valueTitle = valueItem.querySelector('[data-value-title]');
                        if (valueTitle) {
                            valueTitle.textContent = 'Mục ' + (valueIndex + 1);
                        }

                        const valueTitleInput = valueItem.querySelector('[data-name="title"]');
                        const valueDescriptionInput = valueItem.querySelector('[data-name="description"]');

                        if (valueTitleInput) {
                            valueTitleInput.name = `settings[${locale}][sections][${sectionIndex}][values][${valueIndex}][title]`;
                        }

                        if (valueDescriptionInput) {
                            valueDescriptionInput.name = `settings[${locale}][sections][${sectionIndex}][values][${valueIndex}][description]`;
                        }
                    });
                });
            };

            document.querySelectorAll('[data-about-locale]').forEach(function (localeSection) {
                localeSection.addEventListener('click', function (event) {
                    const addSectionButton = event.target.closest('[data-add-section]');
                    const removeSectionButton = event.target.closest('[data-remove-section]');
                    const addValueButton = event.target.closest('[data-add-value]');
                    const removeValueButton = event.target.closest('[data-remove-value]');

                    if (addSectionButton) {
                        const sectionWrapper = localeSection.querySelector('[data-sections-wrapper]');
                        sectionWrapper.appendChild(sectionTemplate.content.cloneNode(true));
                        refreshNames(localeSection);
                    }

                    if (removeSectionButton) {
                        removeSectionButton.closest('[data-section-item]')?.remove();
                        refreshNames(localeSection);
                    }

                    if (addValueButton) {
                        const sectionItem = addValueButton.closest('[data-section-item]');
                        const valuesWrapper = sectionItem?.querySelector('[data-values-wrapper]');

                        if (valuesWrapper) {
                            valuesWrapper.appendChild(valueTemplate.content.cloneNode(true));
                            refreshNames(localeSection);
                        }
                    }

                    if (removeValueButton) {
                        removeValueButton.closest('[data-value-item]')?.remove();
                        refreshNames(localeSection);
                    }
                });

                refreshNames(localeSection);
            });
        });
    </script>
@endpush
