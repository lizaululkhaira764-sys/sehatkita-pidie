@extends('layouts.app')

@section('title', 'Pusat Alat Cek Kesehatan — SehatKita')

@section('content')
<div
    x-data="{
        tab: 'bmi',
        // BMI State
        height: 168,
        weight: 62,
        get bmi() {
            const h = this.height / 100;
            return h > 0 ? +(this.weight / (h * h)).toFixed(1) : 0;
        },
        get bmiStatus() {
            if (this.bmi < 18.5) return { label: 'Berat Badan Kurang', color: 'text-sky-500', bg: 'bg-sky-500', badge: 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300', tip: 'Tingkatkan asupan nutrisi padat kalori dan protein seimbang.' };
            if (this.bmi < 25) return { label: 'Berat Badan Ideal', color: 'text-emerald-500', bg: 'bg-emerald-500', badge: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300', tip: 'Pertahankan pola makan gizi seimbang dan aktivitas fisik rutin.' };
            if (this.bmi < 30) return { label: 'Berat Badan Berlebih', color: 'text-amber-500', bg: 'bg-amber-500', badge: 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300', tip: 'Kurangi gula/lemak berlebih dan tambah olahraga kardio ringan.' };
            return { label: 'Obesitas', color: 'text-rose-500', bg: 'bg-rose-500', badge: 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300', tip: 'Konsultasikan program penurunan berat badan bertahap dengan tenaga medis.' };
        },
        get bmiPosition() {
            const clamped = Math.min(Math.max(this.bmi, 12), 40);
            return ((clamped - 12) / (40 - 12)) * 100;
        },

        // Hydration State
        waterWeight: 60,
        waterActivity: 0,
        get dailyWaterLiters() {
            return +((this.waterWeight * 0.033) + this.waterActivity).toFixed(2);
        },
        get dailyGlasses() {
            return Math.ceil((this.dailyWaterLiters * 1000) / 250);
        },
        get waterFillPercent() {
            return Math.min(Math.round((this.dailyWaterLiters / 4.5) * 100), 100);
        },

        // BMR / TDEE State
        gender: 'male',
        age: 26,
        calHeight: 170,
        calWeight: 65,
        activityFactor: 1.55,
        get bmr() {
            const base = (10 * this.calWeight) + (6.25 * this.calHeight) - (5 * this.age);
            return Math.round(this.gender === 'male' ? base + 5 : base - 161);
        },
        get tdee() {
            return Math.round(this.bmr * this.activityFactor);
        }
    }"
    class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8"
>
    {{-- Header --}}
    <div data-aos="fade-up" class="text-center space-y-2">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
            <i data-lucide="activity" class="w-3.5 h-3.5"></i>
            Alat Cek Kesehatan Instan
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Pusat Kalkulator Kesehatan</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto">Hitung indeks massa tubuh, kebutuhan cairan, dan kalori harian secara cepat langsung di perangkat Anda.</p>
    </div>

    {{-- Tab Switcher --}}
    <div data-aos="fade-up" data-aos-delay="60" class="flex flex-wrap justify-center gap-2 p-2 rounded-2xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 max-w-xl mx-auto shadow-sm">
        <button @click="tab = 'bmi'" type="button"
                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200"
                :class="tab === 'bmi' ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/20' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'">
            <i data-lucide="scale" class="w-4 h-4"></i>
            <span>BMI</span>
        </button>
        <button @click="tab = 'water'" type="button"
                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200"
                :class="tab === 'water' ? 'bg-gradient-to-r from-sky-500 to-cyan-600 text-white shadow-md shadow-sky-500/20' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'">
            <i data-lucide="droplets" class="w-4 h-4"></i>
            <span>Hidrasi</span>
        </button>
        <button @click="tab = 'calories'" type="button"
                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200"
                :class="tab === 'calories' ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/20' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'">
            <i data-lucide="flame" class="w-4 h-4"></i>
            <span>Kalori (BMR)</span>
        </button>
    </div>

    {{-- TAB 1: KALKULATOR BMI --}}
    <div x-show="tab === 'bmi'" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <div class="md:col-span-7 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 space-y-6 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Masukkan Data Tubuh</h2>

            {{-- Height Slider --}}
            <div class="space-y-2">
                <div class="flex justify-between text-sm font-bold">
                    <label class="text-slate-600 dark:text-slate-300">Tinggi Badan</label>
                    <span class="text-emerald-600 dark:text-emerald-400" x-text="height + ' cm'"></span>
                </div>
                <input type="range" min="120" max="210" x-model.number="height" class="w-full accent-emerald-500 cursor-pointer">
            </div>

            {{-- Weight Slider --}}
            <div class="space-y-2">
                <div class="flex justify-between text-sm font-bold">
                    <label class="text-slate-600 dark:text-slate-300">Berat Badan</label>
                    <span class="text-emerald-600 dark:text-emerald-400" x-text="weight + ' kg'"></span>
                </div>
                <input type="range" min="30" max="150" x-model.number="weight" class="w-full accent-emerald-500 cursor-pointer">
            </div>

            {{-- Color Bar Indicator --}}
            <div class="pt-4 space-y-2">
                <div class="relative h-4 rounded-full overflow-hidden flex bg-slate-100 dark:bg-slate-800">
                    <div class="w-[23%] bg-sky-400"></div>
                    <div class="w-[23%] bg-emerald-500"></div>
                    <div class="w-[18%] bg-amber-400"></div>
                    <div class="w-[36%] bg-rose-500"></div>
                </div>
                <div class="relative h-4">
                    <div class="absolute -top-5 -translate-x-1/2 transition-all duration-300" :style="`left: ${bmiPosition}%`">
                        <div class="w-4 h-4 rounded-full bg-white border-4 border-slate-900 dark:border-white shadow"></div>
                    </div>
                </div>
                <div class="flex justify-between text-[11px] font-semibold text-slate-400">
                    <span>Kurus (&lt;18.5)</span>
                    <span>Ideal (18.5–24.9)</span>
                    <span>Gemuk (25–29.9)</span>
                    <span>Obesitas (30+)</span>
                </div>
            </div>
        </div>

        <div class="md:col-span-5 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 flex flex-col justify-between shadow-sm">
            <div class="space-y-4">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Hasil Skor BMI</span>
                <div class="text-5xl font-extrabold tracking-tight" :class="bmiStatus.color" x-text="bmi"></div>
                <span class="inline-block px-3.5 py-1 rounded-full text-xs font-extrabold" :class="bmiStatus.badge" x-text="bmiStatus.label"></span>
            </div>
            <p class="mt-6 text-sm text-slate-600 dark:text-slate-300 leading-relaxed bg-slate-50 dark:bg-slate-800/70 p-4 rounded-2xl" x-text="bmiStatus.tip"></p>
        </div>
    </div>

    {{-- TAB 2: KALKULATOR HIDRASI --}}
    <div x-show="tab === 'water'" x-cloak x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <div class="md:col-span-7 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 space-y-6 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Kebutuhan Cairan Harian</h2>

            <div class="space-y-2">
                <div class="flex justify-between text-sm font-bold">
                    <label class="text-slate-600 dark:text-slate-300">Berat Badan</label>
                    <span class="text-sky-600 dark:text-sky-400" x-text="waterWeight + ' kg'"></span>
                </div>
                <input type="range" min="30" max="150" x-model.number="waterWeight" class="w-full accent-sky-500 cursor-pointer">
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-600 dark:text-slate-300 block">Tingkat Aktivitas Fisik</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="waterActivity = 0"
                            class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all"
                            :class="waterActivity === 0 ? 'bg-sky-500 text-white border-sky-500' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                        Ringan
                    </button>
                    <button type="button" @click="waterActivity = 0.4"
                            class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all"
                            :class="waterActivity === 0.4 ? 'bg-sky-500 text-white border-sky-500' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                        Sedang (+400ml)
                    </button>
                    <button type="button" @click="waterActivity = 0.8"
                            class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all"
                            :class="waterActivity === 0.8 ? 'bg-sky-500 text-white border-sky-500' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                        Berat (+800ml)
                    </button>
                </div>
            </div>
        </div>

        <div class="md:col-span-5 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 flex items-center justify-between gap-6 shadow-sm">
            <div class="space-y-3">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Target Minum</span>
                <div class="text-4xl font-extrabold text-sky-500" x-text="dailyWaterLiters + ' L'"></div>
                <p class="text-sm font-bold text-slate-700 dark:text-slate-200" x-text="`≈ ${dailyGlasses} gelas (250 ml)`"></p>
                <p class="text-xs text-slate-500 dark:text-slate-400">Minum bertahap sepanjang hari untuk menjaga konsentrasi.</p>
            </div>

            {{-- Animated Water Glass Visual --}}
            <div class="w-20 h-36 rounded-b-3xl rounded-t-lg border-4 border-sky-400/70 dark:border-sky-500/60 bg-slate-100 dark:bg-slate-800 relative overflow-hidden shrink-0">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-sky-500 to-cyan-400 transition-all duration-500 ease-out"
                     :style="`height: ${waterFillPercent}%`"></div>
            </div>
        </div>
    </div>

    {{-- TAB 3: KALKULATOR KALORI HARIAN (BMR/TDEE) --}}
    <div x-show="tab === 'calories'" x-cloak x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         class="grid grid-cols-1 md:grid-cols-12 gap-6">
        <div class="md:col-span-7 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 space-y-5 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Parameter Metabolisme (BMR & TDEE)</h2>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" @click="gender = 'male'"
                        class="py-2.5 rounded-xl text-xs font-bold border transition-all"
                        :class="gender === 'male' ? 'bg-amber-500 text-white border-amber-500' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                    Laki-laki
                </button>
                <button type="button" @click="gender = 'female'"
                        class="py-2.5 rounded-xl text-xs font-bold border transition-all"
                        :class="gender === 'female' ? 'bg-amber-500 text-white border-amber-500' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300'">
                    Perempuan
                </button>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Usia (thn)</label>
                    <input type="number" min="10" max="100" x-model.number="age" class="mt-1 w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Tinggi (cm)</label>
                    <input type="number" min="100" max="220" x-model.number="calHeight" class="mt-1 w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Berat (kg)</label>
                    <input type="number" min="30" max="200" x-model.number="calWeight" class="mt-1 w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-bold">
                </div>
            </div>

            <div>
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Aktivitas Mingguan</label>
                <select x-model.number="activityFactor" class="mt-1 w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-semibold">
                    <option value="1.2">Jarang Olahraga (Sedentari)</option>
                    <option value="1.375">Olahraga Ringan (1–3 hari/minggu)</option>
                    <option value="1.55">Olahraga Sedang (3–5 hari/minggu)</option>
                    <option value="1.725">Olahraga Berat (6–7 hari/minggu)</option>
                </select>
            </div>
        </div>

        <div class="md:col-span-5 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 flex flex-col justify-between space-y-4 shadow-sm">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Kebutuhan Kalori Harian (TDEE)</span>
                <div class="text-4xl font-extrabold text-amber-500 mt-1" x-text="tdee + ' kkal'"></div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1" x-text="`Metabolisme basal (BMR): ${bmr} kkal/hari`"></p>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <div class="rounded-2xl p-3.5 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200/60 dark:border-emerald-500/20">
                    <span class="text-[11px] font-bold text-emerald-700 dark:text-emerald-300 block">Defisit Ringan</span>
                    <span class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400" x-text="Math.max(tdee - 400, 1200) + ' kkal'"></span>
                </div>
                <div class="rounded-2xl p-3.5 bg-amber-50 dark:bg-amber-500/10 border border-amber-200/60 dark:border-amber-500/20">
                    <span class="text-[11px] font-bold text-amber-700 dark:text-amber-300 block">Surplus Massa</span>
                    <span class="text-lg font-extrabold text-amber-600 dark:text-amber-400" x-text="(tdee + 300) + ' kkal'"></span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
