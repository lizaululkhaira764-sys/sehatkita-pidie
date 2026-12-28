<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SehatKita</title>

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest" defer></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    x-data="{
        email: @js(old('email', '')),
        password: '',
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        },
        fillDemo(role) {
            this.email = role === 'admin' ? 'admin@sehat.test' : 'user@sehat.test';
            this.password = 'password';
        }
    }"
    class="min-h-screen flex items-center justify-center bg-[#F8FAFC] dark:bg-[#0F172A] text-slate-800 dark:text-slate-100 p-4 transition-colors duration-300 relative overflow-hidden"
>
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-teal-500/10 blur-3xl pointer-events-none"></div>

    <button
        type="button"
        @click="toggleTheme()"
        aria-label="Toggle Dark Mode"
        class="fixed top-5 right-5 w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#1E293B] flex items-center justify-center text-slate-600 dark:text-slate-300 shadow-sm hover:border-emerald-400 transition-colors"
    >
        <i data-lucide="moon" x-show="!isDark" class="w-5 h-5"></i>
        <i data-lucide="sun" x-show="isDark" x-cloak class="w-5 h-5 text-amber-400"></i>
    </button>

    <div class="w-full max-w-md space-y-4 relative">
        <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-7 sm:p-9 shadow-xl space-y-6">
            <div class="text-center space-y-2">
                <a href="{{ route('home') }}" class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/25 hover:scale-105 transition-transform">
                    <i data-lucide="heart-pulse" class="w-7 h-7"></i>
                </a>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white pt-1">Masuk ke SehatKita</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400">Akses profil bookmark atau dashboard pengelolaan konten.</p>
            </div>

            @if($errors->any())
                <div class="rounded-2xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 px-4 py-3 text-xs font-semibold text-rose-700 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="email" type="email" name="email" x-model="email" required autofocus placeholder="nama@email.com"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Kata Sandi</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input id="password" type="password" name="password" x-model="password" required placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-slate-600 dark:text-slate-300">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-bold text-emerald-600 dark:text-emerald-400 hover:underline">
                        Belum punya akun? Daftar
                    </a>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-extrabold text-sm shadow-lg shadow-emerald-500/25 hover:opacity-95 transition-opacity">
                    Masuk
                </button>
            </form>

            {{-- Catatan Akun Demo --}}
            <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700/70 p-4 space-y-2.5">
                <div class="flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-emerald-500"></i>
                    <span>Akun Demo Pengujian (Klik untuk isi otomatis)</span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="fillDemo('admin')"
                            class="text-left p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-emerald-400 transition-colors">
                        <span class="block text-[11px] font-extrabold text-emerald-600 dark:text-emerald-400">Admin</span>
                        <span class="block text-[11px] text-slate-500 truncate">admin@sehat.test</span>
                        <span class="block text-[10px] text-slate-400">Pass: password</span>
                    </button>
                    <button type="button" @click="fillDemo('user')"
                            class="text-left p-2.5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-emerald-400 transition-colors">
                        <span class="block text-[11px] font-extrabold text-sky-600 dark:text-sky-400">User Biasa</span>
                        <span class="block text-[11px] text-slate-500 truncate">user@sehat.test</span>
                        <span class="block text-[10px] text-slate-400">Pass: password</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-500 transition-colors">← Kembali ke Beranda</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>
</html>
