@extends('layouts.admin')

@section('title', 'Materi Edukasi — Admin SehatKita')
@section('page_title', 'Materi Edukasi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Daftar Materi Edukasi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola artikel infografis ringkas beserta poin-poin utamanya.</p>
        </div>
        <a href="{{ route('admin.educations.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Materi</span>
        </a>
    </div>

    <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Materi</th>
                        <th class="px-6 py-3.5 font-bold">Kategori</th>
                        <th class="px-6 py-3.5 font-bold">Info</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($educations as $edu)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-2xl overflow-hidden shrink-0 flex items-center justify-center bg-slate-100 dark:bg-slate-800">
                                        @if($edu->image_path)
                                            <img src="{{ asset('uploads/educations/' . $edu->image_path) }}" alt="{{ $edu->title }}" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="{{ $edu->category->icon ?? 'book-open' }}" class="w-5 h-5" style="color: {{ $edu->category->color_hex ?? '#10B981' }};"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 dark:text-white truncate max-w-xs">{{ $edu->title }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-xs">{{ $edu->short_summary }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                      style="background-color: {{ $edu->category->color_hex ?? '#10B981' }}20; color: {{ $edu->category->color_hex ?? '#10B981' }};">
                                    {{ $edu->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-300 space-y-0.5">
                                <div>{{ $edu->read_time }} mnt • {{ count($edu->key_points ?? []) }} poin</div>
                                <div class="text-slate-400">{{ number_format($edu->views) }} views</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($edu->is_featured)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300">Unggulan</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">Reguler</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.educations.edit', $edu) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-500 hover:text-white transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('admin.educations.destroy', $edu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus materi ini?')">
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
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada materi edukasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $educations->links() }}
    </div>
</div>
@endsection
