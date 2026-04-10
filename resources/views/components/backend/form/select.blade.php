@props([
    'id',
    'name',
    'label',
    'multiple' => false,
    'placeholder' => null,
    'hint' => null,
])

<div>
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($multiple) multiple @endif
        data-placeholder="{{ $placeholder }}"
        {{ $attributes->class([
            $multiple ? 'js-select2' : '',
            'block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100',
        ]) }}
    >
        {{ $slot }}
    </select>

    @if ($hint)
        <p class="mt-2 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
