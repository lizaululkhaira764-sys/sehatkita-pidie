@extends('layouts.app')

@section('title', 'Katalog Edukasi Kesehatan — SehatKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    {{-- Header + Live Search --}}
    <div data-aos="fade-up" class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Perpustakaan Visual</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white mt-1">Katalog Edukasi Kesehatan</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Temukan panduan kesehatan ringkas dalam format poin-poin praktis.</p>
            </div>

            <form
                action="{{ route('educations.index') }}"
                method="GET"
                x-data="{
                    q: @js($search ?? ''),
                    submitSearch() { $el.submit(); }
                }"
                class="w-full md:w-96 relative"
            >
                @if($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    x-model="q"
                    @input.debounce.450ms="submitSearch()"
                    placeholder="Cari topik kesehatan..."
                    class="w-full pl-11 pr-10 py-3 rounded-2xl bg-slate-50 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500 transition-all"
                >
                @if($search)
                    <a href="{{ route('educations.index', $selectedCategory ? ['category' => $selectedCategory] : []) }}"
                       class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- Interactive Category Pills --}}
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <a href="{{ route('educations.index', $search ? ['q' => $search] : []) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold transition-all duration-200
               {{ !$selectedCategory
                    ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/25'
                    : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                <span>Semua</span>
            </a>

            @foreach($categories as $category)
                @php $isActive = $selectedCategory === $category->slug; @endphp
                <a href="{{ route('educations.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold transition-all duration-200
                   {{ $isActive
                        ? 'text-white shadow-md'
                        : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}"
                   @if($isActive) style="background-color: {{ $category->color_hex }};" @endif>
                    <i data-lucide="{{ $category->icon }}" class="w-3.5 h-3.5"></i>
                    <span>{{ $category->name }}</span>
                    <span class="opacity-75">({{ $category->educations_count }})</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Grid Kartu Edukasi --}}
    @if($educations->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($educations as $index => $edu)
                <article data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 60 }}"
                         class="group rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden flex flex-col justify-between hover:-translate-y-1.5 hover:shadow-xl hover:border-emerald-400/50 dark:hover:border-emerald-500/40 transition-all duration-300">
                    <div>
                        <div class="h-44 relative overflow-hidden flex items-center justify-center"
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
                                {{ $edu->category->name ?? 'Umum' }}
                            </span>
                            <span class="absolute top-3.5 right-3.5 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold backdrop-blur-md bg-slate-900/70 text-white">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                {{ $edu->read_time }} mnt
                            </span>
                        </div>

                        <div class="p-6 space-y-2.5">
                            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white leading-snug group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                {{ $edu->title }}
                            </h2>
                            <p class="text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                {{ $edu->short_summary }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2 flex items-center justify-between border-t border-slate-100 dark:border-slate-800/80 mt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400">
                            <i data-lucide="list-checks" class="w-3.5 h-3.5 text-emerald-500"></i>
                            {{ count($edu->key_points ?? []) }} poin kunci
                        </span>
                        <a href="{{ route('educations.show', $edu->slug) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-bold hover:bg-emerald-500 hover:text-white dark:hover:bg-emerald-500 dark:hover:text-white transition-colors">
                            <span>Buka Infografis</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $educations->links() }}
        </div>
    @else
        <div data-aos="fade-up" class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-12 text-center space-y-3">
            <div class="w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto">
                <i data-lucide="search-x" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Materi tidak ditemukan</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            <a href="{{ route('educations.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600 transition-colors">
                Reset Filter
            </a>
        </div>
    @endif

</div>
@endsection
