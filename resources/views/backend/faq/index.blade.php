@extends('backend.layouts.app')

@section('title', 'Cấu hình FAQ')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Cấu hình FAQ')

@section('content')
    <x-backend.panel>
        <x-backend.alert class="mb-6" :message="session('status')" />
        <x-backend.alert class="mb-6" type="error" :message="$errors->first()" />

        <x-backend.page-header kicker="Câu hỏi thường gặp" title="Nhóm FAQ theo từng ngôn ngữ">
            <a href="{{ route('admin.faq.create') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Thêm nhóm FAQ
            </a>
        </x-backend.page-header>

        <div class="mt-8 space-y-6">
            @forelse ($groups as $group)
                <section class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                        <div>
                            <div class="flex items-center gap-3">
                                <h2 class="text-lg font-semibold text-slate-900">{{ $group->title }}</h2>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium uppercase tracking-wide text-slate-500">{{ $group->locale }}</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">Thứ tự hiển thị: {{ $group->sort_order }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.faq.edit', $group) }}" class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Sửa</a>
                            <x-backend.confirm-delete-button :action="route('admin.faq.destroy', $group)" title="Xóa nhóm FAQ" :message="'Bạn có chắc chắn muốn xóa nhóm FAQ '.$group->title.' không?'" />
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($group->items as $item)
                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <div class="text-sm font-semibold text-slate-900">{{ $item->sort_order }}. {{ $item->question }}</div>
                                <div class="mt-2 text-sm leading-6 text-slate-600">{{ $item->answer }}</div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-4 text-sm text-slate-500">
                                Nhóm này chưa có câu hỏi nào.
                            </div>
                        @endforelse
                    </div>
                </section>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-sm text-slate-500">
                    Chưa có nhóm FAQ nào.
                </div>
            @endforelse
        </div>
    </x-backend.panel>
@endsection
