<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} | Đăng nhập quản trị</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-950 text-stone-100">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(251,146,60,0.20),_transparent_28%),radial-gradient(circle_at_bottom,_rgba(59,130,246,0.14),_transparent_24%)]"></div>

        <section class="relative w-full max-w-md rounded-[32px] border border-white/10 bg-stone-900/80 p-8 shadow-2xl shadow-black/30 backdrop-blur">
            <div class="text-center">
                <p class="text-sm font-medium uppercase tracking-[0.28em] text-orange-200">Quản trị hệ thống</p>
                <h1 class="mt-4 text-3xl font-black text-white">Đăng nhập quản trị</h1>
                <p class="mt-3 text-sm leading-7 text-stone-400">
                    Nhập tên đăng nhập và mật khẩu để truy cập trang quản trị.
                </p>
            </div>

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="username" class="mb-2 block text-sm font-medium text-stone-300">Tên đăng nhập</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        class="w-full rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-stone-500 focus:border-orange-300/50"
                        placeholder="sondev03"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-stone-300">Mật khẩu</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-stone-500 focus:border-orange-300/50"
                        placeholder="Nhập mật khẩu"
                    >
                </div>

                <label class="flex items-center gap-3 text-sm text-stone-400">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-white/20 bg-stone-900 text-orange-400 focus:ring-orange-300/30">
                    Ghi nhớ đăng nhập
                </label>

                <button type="submit" class="w-full rounded-2xl bg-orange-400 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 transition hover:bg-orange-300">
                    Đăng nhập
                </button>
            </form>

            <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm leading-7 text-stone-400">
                Tài khoản mặc định: <span class="font-semibold text-stone-200">sondev03</span><br>
                Mật khẩu mặc định: <span class="font-semibold text-stone-200">123@@123</span>
            </div>
        </section>
    </div>
</body>
</html>
