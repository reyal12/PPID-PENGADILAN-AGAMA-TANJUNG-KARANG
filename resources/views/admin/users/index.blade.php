@extends('layouts.admin')
@section('title', 'Manajemen Pengguna, Role & Audit Log')
@section('breadcrumb', 'Admin PPID / Sistem / Pengguna')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Add User --}}
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.users.store') }}" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Tambah Pengguna Petugas</h2>
            <div>
                <label class="form-label">Nama Lengkap *</label>
                <input name="name" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Email *</label>
                <input name="email" type="email" required class="form-control">
            </div>
            <div>
                <label class="form-label">Telepon</label>
                <input name="phone" type="text" class="form-control">
            </div>
            <div>
                <label class="form-label">Jabatan</label>
                <input name="position" type="text" class="form-control">
            </div>
            <div>
                <label class="form-label">Peran (Role) *</label>
                <select name="role_id" required class="form-control">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Kata Sandi (Min. 10 karakter) *</label>
                <input name="password" type="password" required minlength="10" class="form-control">
            </div>
            <button type="submit" class="btn-primary w-full">Simpan Pengguna</button>
        </form>
    </div>

    {{-- Users Table (Edit + Toggle + Delete) & Role Matrix --}}
    <div class="space-y-6 lg:col-span-8">
        <div class="card-institutional overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-heading text-base font-bold text-navy-900">Daftar Pengguna Sistem (Full CRUD Super Admin)</h2>
                <p class="text-xs text-slate-500">Klik tombol Edit untuk mengubah nama, email, jabatan, peran, atau mereset kata sandi.</p>
            </div>
            <div class="divide-y divide-slate-200 bg-white">
                @foreach ($users as $u)
                    <div class="p-4 sm:px-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-navy-900">{{ $u->name }}</p>
                                    <x-status-badge :status="$u->is_active ? 'active' : 'inactive'" />
                                </div>
                                <p class="text-xs text-slate-500">{{ $u->email }} &bull; <strong class="text-royal-600">{{ $u->role?->name ?? '-' }}</strong> @if($u->position) &bull; {{ $u->position }} @endif</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" onclick="document.getElementById('edit-user-{{ $u->id }}').classList.toggle('hidden')" class="btn-outline py-1.5 text-xs">Edit</button>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-outline py-1.5 text-xs">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $u->email }} secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger py-1.5 text-xs">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Akun aktif Anda</span>
                                @endif
                            </div>
                        </div>

                        {{-- Inline Edit Form --}}
                        <form id="edit-user-{{ $u->id }}" method="POST" action="{{ route('admin.users.update', $u) }}" class="mt-4 hidden rounded border border-slate-200 bg-surface-50 p-4">
                            @csrf @method('PUT')
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="form-label text-xs">Nama Lengkap *</label>
                                    <input name="name" type="text" value="{{ $u->name }}" required class="form-control py-2 text-xs">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Email *</label>
                                    <input name="email" type="email" value="{{ $u->email }}" required class="form-control py-2 text-xs">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Jabatan</label>
                                    <input name="position" type="text" value="{{ $u->position }}" class="form-control py-2 text-xs">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Peran (Role) *</label>
                                    <select name="role_id" required class="form-control py-2 text-xs">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" @selected($u->role_id === $role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="form-label text-xs">Kata Sandi Baru (Kosongkan jika tidak ingin mengubah, min. 10 karakter)</label>
                                    <input name="password" type="password" minlength="10" placeholder="Opsional — isi untuk reset password" class="form-control py-2 text-xs">
                                </div>
                            </div>
                            <div class="mt-3 flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('edit-user-{{ $u->id }}').classList.add('hidden')" class="btn-outline py-1.5 text-xs">Batal</button>
                                <button type="submit" class="btn-primary py-1.5 text-xs">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RBAC Role Permissions --}}
        <div class="card-institutional p-5">
            <h2 class="font-heading text-base font-bold text-navy-900">Matriks Izin Peran (RBAC)</h2>
            <p class="mt-1 text-xs text-slate-500">Super Admin memiliki akses penuh otomatis (All-In) ke seluruh modul sistem.</p>
            <div class="mt-4 space-y-4">
                @foreach ($roles->where('slug', '!=', 'super-admin') as $role)
                    <form method="POST" action="{{ route('admin.users.roles.permissions', $role) }}" class="rounded border border-slate-200 p-4">
                        @csrf @method('PUT')
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-navy-900">{{ $role->name }}</p>
                                <p class="text-xs text-slate-500">{{ $role->description }}</p>
                            </div>
                            <button type="submit" class="btn-outline py-1.5 text-xs">Simpan Izin</button>
                        </div>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($permissions->flatten() as $perm)
                                <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked($role->permissions->contains('id', $perm->id)) class="h-4 w-4 rounded border-slate-300 text-navy-900">
                                    <span>{{ $perm->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </form>
                @endforeach
            </div>
        </div>

        {{-- Audit Log --}}
        <div class="card-institutional overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-heading text-base font-bold text-navy-900">Riwayat Aktivitas (Audit Log Terbaru)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-surface-50 font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-4 py-2.5">Waktu</th>
                            <th class="px-4 py-2.5">Pengguna</th>
                            <th class="px-4 py-2.5">Aksi</th>
                            <th class="px-4 py-2.5">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($auditLogs as $log)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-2.5 text-slate-500">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-semibold text-navy-900">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-royal-600">{{ $log->action }}</td>
                                <td class="px-4 py-2.5 text-slate-700">{{ $log->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
