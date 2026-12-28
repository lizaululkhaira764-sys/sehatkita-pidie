<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SehatKita — Portal Edukasi Kesehatan Masyarakat')</title>
    <meta name="description" content="@yield('meta_description', 'Portal edukasi kesehatan masyarakat visual-first: infografis ringkas, kalkulator kesehatan, kuis mitos vs fakta, dan kontak darurat Indonesia.')">

    {{-- Prevent dark mode flicker before CSS/DOM renders --}}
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

    {{-- AOS CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Lottie Player & Lucide Icons CDN --}}
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js" defer></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-slate-800 dark:bg-[#0F172A] dark:text-slate-100 transition-colors duration-300 antialiased selection:bg-emerald-500/20 selection:text-emerald-700 dark:selection:text-emerald-300">

    {{-- Sticky Glassmorphism Navbar --}}
    <header
        x-data="{
            mobileOpen: false,
            isDark: document.documentElement.classList.contains('dark'),
            toggleTheme() {
                this.isDark = !this.isDark;
                document.documentElement.classList.toggle('dark', this.isDark);
                localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            }
        }"
        class="sticky top-0 z-50 border-b border-slate-200/70 dark:border-slate-800/80 bg-white/80 dark:bg-[#0F172A]/80 backdrop-blur-xl transition-colors duration-300"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                        <i data-lucide="heart-pulse" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-slate-900 dark:text-white">Sehat<span class="text-emerald-600 dark:text-emerald-400">Kita</span></span>
                        <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-widest text-slate-400 dark:text-slate-400 -mt-1">Portal Kesehatan</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1.5">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Beranda', 'icon' => 'home'],
                            ['route' => 'educations.index', 'label' => 'Edukasi', 'icon' => 'book-open'],
                            ['route' => 'tools.index', 'label' => 'Alat Cek', 'icon' => 'calculator'],
                            ['route' => 'myth-facts.index', 'label' => 'Kuis', 'icon' => 'sparkles'],
                            ['route' => 'emergency.index', 'label' => 'Darurat', 'icon' => 'phone-call'],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                        @php $active = request()->routeIs($item['route']) || ($item['route'] === 'educations.index' && request()->routeIs('educations.*')); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold transition-all duration-200
                           {{ $active
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 shadow-sm'
                                : ($item['route'] === 'emergency.index'
                                    ? 'text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10'
                                    : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white') }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2">
                    {{-- Dark/Light Mode Toggle --}}
                    <button
                        type="button"
                        @click="toggleTheme()"
                        aria-label="Toggle Dark Mode"
                        class="relative w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:border-emerald-400 dark:hover:border-emerald-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-all duration-300 overflow-hidden"
                    >
                        <span
                            x-show="!isDark"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -rotate-90 scale-50"
                            x-transition:enter-end="opacity-100 rotate-0 scale-100"
                            class="flex items-center justify-center"
                        >
                            <i data-lucide="moon" class="w-5 h-5"></i>
                        </span>
                        <span
                            x-show="isDark"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 rotate-90 scale-50"
                            x-transition:enter-end="opacity-100 rotate-0 scale-100"
                            class="flex items-center justify-center text-amber-400"
                        >
                            <i data-lucide="sun" class="w-5 h-5"></i>
                        </span>
                    </button>

                    {{-- Auth / Profile Dropdown --}}
                    @guest
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs sm:text-sm font-bold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            <span>Masuk</span>
                        </a>
                    @endguest

                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                @click.away="open = false"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-emerald-400 transition-colors"
                            >
                                <span class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-xs font-extrabold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 shadow-xl p-2 space-y-1 z-50"
                            >
                                <div class="px-3 py-2 border-b border-slate-100 dark:border-slate-800">
                                    <p class="text-xs font-extrabold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-emerald-700 dark:text-emerald-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 transition-colors">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                        <span>Dashboard Admin</span>
                                    </a>
                                @else
                                    <a href="{{ route('user.profile') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                        <i data-lucide="bookmark" class="w-4 h-4 text-emerald-500"></i>
                                        <span>Profil & Bookmark Saya</span>
                                    </a>
                                @endif

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition-colors">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    {{-- Mobile Menu Button --}}
                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        aria-label="Menu"
                        class="md:hidden w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-700 dark:text-slate-200"
                    >
                        <i data-lucide="menu" x-show="!mobileOpen" class="w-5 h-5"></i>
                        <i data-lucide="x" x-show="mobileOpen" x-cloak class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden border-t border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-[#0F172A]/95 backdrop-blur-xl px-4 py-3 space-y-1"
        >
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']) || ($item['route'] === 'educations.index' && request()->routeIs('educations.*')); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors
                   {{ $active
                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'
                        : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @if(session('success') || session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="rounded-2xl bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 px-4 py-3 flex items-center justify-between text-xs sm:text-sm font-semibold text-emerald-700 dark:text-emerald-300">
                        <span>{{ session('success') }}</span>
                        <button @click="show = false" type="button" class="opacity-60 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                @endif
                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" class="rounded-2xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 px-4 py-3 flex items-center justify-between text-xs sm:text-sm font-semibold text-rose-700 dark:text-rose-300">
                        <span>{{ session('error') }}</span>
                        <button @click="show = false" type="button" class="opacity-60 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Minimalist Footer --}}
    <footer class="mt-16 border-t border-slate-200/80 dark:border-slate-800 bg-white/60 dark:bg-[#1E293B]/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white">
                        <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                    </div>
                    <span class="text-sm font-bold text-slate-800 dark:text-slate-200">SehatKita</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">• Informasi kesehatan ringkas & tepercaya.</span>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-slate-500 dark:text-slate-400">
                    <a href="{{ route('educations.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Katalog</a>
                    <a href="{{ route('tools.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Kalkulator</a>
                    <a href="{{ route('myth-facts.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Mitos vs Fakta</a>
                    <a href="{{ route('emergency.index') }}" class="text-rose-600 dark:text-rose-400 hover:underline">Darurat 112/119</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- AOS & Lucide Init --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.AOS) {
                AOS.init({
                    duration: 650,
                    once: true,
                    offset: 40,
                    easing: 'ease-out-cubic',
                });
            }
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
