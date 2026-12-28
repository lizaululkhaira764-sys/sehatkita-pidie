@extends('layouts.admin')

@section('title', 'Kelola User — Admin SehatKita')
@section('page_title', 'Kelola User')

@section('content')
<div
    x-data="{
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('admin.users.store') }}',
        form: { name: '', email: '', password: '', role: 'user' },
        openCreate() {
            this.isEdit = false;
            this.formAction = '{{ route('admin.users.store') }}';
            this.form = { name: '', email: '', password: '', role: 'user' };
            this.modalOpen = true;
        },
        openEdit(user) {
            this.isEdit = true;
            this.formAction = '{{ url('admin/users') }}/' + user.id;
            this.form = {
                name: user.name,
                email: user.email,
                password: '',
                role: user.role
            };
            this.modalOpen = true;
        }
    }"
    class="space-y-6"
>
    {{-- Header + Filter --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Daftar Pengguna</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola akun administrator dan pengguna terdaftar SehatKita.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-2">
                @if($role)
                    <input type="hidden" name="role" value="{{ $role }}">
                @endif
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
                           class="pl-10 pr-4 py-2 rounded-xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                    Cari
                </button>
            </form>

            <button @click="openCreate()" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-extrabold shadow-md shadow-emerald-500/20 hover:opacity-95 transition-opacity">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah User</span>
            </button>
        </div>
    </div>

    {{-- Role Filter Pills --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.users.index', $search ? ['q' => $search] : []) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors {{ !$role ? 'bg-emerald-500 text-white' : 'bg-white dark:bg-[#1E293B] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
            Semua
        </a>
        <a href="{{ route('admin.users.index', array_filter(['role' => 'admin', 'q' => $search])) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors {{ $role === 'admin' ? 'bg-emerald-500 text-white' : 'bg-white dark:bg-[#1E293B] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
            Admin
        </a>
        <a href="{{ route('admin.users.index', array_filter(['role' => 'user', 'q' => $search])) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors {{ $role === 'user' ? 'bg-sky-500 text-white' : 'bg-white dark:bg-[#1E293B] text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
            User
        </a>
    </div>

    {{-- Table --}}
    <div class="rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200/80 dark:border-slate-700/70 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Pengguna</th>
                        <th class="px-6 py-3.5 font-bold">Email</th>
                        <th class="px-6 py-3.5 font-bold">Role</th>
                        <th class="px-6 py-3.5 font-bold">Terdaftar</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="font-bold text-slate-900 dark:text-white">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                            <span class="ml-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase {{ $user->role === 'admin' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-400">
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                <button @click="openEdit(@js(['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role]))"
                                        type="button"
                                        class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-emerald-500 hover:text-white transition-colors">
                                    Edit
                                </button>

                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>

    {{-- Modal Create/Edit --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="w-full max-w-md rounded-3xl bg-white dark:bg-[#1E293B] border border-slate-200 dark:border-slate-700 p-6 shadow-2xl space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit User' : 'Tambah User Baru'"></h3>
                <button @click="modalOpen = false" type="button" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Nama Lengkap</label>
                    <input type="text" name="name" x-model="form.name" required placeholder="Nama pengguna"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Email</label>
                    <input type="email" name="email" x-model="form.email" required placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">
                        <span x-text="isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi (Min. 6 karakter)'"></span>
                    </label>
                    <input type="password" name="password" x-model="form.password" :required="!isEdit" placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <p x-show="isEdit" class="text-[11px] text-slate-400">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-600 dark:text-slate-300 block">Role</label>
                    <select name="role" x-model="form.role" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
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
