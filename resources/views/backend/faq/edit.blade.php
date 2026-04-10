@extends('backend.layouts.app')

@section('title', 'Cập nhật nhóm FAQ')
@section('eyebrow', 'Biên tập nội dung')
@section('page_heading', 'Cập nhật nhóm FAQ')

@section('content')
    <x-backend.panel class="mx-auto max-w-5xl">
        <x-backend.page-header kicker="Chỉnh sửa" :title="$group->title">
            <a href="{{ route('admin.faq.index') }}" class="inline-flex items-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                Xem danh sách
            </a>
        </x-backend.page-header>

        <x-backend.alert class="mt-6" type="error" :message="$errors->first()" />

        <form method="POST" action="{{ route('admin.faq.update', $group) }}" class="mt-8 space-y-5">
            @csrf
            @method('PUT')
            @include('backend.faq.form', ['group' => $group])

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                Lưu thay đổi
            </button>
        </form>
    </x-backend.panel>
@endsection
