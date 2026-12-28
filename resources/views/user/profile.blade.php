@extends('layouts.app')

@section('title', 'Profil & Bookmark Saya — SehatKita')

@section('content')
<div
    x-data="{
        allEducations: @js($allEducations),
        savedSlugs: [],
        init() {
            this.savedSlugs = JSON.parse(localStorage.getItem('sehat_bookmarks') || '[]');
        },
        get bookmarkedItems() {
            return this.allEducations.filter(e => this.savedSlugs.includes(e.slug));
        },
        removeBookmark(slug) {
            this.savedSlugs = this.savedSlugs.filter(s => s !== slug);
            localStorage.setItem('sehat_bookmarks', JSON.stringify(this.savedSlugs));
        }
    }"
    class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8"
>
    {{-- Profile Card --}}
    <div data-aos="fade-up" class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white text-2xl font-extrabold flex items-center justify-center shadow-lg shadow-emerald-500/20">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300 uppercase">
                    {{ auth()->user()->role }}
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ auth()->user()->name }}</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <a href="{{ route('educations.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 transition-colors">
            <i data-lucide="book-open" class="w-4 h-4"></i>
            <span>Jelajahi Materi</span>
        </a>
    </div>

    {{-- Saved Bookmarks --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Materi Tersimpan (Bookmark)</h2>
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400" x-text="`${bookmarkedItems.length} materi`"></span>
        </div>

        <div x-show="bookmarkedItems.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="item in bookmarkedItems" :key="item.slug">
                <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-5 flex flex-col justify-between gap-4 shadow-sm">
                    <div class="space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300" x-text="item.category ? item.category.name : 'Kesehatan'"></span>
                        <h3 class="font-extrabold text-slate-900 dark:text-white" x-text="item.title"></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2" x-text="item.short_summary"></p>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-800">
                        <a :href="`{{ url('/edukasi') }}/${item.slug}`" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">
                            Buka Infografis →
                        </a>
                        <button type="button" @click="removeBookmark(item.slug)" class="text-xs font-bold text-rose-500 hover:underline">
                            Hapus Bookmark
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="bookmarkedItems.length === 0" x-cloak class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-10 text-center space-y-2">
            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Belum ada materi yang disimpan.</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">Klik tombol "Simpan" pada halaman detail materi edukasi untuk menambahkannya ke sini.</p>
        </div>
    </section>
</div>
@endsection
