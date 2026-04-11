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

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="title" name="title" label="Tên mẫu trạm" :value="old('title', $item?->title)" required />
    <x-backend.form.input id="subtitle" name="subtitle" label="Phụ đề" :value="old('subtitle', $item?->subtitle)" />
</div>

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.input id="size_spec" name="size_spec" label="Kích thước" :value="old('size_spec', $item?->size_spec)" />
    <x-backend.form.input id="slots_spec" name="slots_spec" label="Số lượng ngăn" :value="old('slots_spec', $item?->slots_spec)" />
    <x-backend.form.input id="power_spec" name="power_spec" label="Công suất tiêu thụ" :value="old('power_spec', $item?->power_spec)" />
</div>

<div class="space-y-3">
    <label class="block text-sm font-medium text-slate-700" for="image">Ảnh mẫu trạm</label>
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
            <img src="{{ $item->image_path }}" alt="{{ $item->title }}" class="h-56 w-full rounded-xl object-cover">
        </div>
    @endif
</div>
