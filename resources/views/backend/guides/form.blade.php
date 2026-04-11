@php
    $item = $item ?? null;
@endphp

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
        <option value="vi" @selected(old('locale', $item?->locale ?? 'vi') === 'vi')>Tiếng Việt</option>
        <option value="en" @selected(old('locale', $item?->locale ?? 'vi') === 'en')>Tiếng Anh</option>
    </x-backend.form.select>

    <x-backend.form.input id="sort_order" name="sort_order" type="number" min="0" label="Thứ tự" :value="old('sort_order', $item?->sort_order ?? 0)" />

    <x-backend.form.select id="is_active" name="is_active" label="Hiển thị">
        <option value="1" @selected((string) old('is_active', $item?->is_active ?? true) === '1')>Đang hiển thị</option>
        <option value="0" @selected((string) old('is_active', $item?->is_active ?? true) === '0')>Đang ẩn</option>
    </x-backend.form.select>
</div>

<x-backend.form.input id="title" name="title" label="Tiêu đề" :value="old('title', $item?->title)" required />

<div class="space-y-2">
    <label class="block text-sm font-medium text-slate-700" for="description">Nội dung mô tả</label>
    <textarea id="description" name="description" rows="8" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('description', $item?->description) }}</textarea>
</div>

<div class="space-y-3">
    <label class="block text-sm font-medium text-slate-700" for="image">Ảnh</label>
    <input
        id="image"
        name="image"
        type="file"
        accept=".jpg,.jpeg,.png,.webp,.gif"
        class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition file:mr-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
    />
    @if ($item?->image_path)
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
            <p class="mb-3 text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Ảnh hiện tại</p>
            <img src="{{ $item->image_path }}" alt="{{ $item->title }}" class="h-44 w-full rounded-xl object-cover">
        </div>
    @endif
</div>
