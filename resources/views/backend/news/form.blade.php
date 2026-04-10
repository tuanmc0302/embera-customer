@php
    $article = $article ?? null;
@endphp

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
        <option value="vi" @selected(old('locale', $article?->locale ?? 'vi') === 'vi')>Tiếng Việt</option>
        <option value="en" @selected(old('locale', $article?->locale ?? 'vi') === 'en')>Tiếng Anh</option>
    </x-backend.form.select>

    <x-backend.form.input id="published_at" name="published_at" type="datetime-local" label="Thời gian xuất bản" :value="old('published_at', optional($article?->published_at)->format('Y-m-d\TH:i'))" />

    <x-backend.form.select id="robots" name="robots" label="Robots">
        @foreach ($robotsOptions as $value => $label)
            <option value="{{ $value }}" @selected(old('robots', $article?->robots ?? 'index,follow') === $value)>{{ $label }}</option>
        @endforeach
    </x-backend.form.select>
</div>

<x-backend.form.input id="title" name="title" label="Tiêu đề bài viết" :value="old('title', $article?->title)" required />
<x-backend.form.input id="slug" name="slug" label="Slug" :value="old('slug', $article?->slug)" />

<div class="grid gap-5 md:grid-cols-2">
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700" for="excerpt">Mô tả ngắn</label>
        <textarea id="excerpt" name="excerpt" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('excerpt', $article?->excerpt) }}</textarea>
    </div>

    <x-backend.form.input id="thumbnail" name="thumbnail" label="Ảnh đại diện" :value="old('thumbnail', $article?->thumbnail)" />
</div>

<label class="inline-flex items-center gap-3 text-sm font-medium text-slate-700">
    <input type="hidden" name="is_published" value="0">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article?->is_published ?? false)) class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
    Xuất bản bài viết
</label>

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
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckfinder/3.6.2/ckfinder.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var textarea = document.querySelector('.js-news-editor');
            if (!textarea || typeof CKEDITOR === 'undefined') {
                return;
            }

            var editor = CKEDITOR.replace(textarea.id, {
                height: 520,
                allowedContent: true,
            });

            if (typeof CKFinder !== 'undefined') {
                CKFinder.setupCKEditor(editor);
            }
        });
    </script>
@endpush
