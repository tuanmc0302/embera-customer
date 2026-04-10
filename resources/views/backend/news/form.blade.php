@php
    $article = $article ?? null;
    $categories = $categories ?? collect();
@endphp

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
        <option value="vi" @selected(old('locale', $article?->locale ?? 'vi') === 'vi')>Tiếng Việt</option>
        <option value="en" @selected(old('locale', $article?->locale ?? 'vi') === 'en')>Tiếng Anh</option>
    </x-backend.form.select>

    <x-backend.form.select id="status" name="status" label="Trạng thái xuất bản">
        <option value="0" @selected((string) old('status', $article?->status ?? false) === '0')>Bản nháp</option>
        <option value="1" @selected((string) old('status', $article?->status ?? false) === '1')>Xuất bản</option>
    </x-backend.form.select>

    <x-backend.form.select id="display_status" name="display_status" label="Hiển thị">
        <option value="1" @selected((string) old('display_status', $article?->display_status ?? true) === '1')>Đang hiển thị</option>
        <option value="0" @selected((string) old('display_status', $article?->display_status ?? true) === '0')>Đang ẩn</option>
    </x-backend.form.select>
</div>

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.select id="robots" name="robots" label="Robots">
        @foreach ($robotsOptions as $value => $label)
            <option value="{{ $value }}" @selected(old('robots', $article?->robots ?? 'index,follow') === $value)>{{ $label }}</option>
        @endforeach
    </x-backend.form.select>

    <x-backend.form.select id="category_id" name="category_id" label="Danh mục">
        <option value="">Chưa chọn danh mục</option>
        @foreach ($categories as $category)
            <option
                value="{{ $category->id }}"
                data-locale="{{ $category->locale }}"
                @selected((string) old('category_id', $article?->category_id) === (string) $category->id)
            >
                {{ strtoupper($category->locale) }} - {{ $category->name }}
            </option>
        @endforeach
    </x-backend.form.select>
</div>

<x-backend.form.input id="title" name="title" label="Tiêu đề bài viết" :value="old('title', $article?->title)" required />
<x-backend.form.input id="slug" name="slug" label="Slug" :value="old('slug', $article?->slug)" readonly />

<div class="grid gap-5 md:grid-cols-2">
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="excerpt">Mô tả ngắn</label>
        <textarea id="excerpt" name="excerpt" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('excerpt', $article?->excerpt) }}</textarea>
    </div>

    <div class="space-y-3">
        <label class="block text-sm font-medium text-slate-700" for="thumbnail">Ảnh đại diện</label>
        <input
            id="thumbnail"
            name="thumbnail"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,.gif"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition file:mr-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
        />
        <p class="text-xs text-slate-500">Hỗ trợ JPG, PNG, WEBP, GIF. Kích thước tối đa 5MB.</p>
        <div id="thumbnail-preview-wrapper" class="rounded-2xl border border-slate-200 bg-slate-50 p-3 {{ $article?->thumbnail ? '' : 'hidden' }}">
            <p id="thumbnail-preview-label" class="mb-3 text-xs font-medium uppercase tracking-[0.18em] text-slate-500">{{ $article?->thumbnail ? 'Ảnh hiện tại' : 'Xem trước ảnh' }}</p>
            <img
                id="thumbnail-preview-image"
                src="{{ $article?->thumbnail ?? '' }}"
                alt="{{ $article?->title ?? 'Ảnh đại diện bài viết' }}"
                class="h-40 w-full rounded-xl object-cover"
                loading="lazy"
            >
        </div>
    </div>
</div>

<div class="space-y-2">
    <label class="block text-sm font-medium text-slate-700" for="content">Nội dung bài viết</label>
    <textarea id="content" name="content" rows="18" class="js-news-editor w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('content', $article?->content) }}</textarea>
</div>

<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <h3 class="text-base font-semibold text-slate-900">SEO cho bài viết</h3>
    <p class="mt-1 text-sm text-slate-500">Mỗi bài viết có bộ SEO riêng để tối ưu hiển thị trên Google và mạng xã hội.</p>

    <div class="mt-5 space-y-5">
        <x-backend.form.input id="meta_title" name="meta_title" label="Title tag" :value="old('meta_title', $article?->meta_title)" />

        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-slate-700" for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('meta_description', $article?->meta_description) }}</textarea>
            </div>
            <x-backend.form.input id="meta_keywords" name="meta_keywords" label="Meta keywords" :value="old('meta_keywords', $article?->meta_keywords)" />
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <x-backend.form.input id="og_title" name="og_title" label="Open Graph title" :value="old('og_title', $article?->og_title)" />
            <x-backend.form.input id="og_image" name="og_image" label="Open Graph image" :value="old('og_image', $article?->og_image)" />
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-slate-700" for="og_description">Open Graph description</label>
                <textarea id="og_description" name="og_description" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('og_description', $article?->og_description) }}</textarea>
            </div>
            <x-backend.form.input id="canonical_url" name="canonical_url" label="Canonical URL" :value="old('canonical_url', $article?->canonical_url)" />
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var titleInput = document.getElementById('title');
            var slugInput = document.getElementById('slug');
            var localeInput = document.getElementById('locale');
            var categoryInput = document.getElementById('category_id');
            var metaTitleInput = document.getElementById('meta_title');
            var metaDescriptionInput = document.getElementById('meta_description');
            var thumbnailInput = document.getElementById('thumbnail');
            var thumbnailPreviewWrapper = document.getElementById('thumbnail-preview-wrapper');
            var thumbnailPreviewLabel = document.getElementById('thumbnail-preview-label');
            var thumbnailPreviewImage = document.getElementById('thumbnail-preview-image');
            var textarea = document.querySelector('.js-news-editor');

            var slugTouched = false;
            var metaTitleTouched = false;
            var metaDescriptionTouched = false;

            var slugify = function (value) {
                return value
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '')
                    .replace(/-{2,}/g, '-');
            };

            if (slugInput) {
                slugInput.addEventListener('input', function () {
                    slugTouched = true;
                });
            }

            if (metaTitleInput) {
                metaTitleInput.addEventListener('input', function () {
                    metaTitleTouched = true;
                });
            }

            if (metaDescriptionInput) {
                metaDescriptionInput.addEventListener('input', function () {
                    metaDescriptionTouched = true;
                });
            }

            if (titleInput) {
                titleInput.addEventListener('input', function () {
                    if (slugInput && !slugTouched) {
                        slugInput.value = slugify(titleInput.value);
                    }

                    if (metaTitleInput && !metaTitleTouched) {
                        metaTitleInput.value = titleInput.value;
                    }

                    if (metaDescriptionInput && !metaDescriptionTouched) {
                        metaDescriptionInput.value = titleInput.value;
                    }
                });
            }

            if (localeInput && categoryInput) {
                var originalCategoryOptions = Array.from(categoryInput.querySelectorAll('option')).map(function (option) {
                    return {
                        value: option.value,
                        label: option.textContent,
                        locale: option.dataset.locale || '',
                    };
                });

                var syncCategoryOptions = function () {
                    var currentLocale = localeInput.value || 'vi';
                    var selectedValue = categoryInput.value;

                    categoryInput.innerHTML = '';

                    originalCategoryOptions.forEach(function (option) {
                        if (option.value !== '' && option.locale && option.locale !== currentLocale) {
                            return;
                        }

                        var optionElement = document.createElement('option');
                        optionElement.value = option.value;
                        optionElement.textContent = option.value === '' ? 'Chưa chọn danh mục' : option.label.replace(/^(VI|EN)\s-\s/, '');
                        categoryInput.appendChild(optionElement);
                    });

                    var hasSelected = Array.from(categoryInput.options).some(function (option) {
                        return option.value === selectedValue;
                    });

                    categoryInput.value = hasSelected ? selectedValue : '';
                };

                localeInput.addEventListener('change', syncCategoryOptions);
                syncCategoryOptions();
            }

            if (thumbnailInput && thumbnailPreviewWrapper && thumbnailPreviewLabel && thumbnailPreviewImage) {
                thumbnailInput.addEventListener('change', function () {
                    var file = thumbnailInput.files && thumbnailInput.files[0];

                    if (!file) {
                        if (!thumbnailPreviewImage.getAttribute('src')) {
                            thumbnailPreviewWrapper.classList.add('hidden');
                        }

                        return;
                    }

                    var objectUrl = URL.createObjectURL(file);

                    thumbnailPreviewImage.src = objectUrl;
                    thumbnailPreviewImage.alt = file.name;
                    thumbnailPreviewLabel.textContent = 'Xem trước ảnh vừa chọn';
                    thumbnailPreviewWrapper.classList.remove('hidden');
                });
            }

            if (!textarea || typeof CKEDITOR === 'undefined') {
                return;
            }

            CKEDITOR.replace(textarea.id, {
                height: 520,
                allowedContent: true,
                extraPlugins: 'uploadimage,image2',
                removePlugins: 'easyimage,cloudservices',
                filebrowserUploadUrl: '{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}',
                filebrowserUploadMethod: 'form',
            });
        });
    </script>
@endpush
