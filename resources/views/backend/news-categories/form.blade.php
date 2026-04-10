@php
    $category = $category ?? null;
@endphp

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
        <option value="vi" @selected(old('locale', $category?->locale ?? 'vi') === 'vi')>Tiếng Việt</option>
        <option value="en" @selected(old('locale', $category?->locale ?? 'vi') === 'en')>Tiếng Anh</option>
    </x-backend.form.select>

    <x-backend.form.select id="status" name="status" label="Trạng thái">
        <option value="1" @selected((string) old('status', $category?->status ?? true) === '1')>Đang hoạt động</option>
        <option value="0" @selected((string) old('status', $category?->status ?? true) === '0')>Đang ẩn</option>
    </x-backend.form.select>

    <x-backend.form.input id="sort_order" name="sort_order" type="number" label="Thứ tự" :value="old('sort_order', $category?->sort_order ?? 0)" min="0" />
</div>

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="name" name="name" label="Tên danh mục" :value="old('name', $category?->name)" required />
    <x-backend.form.input id="slug" name="slug" label="Slug" :value="old('slug', $category?->slug)" />
</div>

<div class="space-y-2">
    <label class="block text-sm font-medium text-slate-700" for="description">Mô tả</label>
    <textarea id="description" name="description" rows="5" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('description', $category?->description) }}</textarea>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var nameInput = document.getElementById('name');
            var slugInput = document.getElementById('slug');
            var slugTouched = false;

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

            if (nameInput) {
                nameInput.addEventListener('input', function () {
                    if (slugInput && !slugTouched) {
                        slugInput.value = slugify(nameInput.value);
                    }
                });
            }
        });
    </script>
@endpush
