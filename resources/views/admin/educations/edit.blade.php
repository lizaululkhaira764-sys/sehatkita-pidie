@extends('layouts.admin')

@section('title', 'Edit Materi Edukasi — Admin SehatKita')
@section('page_title', 'Edit Materi Edukasi')

@section('content')
<div
    x-data="{
        points: @js(old('key_points', $education->key_points ?? [''])),
        previewUrl: @js($education->image_path ? asset('uploads/educations/' . $education->image_path) : null),
        addPoint() {
            this.points.push('');
        },
        removePoint(index) {
            if (this.points.length > 1) {
                this.points.splice(index, 1);
            }
        },
        handleFile(event) {
            const file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
    }"
    class="max-w-4xl space-y-6"
>
    <a href="{{ route('admin.educations.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-emerald-500">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Daftar Materi</span>
    </a>

    <form action="{{ route('admin.educations.update', $education) }}" method="POST" enctype="multipart/form-data"
          class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 sm:p-8 shadow-sm space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5 sm:col-span-2">
                <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Judul Materi</label>
                <input type="text" name="title" value="{{ old('title', $education->title) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Kategori</label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $education->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Estimasi Waktu Baca (Menit)</label>
                <input type="number" name="read_time" value="{{ old('read_time', $education->read_time) }}" min="1" max="60" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Ringkasan Singkat (Maks 1–2 Kalimat)</label>
            <textarea name="short_summary" rows="2" required
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">{{ old('short_summary', $education->short_summary) }}</textarea>
        </div>

        {{-- Dynamic Repeater Key Points --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <label class="text-xs font-bold text-slate-600 dark:text-slate-300">Poin-Poin Kunci (Infografis)</label>
                <button type="button" @click="addPoint()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-xs font-bold hover:bg-emerald-500 hover:text-white transition-colors">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Poin</span>
                </button>
            </div>

            <div class="space-y-2.5">
                <template x-for="(point, index) in points" :key="index">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-xs font-extrabold flex items-center justify-center shrink-0" x-text="index + 1"></span>
                        <input type="text" name="key_points[]" x-model="points[index]" required placeholder="Tulis 1 poin ringkas..."
                               class="flex-1 px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                        <button type="button" @click="removePoint(index)" x-show="points.length > 1"
                                class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-rose-500 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-colors shrink-0">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- Upload Image + Preview --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-start">
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Ganti Gambar Ilustrasi (Opsional)</label>
                <input type="file" name="image" accept="image/*" @change="handleFile($event)"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 dark:file:bg-emerald-500/15 dark:file:text-emerald-300 hover:file:bg-emerald-100">
            </div>

            <div x-show="previewUrl" x-cloak class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 h-36 bg-slate-50 dark:bg-slate-800">
                <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover">
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $education->is_featured)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Tampilkan sebagai Materi Unggulan di Beranda</span>
        </label>

        <div class="pt-3 flex justify-end gap-3 border-t border-slate-100 dark:border-slate-800">
            <a href="{{ route('admin.educations.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
                Perbarui Materi
            </button>
        </div>
    </form>
</div>
@endsection
