@extends('layouts.app')

@section('title', 'SehatKita — Edukasi Kesehatan Visual & Praktis')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-14">

    {{-- Hero Bento Section --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div data-aos="fade-up" class="lg:col-span-7 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-7 sm:p-10 flex flex-col justify-between shadow-sm relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

            <div class="space-y-5 relative">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-500/20">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Portal Edukasi Kesehatan Masyarakat
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.15]">
                    Pahami Kesehatan <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500">Tanpa Ribet.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-xl leading-relaxed">
                    Infografis poin-poin praktis, kalkulator kesehatan instan, dan fakta medis terverifikasi untuk hidup lebih sehat setiap hari.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3 relative">
                <a href="{{ route('educations.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold text-sm shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 hover:scale-[1.02] transition-all duration-200">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    <span>Jelajahi Edukasi</span>
                </a>
                <a href="{{ route('tools.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-sm hover:bg-slate-200/80 dark:hover:bg-slate-700 transition-all duration-200">
                    <i data-lucide="calculator" class="w-4 h-4 text-emerald-500"></i>
                    <span>Cek BMI & Kalori</span>
                </a>
            </div>
        </div>

        {{-- Hero Right Bento: Lottie + Quick Stats --}}
        <div data-aos="fade-up" data-aos-delay="100" class="lg:col-span-5 grid grid-rows-2 gap-6">
            <div class="rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 p-6 text-white flex items-center justify-between shadow-lg shadow-emerald-500/20 overflow-hidden relative">
                <div class="z-10 max-w-[58%] space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">Visual & Interaktif</span>
                    <h2 class="text-xl font-extrabold leading-snug">Uji Pengetahuanmu di Arena Mitos vs Fakta</h2>
                    <a href="{{ route('myth-facts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold bg-white/20 hover:bg-white/30 backdrop-blur-sm px-3.5 py-2 rounded-xl transition-colors">
                        <span>Mulai Kuis</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="w-32 h-32 sm:w-36 sm:h-36 shrink-0 flex items-center justify-center">
                    <lottie-player
                        src="https://assets2.lottiefiles.com/packages/lf20_5njp3vgg.json"
                        background="transparent"
                        speed="1"
                        style="width: 100%; height: 100%;"
                        loop
                        autoplay>
                    </lottie-player>
                </div>
            </div>

            {{-- Daily Tips Carousel Card --}}
            <div
                x-data="{
                    tips: @js($dailyTips->map(fn($t) => ['text' => $t->tip_text, 'label' => $t->category_label])->values()),
                    current: 0,
                    init() {
                        if (this.tips.length > 1) {
                            setInterval(() => { this.next(); }, 6000);
                        }
                    },
                    next() {
                        if (this.tips.length) this.current = (this.current + 1) % this.tips.length;
                    },
                    prev() {
                        if (this.tips.length) this.current = (this.current - 1 + this.tips.length) % this.tips.length;
                    }
                }"
                class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 flex flex-col justify-between shadow-sm"
            >
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/15 text-amber-500 flex items-center justify-center">
                            <i data-lucide="lightbulb" class="w-4 h-4"></i>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tips Harian</span>
                    </div>
                    <div class="flex items-center gap-1.5" x-show="tips.length > 1">
                        <button @click="prev()" type="button" class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-emerald-500 hover:text-white flex items-center justify-center transition-colors">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button @click="next()" type="button" class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-emerald-500 hover:text-white flex items-center justify-center transition-colors">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="my-3 min-h-[60px] flex items-center">
                    <template x-if="tips.length > 0">
                        <div class="space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-teal-50 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300" x-text="tips[current].label"></span>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 leading-relaxed" x-text="tips[current].text"></p>
                        </div>
                    </template>
                    <template x-if="tips.length === 0">
                        <p class="text-sm text-slate-500 dark:text-slate-400">Jaga hidrasi dan istirahat cukup setiap hari.</p>
                    </template>
                </div>

                <div class="flex items-center gap-1.5" x-show="tips.length > 1">
                    <template x-for="(tip, idx) in tips" :key="idx">
                        <button @click="current = idx" type="button"
                            class="h-1.5 rounded-full transition-all duration-300"
                            :class="current === idx ? 'w-6 bg-emerald-500' : 'w-1.5 bg-slate-200 dark:bg-slate-700'">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- Bento Grid Kategori Kesehatan --}}
    <section class="space-y-5">
        <div class="flex items-end justify-between" data-aos="fade-up">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Kategori Kesehatan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih topik yang ingin Anda pelajari secara cepat.</p>
            </div>
            <a href="{{ route('educations.index') }}" class="text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:underline inline-flex items-center gap-1">
                <span>Semua</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $index => $category)
                <a href="{{ route('educations.index', ['category' => $category->slug]) }}"
                   data-aos="fade-up"
                   data-aos-delay="{{ $index * 50 }}"
                   class="group rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-5 flex flex-col justify-between gap-4 hover:-translate-y-1 hover:shadow-lg hover:border-emerald-400/60 dark:hover:border-emerald-500/50 transition-all duration-300">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110"
                         style="background-color: {{ $category->color_hex }}20; color: {{ $category->color_hex }};">
                        <i data-lucide="{{ $category->icon }}" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">{{ $category->name }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $category->educations_count }} materi</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Materi Unggulan --}}
    <section class="space-y-5">
        <div class="flex items-end justify-between" data-aos="fade-up">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Materi Unggulan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ringkas, visual, dan siap diterapkan dalam hitungan menit.</p>
            </div>
            <a href="{{ route('educations.index') }}" class="text-sm font-bold text-emerald-600 dark:text-emerald-400 hover:underline inline-flex items-center gap-1">
                <span>Lihat Katalog</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredEducations as $index => $edu)
                <article data-aos="fade-up" data-aos-delay="{{ $index * 70 }}"
                         class="group rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden flex flex-col justify-between hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <div>
                        {{-- Thumbnail / Fallback Gradient --}}
                        <div class="h-40 relative overflow-hidden flex items-center justify-center"
                             style="background: linear-gradient(135deg, {{ $edu->category->color_hex ?? '#10B981' }}25, {{ $edu->category->color_hex ?? '#10B981' }}08);">
                            @if($edu->image_path)
                                <img src="{{ asset('uploads/educations/' . $edu->image_path) }}" alt="{{ $edu->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-16 h-16 rounded-3xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-300"
                                     style="background-color: {{ $edu->category->color_hex ?? '#10B981' }}20; color: {{ $edu->category->color_hex ?? '#10B981' }};">
                                    <i data-lucide="{{ $edu->category->icon ?? 'heart-pulse' }}" class="w-8 h-8"></i>
                                </div>
                            @endif

                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-xs font-bold backdrop-blur-md bg-white/85 dark:bg-slate-900/80 text-slate-800 dark:text-slate-100 shadow-sm">
                                {{ $edu->category->name ?? 'Kesehatan' }}
                            </span>
                            <span class="absolute top-3.5 right-3.5 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold backdrop-blur-md bg-slate-900/70 text-white">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                {{ $edu->read_time }} mnt
                            </span>
                        </div>

                        <div class="p-6 space-y-2.5">
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white leading-snug group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                {{ $edu->title }}
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                {{ $edu->short_summary }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            {{ number_format($edu->views) }} dibaca
                        </span>
                        <a href="{{ route('educations.show', $edu->slug) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-bold hover:bg-emerald-500 hover:text-white dark:hover:bg-emerald-500 dark:hover:text-white transition-colors">
                            <span>Baca Poin</span>
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Preview Mitos vs Fakta + Darurat Banner --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div data-aos="fade-up" class="lg:col-span-8 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 space-y-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Sekilas Mitos vs Fakta</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Jangan mudah percaya kabar kesehatan yang belum tentu benar.</p>
                </div>
                <a href="{{ route('myth-facts.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600 transition-colors">
                    <span>Main Kuis</span>
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($mythFacts as $mf)
                    <div class="rounded-2xl p-4 bg-slate-50 dark:bg-slate-800/70 border border-slate-200/60 dark:border-slate-700/60 flex flex-col justify-between gap-3">
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-relaxed">"{{ $mf->statement }}"</p>
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $mf->is_fact ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' }}">
                                {{ $mf->is_fact ? 'FAKTA' : 'MITOS' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="100" class="lg:col-span-4 rounded-3xl bg-gradient-to-br from-rose-500 to-red-600 text-white p-6 sm:p-8 flex flex-col justify-between shadow-lg shadow-rose-500/20">
            <div class="space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-xs font-bold">
                    <i data-lucide="siren" class="w-3.5 h-3.5"></i>
                    Siaga Darurat
                </span>
                <h2 class="text-2xl font-extrabold leading-snug">Butuh Bantuan Medis Segera?</h2>
                <p class="text-sm text-rose-100">Akses cepat nomor darurat resmi Indonesia (112, 118/119) dan panduan P3K.</p>
            </div>
            <a href="{{ route('emergency.index') }}" class="mt-6 inline-flex items-center justify-center gap-2 w-full py-3 rounded-2xl bg-white text-rose-600 font-extrabold text-sm hover:bg-rose-50 transition-colors shadow-sm">
                <i data-lucide="phone-call" class="w-4 h-4"></i>
                <span>Buka Kontak Darurat</span>
            </a>
        </div>
    </section>

</div>
@endsection
