@extends('layouts.admin')

@section('title', 'Dashboard Admin — SehatKita')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-6">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @php
            $stats = [
                ['label' => 'Total Kategori', 'value' => $totalCategories, 'icon' => 'folder-kanban', 'color' => 'emerald'],
                ['label' => 'Materi Edukasi', 'value' => $totalEducations, 'icon' => 'book-open', 'color' => 'teal'],
                ['label' => 'Total Views', 'value' => number_format($totalViews), 'icon' => 'eye', 'color' => 'sky'],
                ['label' => 'Kuis Mitos/Fakta', 'value' => $totalMyths, 'icon' => 'sparkles', 'color' => 'violet'],
                ['label' => 'Tips Harian', 'value' => $totalTips, 'icon' => 'lightbulb', 'color' => 'amber'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-5 shadow-sm flex items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</span>
                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $stat['value'] }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-{{ $stat['color'] }}-500/15 text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400 flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5"></i>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Chart + Recent Educations --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Distribusi Materi per Kategori</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Jumlah materi edukasi yang tersedia di setiap topik.</p>
                </div>
            </div>
            <div class="h-72">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Materi Terbaru</h2>
                <a href="{{ route('admin.educations.index') }}" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:underline">Kelola Semua →</a>
            </div>

            <div class="space-y-3">
                @forelse($recentEducations as $edu)
                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/60 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $edu->title }}</p>
                            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                                {{ $edu->category->name ?? 'Umum' }} • {{ number_format($edu->views) }} views
                            </span>
                        </div>
                        <a href="{{ route('admin.educations.edit', $edu) }}" class="px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 hover:border-emerald-400 shrink-0">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada materi edukasi.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('categoryChart');
        if (!ctx) return;

        const data = @json($categoriesChart);
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#CBD5E1' : '#475569';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.2)';

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(c => c.name),
                datasets: [{
                    label: 'Jumlah Materi',
                    data: data.map(c => c.educations_count),
                    backgroundColor: data.map(c => c.color_hex || '#10B981'),
                    borderRadius: 10,
                    barThickness: 34,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: textColor },
                        grid: { color: gridColor }
                    },
                    x: {
                        ticks: { color: textColor },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
