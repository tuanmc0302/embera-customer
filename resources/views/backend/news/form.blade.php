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

{{-- ═══════════════════════════════════════════════════════ SEO Section ══ --}}
<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <h3 class="text-base font-semibold text-slate-900">SEO cho bài viết</h3>
    <p class="mt-1 text-sm text-slate-500">Mỗi bài viết có bộ SEO riêng để tối ưu hiển thị trên Google và mạng xã hội.</p>

    <div class="mt-5 space-y-5">

        {{-- Focus Keyword ------------------------------------------------- --}}
        <div class="rounded-xl border border-violet-200 bg-violet-50 p-4">
            <label class="block text-sm font-semibold text-violet-900" for="focus_keyword">🎯 Từ khóa trọng tâm (Focus Keyword)</label>
            <p class="mt-0.5 text-xs text-violet-600">Từ khóa chính bạn muốn bài viết được tìm thấy trên Google. Widget SEO bên dưới sẽ phân tích dựa trên từ khóa này.</p>
            <input
                id="focus_keyword"
                type="text"
                value="{{ old('focus_keyword') }}"
                placeholder="Ví dụ: dự án căn hộ embera district 9..."
                class="mt-2 w-full rounded-xl border border-violet-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-violet-400 focus:ring-4 focus:ring-violet-100"
            />
        </div>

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

        {{-- SERP Preview -------------------------------------------------- --}}
        <div>
            <p class="mb-2 text-sm font-medium text-slate-700">Xem trước kết quả trên Google</p>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="mb-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">Google Search Preview</p>
                <div class="space-y-1">
                    <p id="serp-url-preview" class="text-xs font-medium text-emerald-700">embera.vn › tin-tuc › ...</p>
                    <p id="serp-title-preview" class="cursor-pointer text-[1.05rem] font-medium leading-snug text-blue-700 hover:underline">Tiêu đề bài viết của bạn</p>
                    <p id="serp-desc-preview" class="line-clamp-2 text-sm leading-relaxed text-slate-600">Mô tả bài viết sẽ hiển thị tại đây khi bạn nhập Meta description...</p>
                </div>
                <div class="mt-4 flex flex-wrap gap-5 border-t border-slate-100 pt-4">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-500">Title:</span>
                        <span id="serp-title-count" class="text-xs font-bold text-slate-500">0</span>
                        <span class="text-xs text-slate-400">/ 60 ký tự</span>
                        <span id="serp-title-bar" class="ml-1 inline-block h-1.5 w-16 rounded-full bg-slate-200 overflow-hidden">
                            <span id="serp-title-bar-fill" class="block h-full rounded-full bg-slate-300 transition-all duration-300" style="width:0%"></span>
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-500">Mô tả:</span>
                        <span id="serp-desc-count" class="text-xs font-bold text-slate-500">0</span>
                        <span class="text-xs text-slate-400">/ 158 ký tự</span>
                        <span id="serp-desc-bar" class="ml-1 inline-block h-1.5 w-20 rounded-full bg-slate-200 overflow-hidden">
                            <span id="serp-desc-bar-fill" class="block h-full rounded-full bg-slate-300 transition-all duration-300" style="width:0%"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════════ SEO Score Widget ══ --}}
<div id="seo-score-panel" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Header ------------------------------------------------------------ --}}
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
        <div>
            <h3 class="text-base font-semibold text-slate-900">Điểm SEO</h3>
            <p class="mt-0.5 text-sm text-slate-500">Phân tích tự động • Cập nhật real-time</p>
        </div>
        <div class="flex items-center gap-4">
            {{-- Circular progress ----------------------------------------- --}}
            <div class="relative flex h-[4.5rem] w-[4.5rem] items-center justify-center">
                <svg class="absolute inset-0 h-full w-full" viewBox="0 0 72 72" fill="none">
                    <circle cx="36" cy="36" r="30" stroke="#e2e8f0" stroke-width="6"/>
                    <circle
                        id="seo-score-circle"
                        cx="36" cy="36" r="30"
                        stroke="#e2e8f0"
                        stroke-width="6"
                        stroke-linecap="round"
                        stroke-dasharray="188.5"
                        stroke-dashoffset="188.5"
                        transform="rotate(-90 36 36)"
                        style="transition: stroke-dashoffset 0.7s cubic-bezier(.4,0,.2,1), stroke 0.5s ease"
                    />
                </svg>
                <span id="seo-total-score" class="relative text-lg font-bold text-slate-800">–</span>
            </div>
            <div>
                <p id="seo-score-label" class="text-sm font-semibold text-slate-400">Chưa phân tích</p>
                <p id="seo-score-hint" class="mt-0.5 text-xs text-slate-400">Nhập từ khóa để bắt đầu</p>
            </div>
        </div>
    </div>

    {{-- Tabs -------------------------------------------------------------- --}}
    <div class="flex border-b border-slate-100">
        <button type="button" id="tab-btn-seo" data-tab="seo"
            class="seo-tab-btn flex-1 border-b-2 border-blue-500 px-4 py-3 text-sm font-semibold text-blue-600 transition">
            🔍 Phân tích SEO
        </button>
        <button type="button" id="tab-btn-readability" data-tab="readability"
            class="seo-tab-btn flex-1 border-b-2 border-transparent px-4 py-3 text-sm font-medium text-slate-500 transition hover:text-slate-800">
            📖 Khả năng đọc
        </button>
    </div>

    {{-- Tab: SEO Analysis ------------------------------------------------- --}}
    <div id="tab-content-seo" class="seo-tab-content px-6 py-5">
        <div id="seo-no-keyword" class="flex flex-col items-center justify-center py-10 text-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl">🎯</div>
            <p class="mt-3 text-sm font-semibold text-slate-700">Nhập từ khóa trọng tâm để bắt đầu phân tích SEO</p>
            <p class="mt-1 text-xs text-slate-400">Điền vào ô "Từ khóa trọng tâm" trong phần SEO phía trên</p>
        </div>
        <ul id="seo-analysis-list" class="hidden space-y-2"></ul>
    </div>

    {{-- Tab: Readability -------------------------------------------------- --}}
    <div id="tab-content-readability" class="seo-tab-content hidden px-6 py-5">
        <ul id="readability-list" class="space-y-2">
            <li class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-400">
                <span class="text-lg">⏳</span> Nhập nội dung để phân tích khả năng đọc...
            </li>
        </ul>
    </div>

</div>

@push('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ─── DOM refs ────────────────────────────────────────────────────────────
    var titleInput        = document.getElementById('title');
    var slugInput         = document.getElementById('slug');
    var localeInput       = document.getElementById('locale');
    var categoryInput     = document.getElementById('category_id');
    var metaTitleInput    = document.getElementById('meta_title');
    var metaDescInput     = document.getElementById('meta_description');
    var thumbnailInput    = document.getElementById('thumbnail');
    var thumbPrevWrapper  = document.getElementById('thumbnail-preview-wrapper');
    var thumbPrevLabel    = document.getElementById('thumbnail-preview-label');
    var thumbPrevImage    = document.getElementById('thumbnail-preview-image');
    var textarea          = document.querySelector('.js-news-editor');
    var focusKeywordInput = document.getElementById('focus_keyword');

    var slugTouched      = false;
    var metaTitleTouched = false;
    var metaDescTouched  = false;

    // ─── Slugify helper ──────────────────────────────────────────────────────
    function slugify(value) {
        return value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .replace(/-{2,}/g, '-');
    }

    // ─── Track manual edits ──────────────────────────────────────────────────
    if (slugInput)      slugInput.addEventListener('input',   function () { slugTouched      = true; updateSerpPreview(); scheduleSeoAnalysis(); });
    if (metaTitleInput) metaTitleInput.addEventListener('input', function () { metaTitleTouched = true; updateSerpPreview(); scheduleSeoAnalysis(); });
    if (metaDescInput)  metaDescInput.addEventListener('input',  function () { metaDescTouched  = true; updateSerpPreview(); scheduleSeoAnalysis(); });

    // ─── Auto-fill from title ────────────────────────────────────────────────
    if (titleInput) {
        titleInput.addEventListener('input', function () {
            if (slugInput && !slugTouched)      slugInput.value      = slugify(titleInput.value);
            if (metaTitleInput && !metaTitleTouched) metaTitleInput.value = titleInput.value;
            if (metaDescInput && !metaDescTouched)   metaDescInput.value  = titleInput.value;
            updateSerpPreview();
            scheduleSeoAnalysis();
        });
    }

    // ─── Category / locale sync ──────────────────────────────────────────────
    if (localeInput && categoryInput) {
        var originalCatOptions = Array.from(categoryInput.querySelectorAll('option')).map(function (o) {
            return { value: o.value, label: o.textContent, locale: o.dataset.locale || '' };
        });

        var syncCategoryOptions = function () {
            var locale        = localeInput.value || 'vi';
            var selectedValue = categoryInput.value;
            categoryInput.innerHTML = '';
            originalCatOptions.forEach(function (opt) {
                if (opt.value !== '' && opt.locale && opt.locale !== locale) return;
                var el = document.createElement('option');
                el.value       = opt.value;
                el.textContent = opt.value === '' ? 'Chưa chọn danh mục' : opt.label.replace(/^(VI|EN)\s-\s/, '');
                categoryInput.appendChild(el);
            });
            var hasSelected = Array.from(categoryInput.options).some(function (o) { return o.value === selectedValue; });
            categoryInput.value = hasSelected ? selectedValue : '';
        };

        localeInput.addEventListener('change', syncCategoryOptions);
        syncCategoryOptions();
    }

    // ─── Thumbnail preview ───────────────────────────────────────────────────
    if (thumbnailInput && thumbPrevWrapper && thumbPrevLabel && thumbPrevImage) {
        thumbnailInput.addEventListener('change', function () {
            var file = thumbnailInput.files && thumbnailInput.files[0];
            if (!file) {
                if (!thumbPrevImage.getAttribute('src')) thumbPrevWrapper.classList.add('hidden');
                return;
            }
            thumbPrevImage.src        = URL.createObjectURL(file);
            thumbPrevImage.alt        = file.name;
            thumbPrevLabel.textContent = 'Xem trước ảnh vừa chọn';
            thumbPrevWrapper.classList.remove('hidden');
            scheduleSeoAnalysis();
        });
    }

    // ─── CKEditor ────────────────────────────────────────────────────────────
    if (textarea && typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace(textarea.id, {
            height: 520,
            allowedContent: true,
            extraPlugins: 'uploadimage,image2',
            removePlugins: 'easyimage,cloudservices',
            filebrowserUploadUrl: '{{ route('admin.news.upload-image') }}?_token={{ csrf_token() }}',
            filebrowserUploadMethod: 'form',
            on: {
                change: function () { scheduleSeoAnalysis(); },
            },
        });
    }

    // ════════════════════════════════════════════════════════════════════════
    // SERP PREVIEW
    // ════════════════════════════════════════════════════════════════════════
    var serpTitleEl    = document.getElementById('serp-title-preview');
    var serpUrlEl      = document.getElementById('serp-url-preview');
    var serpDescEl     = document.getElementById('serp-desc-preview');
    var serpTitleCount = document.getElementById('serp-title-count');
    var serpDescCount  = document.getElementById('serp-desc-count');
    var serpTitleFill  = document.getElementById('serp-title-bar-fill');
    var serpDescFill   = document.getElementById('serp-desc-bar-fill');

    function getBarColor(pct, ideal) {
        // pct: 0-1, ideal: [minPct, maxPct]
        if (pct >= ideal[0] && pct <= ideal[1]) return '#22c55e';
        if (pct > ideal[1]) return '#ef4444';
        return '#f59e0b';
    }

    function updateSerpPreview() {
        var title = (metaTitleInput && metaTitleInput.value.trim()) || (titleInput && titleInput.value.trim()) || 'Tiêu đề bài viết của bạn';
        var slug  = (slugInput && slugInput.value.trim()) || 'slug-bai-viet';
        var desc  = (metaDescInput && metaDescInput.value.trim()) || 'Mô tả bài viết sẽ hiển thị tại đây khi bạn nhập Meta description...';
        var dispTitle = title.length > 60 ? title.substring(0, 57) + '…' : title;
        var dispDesc  = desc.length > 158 ? desc.substring(0, 155) + '…' : desc;

        if (serpTitleEl) serpTitleEl.textContent = dispTitle;
        if (serpUrlEl)   serpUrlEl.textContent   = 'embera.vn › tin-tuc › ' + slug;
        if (serpDescEl)  serpDescEl.textContent  = dispDesc;

        // Title counter + bar
        var tLen = title.length;
        if (serpTitleCount) {
            serpTitleCount.textContent = tLen;
            serpTitleCount.className   = 'text-xs font-bold ' + (tLen >= 50 && tLen <= 60 ? 'text-green-600' : tLen > 60 ? 'text-red-500' : 'text-amber-500');
        }
        if (serpTitleFill) {
            var tPct = Math.min(tLen / 60, 1.1);
            serpTitleFill.style.width = Math.min(tPct * 100, 100) + '%';
            serpTitleFill.style.backgroundColor = getBarColor(tLen / 60, [50/60, 1]);
        }

        // Desc counter + bar
        var dLen = desc.length;
        if (serpDescCount) {
            serpDescCount.textContent = dLen;
            serpDescCount.className   = 'text-xs font-bold ' + (dLen >= 120 && dLen <= 158 ? 'text-green-600' : dLen > 158 ? 'text-red-500' : 'text-amber-500');
        }
        if (serpDescFill) {
            var dPct = Math.min(dLen / 158, 1.1);
            serpDescFill.style.width = Math.min(dPct * 100, 100) + '%';
            serpDescFill.style.backgroundColor = getBarColor(dLen / 158, [120/158, 1]);
        }
    }

    updateSerpPreview();

    // ════════════════════════════════════════════════════════════════════════
    // SEO SCORE WIDGET
    // ════════════════════════════════════════════════════════════════════════
    var scoreCircleEl  = document.getElementById('seo-score-circle');
    var scoreTotalEl   = document.getElementById('seo-total-score');
    var scoreLabelEl   = document.getElementById('seo-score-label');
    var scoreHintEl    = document.getElementById('seo-score-hint');
    var noKeywordEl    = document.getElementById('seo-no-keyword');
    var seoListEl      = document.getElementById('seo-analysis-list');
    var readListEl     = document.getElementById('readability-list');

    var CIRCUMFERENCE = 188.5; // 2 * π * 30

    // ─── Tab switching ───────────────────────────────────────────────────────
    document.querySelectorAll('.seo-tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.seo-tab-btn').forEach(function (b) {
                b.classList.remove('border-blue-500', 'text-blue-600');
                b.classList.add('border-transparent', 'text-slate-500');
            });
            document.querySelectorAll('.seo-tab-content').forEach(function (c) {
                c.classList.add('hidden');
            });
            btn.classList.add('border-blue-500', 'text-blue-600');
            btn.classList.remove('border-transparent', 'text-slate-500');
            var pane = document.getElementById('tab-content-' + btn.dataset.tab);
            if (pane) pane.classList.remove('hidden');
        });
    });

    // ─── Helpers ─────────────────────────────────────────────────────────────
    function getContentHtml() {
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances && CKEDITOR.instances['content']) {
            return CKEDITOR.instances['content'].getData() || '';
        }
        return (textarea && textarea.value) || '';
    }

    function stripHtml(html) {
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    function countWords(text) {
        var t = text.trim();
        if (!t) return 0;
        return t.split(/\s+/).filter(function (w) { return w.length > 0; }).length;
    }

    function renderList(ulEl, checks) {
        ulEl.innerHTML = '';
        checks.forEach(function (check) {
            var li = document.createElement('li');
            var icon, cls;
            if (check.status === 'good')    { icon = '✅'; cls = 'bg-green-50 text-green-900'; }
            else if (check.status === 'ok') { icon = '⚠️'; cls = 'bg-amber-50 text-amber-900'; }
            else                            { icon = '❌'; cls = 'bg-red-50 text-red-900'; }
            li.className = 'flex items-start gap-3 rounded-xl px-4 py-3 ' + cls;
            li.innerHTML = '<span class="mt-0.5 shrink-0 text-base">' + icon + '</span>' +
                           '<span class="text-sm leading-relaxed">' + check.text + '</span>';
            ulEl.appendChild(li);
        });
    }

    function setScore(score, hasKeyword) {
        if (!hasKeyword) {
            if (scoreCircleEl) { scoreCircleEl.style.strokeDashoffset = CIRCUMFERENCE; scoreCircleEl.style.stroke = '#e2e8f0'; }
            if (scoreTotalEl)  scoreTotalEl.textContent = '–';
            if (scoreLabelEl)  { scoreLabelEl.textContent = 'Chưa phân tích'; scoreLabelEl.className = 'text-sm font-semibold text-slate-400'; }
            if (scoreHintEl)   scoreHintEl.textContent = 'Nhập từ khóa để bắt đầu';
            return;
        }
        var offset = CIRCUMFERENCE * (1 - score / 100);
        var color  = score < 40 ? '#ef4444' : score < 70 ? '#f59e0b' : '#22c55e';
        if (scoreCircleEl) { scoreCircleEl.style.strokeDashoffset = offset; scoreCircleEl.style.stroke = color; }
        if (scoreTotalEl)  scoreTotalEl.textContent = score;
        if (scoreLabelEl) {
            if (score < 40)      { scoreLabelEl.textContent = 'Cần cải thiện'; scoreLabelEl.className = 'text-sm font-semibold text-red-500'; }
            else if (score < 70) { scoreLabelEl.textContent = 'Khá tốt';       scoreLabelEl.className = 'text-sm font-semibold text-amber-500'; }
            else                 { scoreLabelEl.textContent = 'Tốt';           scoreLabelEl.className = 'text-sm font-semibold text-green-600'; }
        }
        if (scoreHintEl) {
            if (score < 40)      scoreHintEl.textContent = 'Hãy bổ sung thêm thông tin SEO';
            else if (score < 70) scoreHintEl.textContent = 'Có thể tối ưu thêm';
            else                 scoreHintEl.textContent = 'Bài viết đã được tối ưu tốt!';
        }
    }

    // ─── Main analysis ───────────────────────────────────────────────────────
    function runSeoAnalysis() {
        var keyword      = focusKeywordInput ? focusKeywordInput.value.trim().toLowerCase() : '';
        var title        = titleInput ? titleInput.value.trim() : '';
        var metaTitle    = metaTitleInput ? metaTitleInput.value.trim() : '';
        var metaDesc     = metaDescInput ? metaDescInput.value.trim() : '';
        var slug         = slugInput ? slugInput.value.trim() : '';
        var contentHtml  = getContentHtml();
        var contentText  = stripHtml(contentHtml);
        var displayTitle = metaTitle || title;

        // ── SEO Analysis (max ~75 pts) ──────────────────────────────────────
        var seoChecks = [];
        var seoScore  = 0;
        var hasKw     = keyword.length > 0;

        if (!hasKw) {
            if (noKeywordEl) noKeywordEl.classList.remove('hidden');
            if (seoListEl)   seoListEl.classList.add('hidden');
        } else {
            if (noKeywordEl) noKeywordEl.classList.add('hidden');
            if (seoListEl)   seoListEl.classList.remove('hidden');

            // 1. Keyword in title (10 pts)
            if (displayTitle.toLowerCase().indexOf(keyword) !== -1) {
                seoChecks.push({ status: 'good', text: 'Từ khóa <strong>"' + keyword + '"</strong> xuất hiện trong Title tag. ✓' });
                seoScore += 10;
            } else {
                seoChecks.push({ status: 'bad', text: 'Từ khóa <strong>"' + keyword + '"</strong> chưa có trong Title tag. Hãy thêm vào tiêu đề.' });
            }

            // 2. Keyword in meta description (10 pts)
            if (!metaDesc) {
                seoChecks.push({ status: 'bad', text: 'Chưa có Meta Description. Hãy viết mô tả cho bài viết.' });
            } else if (metaDesc.toLowerCase().indexOf(keyword) !== -1) {
                seoChecks.push({ status: 'good', text: 'Từ khóa xuất hiện trong Meta Description. ✓' });
                seoScore += 10;
            } else {
                seoChecks.push({ status: 'bad', text: 'Từ khóa <strong>"' + keyword + '"</strong> chưa có trong Meta Description.' });
            }

            // 3. Keyword in slug (5 pts)
            var slugKw = slugify(keyword);
            if (slug && slug.indexOf(slugKw) !== -1) {
                seoChecks.push({ status: 'good', text: 'Từ khóa xuất hiện trong Slug (đường dẫn URL). ✓' });
                seoScore += 5;
            } else {
                seoChecks.push({ status: 'ok', text: 'Nên thêm từ khóa vào Slug để tối ưu URL.' });
            }

            // 4. Keyword density in content (15 pts)
            var totalWords = countWords(contentText);
            if (totalWords === 0) {
                seoChecks.push({ status: 'bad', text: 'Chưa có nội dung bài viết.' });
            } else {
                var kwRegex  = new RegExp(keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi');
                var kwCount  = (contentText.match(kwRegex) || []).length;
                var kwWords  = keyword.split(/\s+/).length;
                var density  = parseFloat(((kwCount * kwWords) / totalWords * 100).toFixed(1));
                if (density >= 1 && density <= 4) {
                    seoChecks.push({ status: 'good', text: 'Mật độ từ khóa tốt: <strong>' + density + '%</strong> (lý tưởng 1–4%). ✓' });
                    seoScore += 15;
                } else if (density > 4) {
                    seoChecks.push({ status: 'bad', text: 'Mật độ từ khóa quá cao: <strong>' + density + '%</strong>. Nên giảm xuống dưới 4% (nhồi từ khóa làm hại SEO).' });
                } else if (density > 0) {
                    seoChecks.push({ status: 'ok', text: 'Mật độ từ khóa thấp: <strong>' + density + '%</strong>. Nên thêm từ khóa vào nội dung (mục tiêu 1–4%).' });
                    seoScore += 5;
                } else {
                    seoChecks.push({ status: 'bad', text: 'Từ khóa <strong>"' + keyword + '"</strong> chưa xuất hiện trong nội dung bài viết.' });
                }
            }

            // 5. Keyword in first 100 words (10 pts)
            var first100Text = contentText.trim().split(/\s+/).slice(0, 100).join(' ').toLowerCase();
            if (first100Text.indexOf(keyword) !== -1) {
                seoChecks.push({ status: 'good', text: 'Từ khóa xuất hiện trong 100 từ đầu tiên của bài viết. ✓' });
                seoScore += 10;
            } else if (contentText.trim().length > 0) {
                seoChecks.push({ status: 'ok', text: 'Từ khóa chưa xuất hiện ở phần mở đầu (100 từ đầu). Nên thêm vào đoạn giới thiệu.' });
            } else {
                seoChecks.push({ status: 'bad', text: 'Chưa có nội dung — từ khóa chưa xuất hiện ở mở đầu.' });
            }

            // 6. Title length (10 pts)
            var tLen = displayTitle.length;
            if (tLen >= 50 && tLen <= 60) {
                seoChecks.push({ status: 'good', text: 'Độ dài Title tốt: <strong>' + tLen + ' ký tự</strong> (lý tưởng 50–60). ✓' });
                seoScore += 10;
            } else if (tLen > 60) {
                seoChecks.push({ status: 'ok', text: 'Title hơi dài: <strong>' + tLen + ' ký tự</strong>. Google cắt bớt sau 60 ký tự.' });
                seoScore += 5;
            } else if (tLen > 0) {
                seoChecks.push({ status: 'ok', text: 'Title còn ngắn: <strong>' + tLen + ' ký tự</strong>. Nên bổ sung thêm để đạt 50–60 ký tự.' });
                seoScore += 4;
            } else {
                seoChecks.push({ status: 'bad', text: 'Chưa có Title tag. Hãy điền tiêu đề bài viết.' });
            }

            // 7. Meta description length (10 pts)
            var dLen = metaDesc.length;
            if (dLen >= 120 && dLen <= 158) {
                seoChecks.push({ status: 'good', text: 'Độ dài Meta Description tốt: <strong>' + dLen + ' ký tự</strong> (lý tưởng 120–158). ✓' });
                seoScore += 10;
            } else if (dLen > 158) {
                seoChecks.push({ status: 'ok', text: 'Meta Description quá dài: <strong>' + dLen + ' ký tự</strong>. Google sẽ cắt bớt sau 158 ký tự.' });
                seoScore += 5;
            } else if (dLen > 0) {
                seoChecks.push({ status: 'ok', text: 'Meta Description hơi ngắn: <strong>' + dLen + ' ký tự</strong>. Nên viết thêm để đạt 120–158 ký tự.' });
                seoScore += 4;
            } else {
                seoChecks.push({ status: 'bad', text: 'Chưa có Meta Description.' });
            }

            // 8. Links in content (5 pts)
            var links = (contentHtml.match(/<a\s[^>]*href=/gi) || []).length;
            if (links >= 2) {
                seoChecks.push({ status: 'good', text: 'Nội dung có <strong>' + links + ' liên kết</strong>. Tốt cho SEO! ✓' });
                seoScore += 5;
            } else if (links === 1) {
                seoChecks.push({ status: 'ok', text: 'Nội dung có 1 liên kết. Nên thêm ít nhất 2–3 liên kết (internal + external).' });
                seoScore += 2;
            } else {
                seoChecks.push({ status: 'bad', text: 'Nội dung chưa có liên kết nào. Hãy thêm internal links hoặc external links.' });
            }

            seoScore = Math.min(seoScore, 75);
        }

        // ── Readability Analysis (max 25 pts) ────────────────────────────────
        var readChecks = [];
        var readScore  = 0;

        // 1. Word count (10 pts)
        var wc = countWords(contentText);
        if (wc >= 600) {
            readChecks.push({ status: 'good', text: 'Độ dài bài viết tốt: <strong>' + wc + ' từ</strong>. Đủ dài để xếp hạng tốt. ✓' });
            readScore += 10;
        } else if (wc >= 300) {
            readChecks.push({ status: 'ok', text: 'Độ dài khá: <strong>' + wc + ' từ</strong>. Nên viết thêm để đạt tối thiểu 600 từ.' });
            readScore += 5;
        } else if (wc > 0) {
            readChecks.push({ status: 'bad', text: 'Nội dung quá ngắn: <strong>' + wc + ' từ</strong>. Cần tối thiểu 300 từ, lý tưởng ≥ 600 từ.' });
        } else {
            readChecks.push({ status: 'bad', text: 'Chưa có nội dung. Hãy soạn thảo nội dung bài viết.' });
        }

        // 2. Has headings H2–H4 (7 pts)
        var hasHeadings = /<h[2-4][\s>]/i.test(contentHtml);
        if (hasHeadings) {
            readChecks.push({ status: 'good', text: 'Nội dung sử dụng heading (H2/H3/H4) để phân cấp thông tin. ✓' });
            readScore += 7;
        } else if (contentText.trim().length > 0) {
            readChecks.push({ status: 'bad', text: 'Chưa có heading trong nội dung. Dùng H2/H3 để chia đoạn, giúp người đọc và Google hiểu cấu trúc.' });
        } else {
            readChecks.push({ status: 'bad', text: 'Chưa có nội dung và heading.' });
        }

        // 3. Paragraph length (5 pts)
        var paragraphs = contentHtml.match(/<p[^>]*>[\s\S]*?<\/p>/gi) || [];
        var longParas  = paragraphs.filter(function (p) { return countWords(stripHtml(p)) > 150; }).length;
        if (paragraphs.length === 0 && contentText.trim().length > 0) {
            readChecks.push({ status: 'ok', text: 'Không phát hiện đoạn văn có cấu trúc. Hãy sử dụng paragraph trong nội dung.' });
        } else if (longParas === 0 && paragraphs.length > 0) {
            readChecks.push({ status: 'good', text: 'Độ dài đoạn văn hợp lý (không có đoạn nào > 150 từ). ✓' });
            readScore += 5;
        } else if (longParas > 0) {
            readChecks.push({ status: 'ok', text: 'Có <strong>' + longParas + ' đoạn văn</strong> quá dài (> 150 từ). Nên chia nhỏ để dễ đọc hơn.' });
            readScore += 2;
        } else {
            readChecks.push({ status: 'ok', text: 'Nhập nội dung để phân tích độ dài đoạn văn.' });
        }

        // 4. Transition words (3 pts)
        var transitions = ['tuy nhiên', 'vì vậy', 'do đó', 'ngoài ra', 'thêm vào đó', 'hơn nữa', 'bên cạnh đó', 'đặc biệt', 'nhìn chung', 'ví dụ', 'cụ thể', 'đầu tiên', 'tiếp theo', 'cuối cùng', 'mặc dù', 'ngược lại', 'kết luận', 'tóm lại', 'chính vì vậy', 'bởi vì'];
        var foundTrans  = transitions.filter(function (tw) { return contentText.toLowerCase().indexOf(tw) !== -1; });
        if (foundTrans.length >= 3) {
            readChecks.push({ status: 'good', text: 'Nội dung dùng từ nối tốt (<strong>' + foundTrans.length + ' từ nối</strong>). ✓' });
            readScore += 3;
        } else if (foundTrans.length >= 1) {
            readChecks.push({ status: 'ok', text: 'Chỉ có <strong>' + foundTrans.length + ' từ nối</strong>. Nên dùng nhiều hơn: "tuy nhiên", "do đó", "ngoài ra"...' });
            readScore += 1;
        } else if (contentText.trim().length > 0) {
            readChecks.push({ status: 'bad', text: 'Không tìm thấy từ nối. Dùng "tuy nhiên", "vì vậy", "bên cạnh đó" để bài mạch lạc hơn.' });
        } else {
            readChecks.push({ status: 'ok', text: 'Nhập nội dung để kiểm tra từ nối.' });
        }

        // 5. Has thumbnail (5 pts)
        var hasThumbnail = thumbPrevImage && thumbPrevImage.src && thumbPrevImage.src.length > 10 && !thumbPrevImage.classList.contains('hidden') && !thumbPrevWrapper.classList.contains('hidden');
        if (hasThumbnail) {
            readChecks.push({ status: 'good', text: 'Bài viết đã có ảnh đại diện (thumbnail). ✓' });
            readScore += 5;
        } else {
            readChecks.push({ status: 'ok', text: 'Chưa có ảnh đại diện. Nên thêm thumbnail hấp dẫn để tăng tỷ lệ click (CTR).' });
        }

        readScore = Math.min(readScore, 25);

        // ── Render ───────────────────────────────────────────────────────────
        if (seoListEl && hasKw) renderList(seoListEl, seoChecks);
        if (readListEl)         renderList(readListEl, readChecks);

        var totalScore = Math.min(seoScore + readScore, 100);
        setScore(totalScore, hasKw);
    }

    // ─── Debounced trigger ───────────────────────────────────────────────────
    var seoTimer = null;
    function scheduleSeoAnalysis() {
        clearTimeout(seoTimer);
        seoTimer = setTimeout(runSeoAnalysis, 450);
    }

    if (focusKeywordInput) focusKeywordInput.addEventListener('input', scheduleSeoAnalysis);

    // Initial run (after slight delay so CKEditor may finish loading)
    setTimeout(runSeoAnalysis, 800);
});
</script>
@endpush
