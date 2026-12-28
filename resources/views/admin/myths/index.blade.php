@extends('layouts.admin')

@section('title', 'Mitos vs Fakta — Admin SehatKita')
@section('page_title', 'Kuis Mitos vs Fakta')

@section('content')
<div
    x-data="{
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('admin.myth-facts.store') }}',
        form: { statement: '', is_fact: '0', explanation: '', is_active: true },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('admin.myth-facts.store') }}';
            this.form = { statement: '', is_fact: '0', explanation: '', is_active: true };
            this.modalOpen = true;
        },
        openEdit(item) {
            this.isEdit = true;
            this.formAction = '{{ url('admin/myth-facts') }}/' + item.id;
            this.form = {
                statement: item.statement,
                is_fact: item.is_fact ? '1' : '0',
                explanation: item.explanation,
                is_active: Boolean(item.is_active)
            };
            this.modalOpen = true;
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Bank Soal Mitos vs Fakta</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola pernyataan kesehatan untuk kuis interaktif publik.</p>
        </div>
        <button @click="openCreate()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Soal</span>
        </button>
    </div>

    <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Pernyataan & Penjelasan</th>
                        <th class="px-6 py-3.5 font-bold">Jawaban</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($myths as $item)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4 max-w-md space-y-1">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $item->statement }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item->explanation }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $item->is_fact ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' }}">
                                    {{ $item->is_fact ? 'FAKTA' : 'MITOS' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $item->is_active ? 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <button @click="openEdit(@js($item))" type="button" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-500 hover:text-white transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('admin.myth-facts.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus soal ini?')">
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
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada soal Mitos vs Fakta.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $myths->links() }}</div>

    {{-- Modal Create/Edit --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="w-full max-w-lg rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit Soal Kuis' : 'Tambah Soal Kuis'"></h3>
                <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Pernyataan</label>
                    <textarea name="statement" x-model="form.statement" rows="2" required placeholder="Contoh: Minum air es membekukan lemak di perut."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40"></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Klasifikasi</label>
                    <select name="is_fact" x-model="form.is_fact" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                        <option value="0">MITOS</option>
                        <option value="1">FAKTA</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Penjelasan Singkat (1 Kalimat)</label>
                    <textarea name="explanation" x-model="form.explanation" rows="2" required placeholder="Penjelasan medis singkat..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40"></textarea>
                </div>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Aktif di Arena Kuis</span>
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
