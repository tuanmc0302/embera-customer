@extends('backend.layouts.app')

@section('title', 'Bảng điều khiển')
@section('eyebrow', 'Tổng quan')
@section('page_heading', 'Bảng điều khiển')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-slate-500">Luồng truy cập</p>
            <h2 class="mt-3 text-3xl font-bold text-slate-900">Đăng nhập thành công qua use case</h2>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600">
                Bạn đã vào khu vực quản trị thông qua luồng Presentation - Application - Infrastructure. Menu bên trái được sinh từ file cấu hình và tự động ẩn các mục mà tài khoản hiện tại không có quyền truy cập.
            </p>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($stats as $stat)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-3 text-lg font-semibold text-slate-900">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-slate-500">Tài khoản hiện tại</p>
            <dl class="mt-6 space-y-5">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Họ và tên</dt>
                    <dd class="mt-2 text-lg font-semibold text-slate-900">{{ auth()->user()?->full_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Tên đăng nhập</dt>
                    <dd class="mt-2 text-lg font-semibold text-slate-900">{{ auth()->user()?->username }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Vai trò</dt>
                    <dd class="mt-2 text-lg font-semibold text-blue-700">{{ auth()->user()?->roles->pluck('title')->join(', ') ?: 'Chưa gán vai trò' }}</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
