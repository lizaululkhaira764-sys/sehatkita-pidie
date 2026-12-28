@extends('layouts.app')

@section('title', 'Kontak Darurat & Panduan P3K — SehatKita')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-12">

    {{-- Header --}}
    <div data-aos="fade-up" class="rounded-3xl bg-gradient-to-r from-rose-500 to-red-600 text-white p-7 sm:p-10 shadow-lg shadow-rose-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 text-xs font-bold">
                <i data-lucide="siren" class="w-3.5 h-3.5"></i>
                Layanan Tanggap Darurat Indonesia
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold">Nomor Darurat & Panduan P3K Cepat</h1>
            <p class="text-sm sm:text-base text-rose-100">Hubungi atau salin nomor layanan resmi Indonesia di bawah ini dalam kondisi gawat darurat.</p>
        </div>
        <a href="tel:112" class="inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-white text-rose-600 font-extrabold text-sm hover:bg-rose-50 transition-colors shadow-md shrink-0">
            <i data-lucide="phone-call" class="w-5 h-5"></i>
            <span>Panggil 112 Sekarang</span>
        </a>
    </div>

    {{-- Emergency Contacts Grid --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($contacts as $index => $contact)
            <div
                data-aos="fade-up"
                data-aos-delay="{{ $index * 60 }}"
                x-data="{
                    copied: false,
                    copyNumber(num) {
                        navigator.clipboard.writeText(num);
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                    }
                }"
                class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 flex flex-col justify-between gap-5 hover:-translate-y-1 hover:shadow-lg transition-all duration-300"
            >
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-2xl bg-rose-500/15 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                            <i data-lucide="{{ $contact->icon }}" class="w-6 h-6"></i>
                        </div>
                        <span class="text-2xl font-extrabold text-rose-600 dark:text-rose-400 tracking-tight">{{ $contact->phone_number }}</span>
                    </div>

                    <h2 class="font-extrabold text-slate-900 dark:text-white leading-snug">{{ $contact->name }}</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $contact->description }}</p>
                </div>

                @php
                    $telDigits = preg_replace('/[^0-9]/', '', explode('/', $contact->phone_number)[0]);
                @endphp
                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="tel:{{ $telDigits }}"
                       class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-rose-500 text-white text-xs font-bold hover:bg-rose-600 transition-colors">
                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                        <span>Panggil</span>
                    </a>
                    <button type="button"
                            @click="copyNumber(@js($contact->phone_number))"
                            class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl text-xs font-bold border transition-all"
                            :class="copied
                                ? 'bg-emerald-500 text-white border-emerald-500'
                                : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-emerald-400'">
                        <i data-lucide="copy" class="w-3.5 h-3.5" x-show="!copied"></i>
                        <span x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                    </button>
                </div>
            </div>
        @endforeach
    </section>

    {{-- P3K Quick Guide Accordion --}}
    <section class="space-y-5" x-data="{ activeGuide: 'luka-bakar' }">
        <div data-aos="fade-up">
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Panduan P3K Cepat</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Langkah pertolongan pertama sebelum bantuan medis tiba.</p>
        </div>

        <div class="space-y-3">
            @foreach($firstAidGuides as $index => $guide)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 50 }}"
                     class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
                    <button
                        type="button"
                        @click="activeGuide = activeGuide === '{{ $guide['id'] }}' ? null : '{{ $guide['id'] }}'"
                        class="w-full p-5 sm:p-6 flex items-center justify-between gap-4 text-left hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors"
                    >
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0"
                                 style="background-color: {{ $guide['color'] }}20; color: {{ $guide['color'] }};">
                                <i data-lucide="{{ $guide['icon'] }}" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 dark:text-white">{{ $guide['title'] }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $guide['summary'] }}</p>
                            </div>
                        </div>
                        <i data-lucide="chevron-down"
                           class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-300"
                           :class="activeGuide === '{{ $guide['id'] }}' ? 'rotate-180 text-emerald-500' : ''"></i>
                    </button>

                    <div
                        x-show="activeGuide === '{{ $guide['id'] }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-cloak
                        class="px-5 sm:px-6 pb-6 pt-1 border-t border-slate-100 dark:border-slate-800"
                    >
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-4">
                            @foreach($guide['steps'] as $stepIdx => $step)
                                <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/70 p-4 flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-xl text-xs font-extrabold text-white flex items-center justify-center shrink-0"
                                          style="background-color: {{ $guide['color'] }};">
                                        {{ $stepIdx + 1 }}
                                    </span>
                                    <p class="text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200 leading-relaxed">{{ $step }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
