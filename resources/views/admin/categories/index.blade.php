@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin SehatKita')
@section('page_title', 'Kategori Kesehatan')

@section('content')
<div
    x-data="{
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('admin.categories.store') }}',
        form: { name: '', icon: 'heart-pulse', color_hex: '#10B981' },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('admin.categories.store') }}';
            this.form = { name: '', icon: 'heart-pulse', color_hex: '#10B981' };
            this.modalOpen = true;
        },
        openEdit(cat) {
            this.isEdit = true;
            this.formAction = '{{ url('admin/categories') }}/' + cat.id;
            this.form = { name: cat.name, icon: cat.icon, color_hex: cat.color_hex };
            this.modalOpen = true;
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Daftar Kategori</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola kategori topik kesehatan, ikon Lucide, dan warna aksen.</p>
        </div>
        <button @click="openCreate()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Kategori</th>
                        <th class="px-6 py-3.5 font-bold">Slug</th>
                        <th class="px-6 py-3.5 font-bold">Ikon & Warna</th>
                        <th class="px-6 py-3.5 font-bold">Materi</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-900 dark:text-white">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-xs font-mono text-slate-500 dark:text-slate-400">{{ $category->slug }}</td>
                            <td class="px-6 py-4">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl text-xs font-bold"
                                     style="background-color: {{ $category->color_hex }}20; color: {{ $category->color_hex }};">
                                    <i data-lucide="{{ $category->icon }}" class="w-3.5 h-3.5"></i>
                                    <span>{{ $category->icon }} ({{ $category->color_hex }})</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-600 dark:text-slate-300">{{ $category->educations_count }} materi</td>
                            <td class="px-6 py-4 text-right space-x-1.5">
                                <button @click="openEdit(@js($category))" type="button" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-500 hover:text-white transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini? Semua materi terkait juga akan terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="w-full max-w-md rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Nama Kategori</label>
                    <input type="text" name="name" x-model="form.name" required placeholder="Contoh: Gizi Seimbang"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Nama Ikon Lucide</label>
                    <input type="text" name="icon" x-model="form.icon" required placeholder="utensils, brain, heart-pulse, baby, shield-check, activity"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Warna Aksen (Hex)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" x-model="form.color_hex" class="w-11 h-10 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer bg-transparent">
                        <input type="text" name="color_hex" x-model="form.color_hex" required maxlength="7"
                               class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button @click="modalOpen = false" type="button" class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
