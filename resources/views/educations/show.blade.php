@extends('layouts.app')

@section('title', $education->title . ' — SehatKita')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center justify-between gap-4" data-aos="fade-down">
        <a href="{{ route('educations.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Katalog</span>
        </a>

        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span class="inline-flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> {{ $education->read_time }} menit</span>
            <span>•</span>
            <span class="inline-flex items-center gap-1"><i data-lucide="eye" class="w-3.5 h-3.5"></i> {{ number_format($education->views) }}</span>
        </div>
    </div>

    {{-- Infographic Header Card --}}
    <section
        data-aos="fade-up"
        x-data="{
            slug: @js($education->slug),
            bookmarked: false,
            init() {
                const list = JSON.parse(localStorage.getItem('sehat_bookmarks') || '[]');
                this.bookmarked = list.includes(this.slug);
            },
            toggleBookmark() {
                let list = JSON.parse(localStorage.getItem('sehat_bookmarks') || '[]');
                if (this.bookmarked) {
                    list = list.filter(s => s !== this.slug);
                    this.bookmarked = false;
                } else {
                    list.push(this.slug);
                    this.bookmarked = true;
                }
                localStorage.setItem('sehat_bookmarks', JSON.stringify(list));
            }
        }"
        class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm"
    >
        {{-- Visual Banner / Image --}}
        <div class="h-56 sm:h-72 relative flex items-center justify-center overflow-hidden"
             style="background: linear-gradient(135deg, {{ $education->category->color_hex ?? '#10B981' }}30, {{ $education->category->color_hex ?? '#10B981' }}0A);">
            @if($education->image_path)
                <img src="{{ asset('uploads/educations/' . $education->image_path) }}" alt="{{ $education->title }}" class="w-full h-full object-cover">
            @else
                <div class="flex flex-col items-center gap-3 text-center px-4">
                    <div class="w-24 h-24 rounded-3xl flex items-center justify-center shadow-lg"
                         style="background-color: {{ $education->category->color_hex ?? '#10B981' }}25; color: {{ $education->category->color_hex ?? '#10B981' }};">
                        <i data-lucide="{{ $education->category->icon ?? 'heart-pulse' }}" class="w-12 h-12"></i>
                    </div>
                    <span class="text-xs font-extrabold uppercase tracking-widest opacity-70" style="color: {{ $education->category->color_hex ?? '#10B981' }};">
                        Infografis Ringkas • {{ $education->category->name ?? 'Kesehatan' }}
                    </span>
                </div>
            @endif
        </div>

        <div class="p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold"
                      style="background-color: {{ $education->category->color_hex ?? '#10B981' }}20; color: {{ $education->category->color_hex ?? '#10B981' }};">
                    <i data-lucide="{{ $education->category->icon ?? 'tag' }}" class="w-3.5 h-3.5"></i>
                    {{ $education->category->name ?? 'Kesehatan' }}
                </span>

                {{-- Action Buttons: Bookmark & Share WA --}}
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleBookmark()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border transition-all duration-200"
                        :class="bookmarked
                            ? 'bg-amber-50 border-amber-300 text-amber-700 dark:bg-amber-500/15 dark:border-amber-500/40 dark:text-amber-300'
                            : 'bg-slate-50 border-slate-200 text-slate-600 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 hover:border-emerald-400'"
                    >
                        <i data-lucide="bookmark" class="w-3.5 h-3.5" :class="bookmarked ? 'fill-current' : ''"></i>
                        <span x-text="bookmarked ? 'Tersimpan' : 'Simpan'"></span>
                    </button>

                    @php
                        $waText = urlencode($education->title . ' — ' . url()->current());
                    @endphp
                    <a href="https://wa.me/?text={{ $waText }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-500 text-white hover:bg-emerald-600 transition-colors shadow-sm">
                        <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                        <span>Share WA</span>
                    </a>
                </div>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight">
                {{ $education->title }}
            </h1>

            <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed bg-slate-50 dark:bg-slate-800/60 p-4 rounded-2xl border-l-4 border-emerald-500">
                {{ $education->short_summary }}
            </p>
        </div>
    </section>

    {{-- Key Points Numbered Infographic Cards --}}
    <section class="space-y-4">
        <div class="flex items-center gap-2.5" data-aos="fade-up">
            <div class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <i data-lucide="list-checks" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Poin Penting yang Perlu Diingat</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Langkah ringkas yang langsung bisa Anda terapkan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($education->key_points ?? [] as $idx => $point)
                <div data-aos="fade-up" data-aos-delay="{{ $idx * 80 }}"
                     class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 flex items-start gap-4 hover:border-emerald-400/60 dark:hover:border-emerald-500/50 hover:shadow-md transition-all duration-300">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/20">
                        {{ $idx + 1 }}
                    </div>
                    <p class="text-sm sm:text-base font-semibold text-slate-800 dark:text-slate-100 leading-relaxed pt-1">
                        {{ $point }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Related Educations --}}
    @if($relatedEducations->count() > 0)
        <section class="pt-4 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white" data-aos="fade-up">Materi Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedEducations as $rel)
                    <a href="{{ route('educations.show', $rel->slug) }}"
                       data-aos="fade-up"
                       class="group rounded-2xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-5 hover:-translate-y-1 hover:border-emerald-400/60 transition-all duration-300 flex flex-col justify-between gap-3">
                        <h3 class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors leading-snug">
                            {{ $rel->title }}
                        </h3>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 dark:text-emerald-400">
                            <span>Baca</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
