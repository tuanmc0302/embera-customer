<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.select id="locale" name="locale" label="Ngôn ngữ">
        <option value="vi" @selected(old('locale', $group->locale ?? 'vi') === 'vi')>Tiếng Việt</option>
        <option value="en" @selected(old('locale', $group->locale ?? 'vi') === 'en')>Tiếng Anh</option>
    </x-backend.form.select>

    <x-backend.form.input id="sort_order" name="sort_order" label="Thứ tự hiển thị" :value="old('sort_order', $group->sort_order ?? 0)" />
</div>

<x-backend.form.input id="title" name="title" label="Tên nhóm FAQ" :value="old('title', $group->title ?? '')" required />

@php
    $faqItems = collect(old('items', isset($group) ? $group->items->map(fn ($item) => [
        'question' => $item->question,
        'answer' => $item->answer,
        'sort_order' => $item->sort_order,
    ])->all() : [
        ['question' => '', 'answer' => '', 'sort_order' => 0],
    ]));
@endphp

<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-base font-semibold text-slate-900">Danh sách câu hỏi</h3>
        <button type="button" id="add-faq-item" class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
            Thêm câu hỏi
        </button>
    </div>

    <div id="faq-items" class="space-y-4">
        @foreach ($faqItems as $index => $item)
            <div class="faq-item rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-slate-900">Câu hỏi #<span class="faq-item-number">{{ $index + 1 }}</span></h4>
                    <button type="button" class="remove-faq-item rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Xóa</button>
                </div>

                <div class="grid gap-4">
                    <x-backend.form.input :id="'items_'.$index.'_question'" :name="'items['.$index.'][question]'" label="Câu hỏi" :value="$item['question'] ?? ''" />
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700" for="items_{{ $index }}_answer">Câu trả lời</label>
                        <textarea id="items_{{ $index }}_answer" name="items[{{ $index }}][answer]" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ $item['answer'] ?? '' }}</textarea>
                    </div>
                    <x-backend.form.input :id="'items_'.$index.'_sort_order'" :name="'items['.$index.'][sort_order]'" label="Thứ tự" :value="$item['sort_order'] ?? $index" />
                </div>
            </div>
        @endforeach
    </div>
</div>

<template id="faq-item-template">
    <div class="faq-item rounded-2xl border border-slate-200 bg-slate-50 p-4">
        <div class="mb-4 flex items-center justify-between">
            <h4 class="text-sm font-semibold text-slate-900">Câu hỏi #<span class="faq-item-number"></span></h4>
            <button type="button" class="remove-faq-item rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Xóa</button>
        </div>

        <div class="grid gap-4">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Câu hỏi</label>
                <input type="text" data-name="question" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-medium text-slate-700">Câu trả lời</label>
                <textarea rows="4" data-name="answer" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100"></textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Thứ tự</label>
                <input type="number" data-name="sort_order" value="0" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>
    </div>
</template>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('faq-items');
            const addButton = document.getElementById('add-faq-item');
            const template = document.getElementById('faq-item-template');

            if (!container || !addButton || !template) return;

            const bindRemove = function (root) {
                root.querySelector('.remove-faq-item')?.addEventListener('click', function () {
                    if (container.querySelectorAll('.faq-item').length === 1) {
                        root.querySelectorAll('input, textarea').forEach(function (field) {
                            field.value = '';
                        });
                        return;
                    }

                    root.remove();
                    refreshIndexes();
                });
            };

            const refreshIndexes = function () {
                container.querySelectorAll('.faq-item').forEach(function (item, index) {
                    item.querySelector('.faq-item-number').textContent = index + 1;

                    item.querySelectorAll('input, textarea').forEach(function (field) {
                        const namePart = field.getAttribute('data-name');

                        if (namePart) {
                            field.name = `items[${index}][${namePart}]`;
                            field.id = `items_${index}_${namePart}`;
                        } else {
                            field.name = field.name.replace(/items\[\d+\]/, `items[${index}]`);
                            field.id = field.id.replace(/items_\d+_/, `items_${index}_`);
                        }
                    });
                });
            };

            container.querySelectorAll('.faq-item').forEach(bindRemove);

            addButton.addEventListener('click', function () {
                const fragment = template.content.cloneNode(true);
                const item = fragment.querySelector('.faq-item');
                container.appendChild(item);
                bindRemove(item);
                refreshIndexes();
            });

            refreshIndexes();
        });
    </script>
@endpush
