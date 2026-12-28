@extends('layouts.app')

@section('title', 'Kuis Mitos vs Fakta Kesehatan — SehatKita')

@section('content')
<div
    x-data="{
        questions: @js($mythFacts),
        currentIndex: 0,
        score: 0,
        answered: false,
        selectedIsFact: null,
        finished: false,
        get currentQuestion() {
            return this.questions[this.currentIndex] || null;
        },
        get isCorrect() {
            return this.currentQuestion && this.selectedIsFact === Boolean(this.currentQuestion.is_fact);
        },
        get progressPercent() {
            if (!this.questions.length) return 0;
            const step = this.finished ? this.questions.length : this.currentIndex + (this.answered ? 1 : 0);
            return Math.round((step / this.questions.length) * 100);
        },
        choose(val) {
            if (this.answered || !this.currentQuestion) return;
            this.selectedIsFact = val;
            this.answered = true;
            if (this.isCorrect) this.score++;
        },
        next() {
            if (this.currentIndex + 1 < this.questions.length) {
                this.currentIndex++;
                this.answered = false;
                this.selectedIsFact = null;
            } else {
                this.finished = true;
            }
        },
        restart() {
            this.currentIndex = 0;
            this.score = 0;
            this.answered = false;
            this.selectedIsFact = null;
            this.finished = false;
        }
    }"
    class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8"
>
    {{-- Header --}}
    <div data-aos="fade-up" class="text-center space-y-2">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
            Arena Edukasi Interaktif
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Kuis Mitos vs Fakta</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Uji seberapa akurat pengetahuan kesehatanmu dengan flashcard cepat.</p>
    </div>

    <template x-if="questions.length > 0 && !finished">
        <div class="space-y-6">
            {{-- Progress Bar & Score --}}
            <div class="rounded-2xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-4 flex items-center justify-between gap-4 shadow-sm">
                <div class="flex-1 space-y-1.5">
                    <div class="flex justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                        <span x-text="`Soal ${currentIndex + 1} dari ${questions.length}`"></span>
                        <span x-text="`${progressPercent}%`"></span>
                    </div>
                    <div class="h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-300" :style="`width: ${progressPercent}%`"></div>
                    </div>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-extrabold shrink-0">
                    Skor: <span x-text="score"></span>
                </div>
            </div>

            {{-- Flashcard --}}
            <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-7 sm:p-10 shadow-sm space-y-7">
                <div class="space-y-3 text-center">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Pernyataan Kesehatan</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white leading-snug" x-text="`&ldquo;${currentQuestion.statement}&rdquo;`"></h2>
                </div>

                {{-- Choice Buttons --}}
                <div class="grid grid-cols-2 gap-4" x-show="!answered">
                    <button type="button" @click="choose(false)"
                            class="py-4 px-5 rounded-2xl border-2 border-rose-200 dark:border-rose-500/30 bg-rose-50/70 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300 font-extrabold text-base hover:bg-rose-500 hover:text-white hover:border-rose-500 transition-all duration-200 flex items-center justify-center gap-2">
                        <i data-lucide="x-circle" class="w-5 h-5"></i>
                        <span>MITOS</span>
                    </button>
                    <button type="button" @click="choose(true)"
                            class="py-4 px-5 rounded-2xl border-2 border-emerald-200 dark:border-emerald-500/30 bg-emerald-50/70 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 font-extrabold text-base hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all duration-200 flex items-center justify-center gap-2">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        <span>FAKTA</span>
                    </button>
                </div>

                {{-- Feedback Box --}}
                <div
                    x-show="answered"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="rounded-2xl p-5 border space-y-3"
                    :class="isCorrect
                        ? 'bg-emerald-50 dark:bg-emerald-500/10 border-emerald-300 dark:border-emerald-500/30'
                        : 'bg-rose-50 dark:bg-rose-500/10 border-rose-300 dark:border-rose-500/30'"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 font-extrabold text-sm"
                             :class="isCorrect ? 'text-emerald-700 dark:text-emerald-300' : 'text-rose-700 dark:text-rose-300'">
                            <span x-show="isCorrect" class="inline-flex items-center gap-1.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Jawaban Tepat!
                            </span>
                            <span x-show="!isCorrect" class="inline-flex items-center gap-1.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                Kurang Tepat!
                            </span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold"
                              :class="currentQuestion.is_fact ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white'"
                              x-text="currentQuestion.is_fact ? 'INI FAKTA' : 'INI MITOS'"></span>
                    </div>

                    <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed" x-text="currentQuestion.explanation"></p>

                    <button type="button" @click="next()"
                            class="w-full py-3 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-extrabold text-sm hover:opacity-90 transition-opacity">
                        <span x-text="currentIndex + 1 < questions.length ? 'Pertanyaan Berikutnya →' : 'Lihat Hasil Akhir →'"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Score Summary --}}
    <template x-if="finished">
        <div
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-8 sm:p-10 text-center space-y-5 shadow-sm"
        >
            <div class="w-20 h-20 rounded-3xl bg-emerald-500/15 text-emerald-500 flex items-center justify-center mx-auto">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Kuis Selesai!</h2>
            <p class="text-4xl font-extrabold text-emerald-500" x-text="`${score} / ${questions.length}`"></p>
            <p class="text-sm text-slate-600 dark:text-slate-300" x-text="`Akurasi jawaban benar Anda: ${Math.round((score / questions.length) * 100)}%`"></p>

            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <button type="button" @click="restart()" class="px-6 py-3 rounded-2xl bg-emerald-500 text-white font-bold text-sm hover:bg-emerald-600 transition-colors shadow-md shadow-emerald-500/20">
                    Main Lagi
                </button>
                <a href="{{ route('educations.index') }}" class="px-6 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-sm hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                    Baca Materi Edukasi
                </a>
            </div>
        </div>
    </template>

    <template x-if="questions.length === 0">
        <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-10 text-center text-sm text-slate-500">
            Belum ada soal Mitos vs Fakta yang aktif saat ini.
        </div>
    </template>
</div>
@endsection
