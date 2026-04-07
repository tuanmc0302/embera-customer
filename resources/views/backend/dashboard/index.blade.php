<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} | Backend Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-950 text-white">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(251,146,60,0.18),_transparent_22%),linear-gradient(180deg,_#0c0a09_0%,_#1c1917_100%)]">
        <header class="border-b border-white/10">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-5">
                <div>
                    <p class="text-xs uppercase tracking-[0.28em] text-orange-200">Backend Dashboard</p>
                    <h1 class="mt-2 text-2xl font-black uppercase tracking-tight">Xin chao, {{ auth()->user()?->name }}</h1>
                </div>
                <form method="POST" action="{{ route('backend.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-white/10 px-4 py-2 text-sm text-stone-300 transition hover:border-orange-300/40 hover:text-orange-200">
                        Dang xuat
                    </button>
                </form>
            </div>
        </header>

        <main class="mx-auto grid w-full max-w-7xl gap-6 px-6 py-8 lg:grid-cols-[1.3fr_0.7fr]">
            <section class="rounded-[28px] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-black/20 backdrop-blur">
                <p class="text-sm uppercase tracking-[0.24em] text-stone-400">Access flow</p>
                <h2 class="mt-3 text-4xl font-black uppercase tracking-tight text-white">Dang nhap thanh cong qua use case.</h2>
                <p class="mt-5 max-w-3xl text-base leading-8 text-stone-300">
                    Ban da vao backend thong qua luong Presentation -> Application -> Infrastructure. Day la diem bat dau tot de gan them module user management, role permission hoac dashboard metrics.
                </p>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    @foreach ($stats as $stat)
                        <div class="rounded-3xl border border-white/10 bg-stone-900/80 p-5">
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500">{{ $stat['label'] }}</p>
                            <p class="mt-4 text-lg font-semibold text-white">{{ $stat['value'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <aside class="rounded-[28px] border border-white/10 bg-stone-900/80 p-8 shadow-2xl shadow-black/20">
                <p class="text-sm uppercase tracking-[0.24em] text-stone-500">Tai khoan hien tai</p>
                <dl class="mt-6 space-y-5">
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-stone-500">Ten</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">{{ auth()->user()?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-stone-500">Email</dt>
                        <dd class="mt-2 text-lg font-semibold text-white">{{ auth()->user()?->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-stone-500">Route</dt>
                        <dd class="mt-2 text-lg font-semibold text-orange-200">/backend/dashboard</dd>
                    </div>
                </dl>
            </aside>
        </main>
    </div>
</body>
</html>
