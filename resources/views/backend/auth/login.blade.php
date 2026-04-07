<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} | Backend Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-950 text-stone-100">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.22),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(59,130,246,0.16),_transparent_28%)]"></div>
        <div class="relative mx-auto flex min-h-screen w-full max-w-6xl items-center px-6 py-12">
            <div class="grid w-full gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                <section class="rounded-[32px] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-orange-950/20 backdrop-blur xl:p-12">
                    <span class="inline-flex rounded-full border border-orange-300/30 bg-orange-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-orange-200">Backend Access</span>
                    <h1 class="mt-6 max-w-xl text-4xl font-black uppercase tracking-tight text-white md:text-6xl">Dang nhap he thong quan tri.</h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-stone-300">
                        Luong dang nhap nay di qua controller, request validation, use case va auth adapter. Giao dien dung Tailwind de ban co the phat trien dashboard backend ngay tren Blade.
                    </p>

                    <div class="mt-10 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-stone-900/60 p-4">
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500">Presentation</p>
                            <p class="mt-2 text-lg font-semibold text-white">Login form + controller</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-stone-900/60 p-4">
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500">Application</p>
                            <p class="mt-2 text-lg font-semibold text-white">LoginBackendUser</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-stone-900/60 p-4">
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500">Infrastructure</p>
                            <p class="mt-2 text-lg font-semibold text-white">Laravel Auth adapter</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-[32px] border border-white/10 bg-stone-900/80 p-8 shadow-2xl shadow-black/30 backdrop-blur xl:p-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-stone-500">Login</p>
                            <h2 class="mt-2 text-2xl font-bold text-white">Backend panel</h2>
                        </div>
                        <a href="{{ route('frontend.home') }}" class="rounded-full border border-white/10 px-4 py-2 text-sm text-stone-300 transition hover:border-orange-300/40 hover:text-orange-200">Trang chu</a>
                    </div>

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('backend.login.attempt') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-stone-300">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                class="w-full rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-stone-500 focus:border-orange-300/50"
                                placeholder="admin@example.com"
                            >
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-stone-300">Mat khau</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                class="w-full rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-stone-500 focus:border-orange-300/50"
                                placeholder="••••••••"
                            >
                        </div>

                        <label class="flex items-center gap-3 text-sm text-stone-400">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-white/20 bg-stone-900 text-orange-400 focus:ring-orange-300/30">
                            Ghi nho dang nhap
                        </label>

                        <button type="submit" class="w-full rounded-2xl bg-orange-400 px-5 py-3 text-sm font-black uppercase tracking-[0.2em] text-stone-950 transition hover:bg-orange-300">
                            Dang nhap backend
                        </button>
                    </form>

                    <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm leading-7 text-stone-400">
                        Tai khoan seed mac dinh: <span class="font-semibold text-stone-200">test@example.com</span><br>
                        Mat khau mac dinh cua factory: <span class="font-semibold text-stone-200">password</span>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>
</html>
