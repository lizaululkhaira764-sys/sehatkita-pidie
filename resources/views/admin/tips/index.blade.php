@extends('layouts.admin')

@section('title', 'Tips Harian — Admin SehatKita')
@section('page_title', 'Tips Harian')

@section('content')
<div
    x-data="{
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('admin.tips.store') }}',
        form: { tip_text: '', category_label: '', is_active: true },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('admin.tips.store') }}';
            this.form = { tip_text: '', category_label: '', is_active: true };
            this.modalOpen = true;
        },
        openEdit(tip) {
            this.isEdit = true;
            this.formAction = '{{ url('admin/tips') }}/' + tip.id;
            this.form = {
                tip_text: tip.tip_text,
                category_label: tip.category_label,
                is_active: Boolean(tip.is_active)
            };
            this.modalOpen = true;
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Daftar Tips Harian</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola tips kesehatan singkat yang tampil di kartu geser halaman utama.</p>
        </div>
        <button @click="openCreate()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Tips</span>
        </button>
    </div>

    <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Label</th>
                        <th class="px-6 py-3.5 font-bold">Isi Tips Harian</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($tips as $tip)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-teal-50 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300">
                                    {{ $tip->category_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-lg text-slate-800 dark:text-slate-100 font-medium">
                                {{ $tip->tip_text }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $tip->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    {{ $tip->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <button @click="openEdit(@js($tip))" type="button" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-500 hover:text-white transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('admin.tips.destroy', $tip) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tips ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada tips harian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $tips->links() }}</div>

    {{-- Modal Create/Edit --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="w-full max-w-md rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit Tips Harian' : 'Tambah Tips Harian'"></h3>
                <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Label Kategori</label>
                    <input type="text" name="category_label" x-model="form.category_label" required placeholder="Contoh: Hidrasi, Imunitas, Tidur"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Teks Tips Singkat</label>
                    <textarea name="tip_text" x-model="form.tip_text" rows="3" required placeholder="Tulis tips singkat 1 kalimat..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40"></textarea>
                </div>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Tampilkan di Beranda</span>
                </label>

                <div class="pt-2 flex justify-end gap-2">
                    <button @click="modalOpen = false" type="button" class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
