<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — SehatKita')</title>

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
    @stack('styles')
</head>
<body
    x-data="{
        sidebarOpen: false,
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
        }
    }"
    class="min-h-screen bg-[#F8FAFC] dark:bg-[#0F172A] text-slate-800 dark:text-slate-100 transition-colors duration-300"
>
    {{-- Mobile Backdrop --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"
    ></div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed top-0 left-0 z-50 h-full w-64 bg-white dark:bg-[#1E293B] border-r border-slate-200/80 dark:border-slate-700/70 flex flex-col justify-between transition-transform duration-300"
    >
        <div>
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/70">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/20">
                        <i data-lucide="heart-pulse" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-base text-slate-900 dark:text-white">Sehat<span class="text-emerald-500">Kita</span></span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 -mt-1">Admin Panel</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- Navigation Links --}}
            <nav class="p-4 space-y-1.5">
                @php
                    $menu = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
                        ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Kategori', 'icon' => 'folder-kanban'],
                        ['route' => 'admin.educations.index', 'match' => 'admin.educations.*', 'label' => 'Materi Edukasi', 'icon' => 'book-open'],
                        ['route' => 'admin.myth-facts.index', 'match' => 'admin.myth-facts.*', 'label' => 'Mitos vs Fakta', 'icon' => 'sparkles'],
                        ['route' => 'admin.tips.index', 'match' => 'admin.tips.*', 'label' => 'Tips Harian', 'icon' => 'lightbulb'],
                        ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Kelola User', 'icon' => 'users'],
                    ];
                @endphp

                @foreach($menu as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition-all duration-200
                       {{ $active
                            ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/20'
                            : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                <div class="pt-3 mt-3 border-t border-slate-200/80 dark:border-slate-700/70">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80 transition-colors">
                        <i data-lucide="external-link" class="w-4 h-4 text-emerald-500"></i>
                        <span>Lihat Beranda</span>
                    </a>
                </div>
            </nav>
        </div>

        {{-- Logout --}}
        <div class="p-4 border-t border-slate-200/80 dark:border-slate-700/70">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-8 bg-white/80 dark:bg-[#0F172A]/80 backdrop-blur-xl border-b border-slate-200/70 dark:border-slate-800 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" type="button" class="lg:hidden w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="toggleTheme()"
                    aria-label="Toggle Dark Mode"
                    class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:border-emerald-400 transition-colors"
                >
                    <i data-lucide="moon" x-show="!isDark" class="w-4 h-4"></i>
                    <i data-lucide="sun" x-show="isDark" x-cloak class="w-4 h-4 text-amber-400"></i>
                </button>

                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200">
                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="rounded-2xl bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 px-4 py-3 flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold text-emerald-700 dark:text-emerald-300">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" type="button" class="opacity-60 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div x-data="{ show: true }" x-show="show" class="rounded-2xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 px-4 py-3 flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold text-rose-700 dark:text-rose-300">
                    <div class="flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('error') ?? $errors->first() }}</span>
                    </div>
                    <button @click="show = false" type="button" class="opacity-60 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
