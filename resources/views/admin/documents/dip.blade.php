@extends('layouts.admin')
@section('title', 'Manajemen Daftar Informasi Publik (DIP)')
@section('breadcrumb', 'Admin PPID / Informasi / DIP')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.dip.store') }}" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Tambah Item DIP</h2>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Nomor DIP *</label>
                    <input name="dip_number" type="text" required placeholder="DIP-007" class="form-control">
                </div>
                <div>
                    <label class="form-label">Tahun *</label>
                    <input name="year" type="number" min="2000" max="2100" value="{{ old('year', now()->year) }}" required class="form-control">
                </div>
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-control">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Jenis Informasi *</label>
                <input name="information_type" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Ringkasan Informasi *</label>
                <textarea name="summary" rows="3" required class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Unit Penanggung Jawab *</label>
                <input name="responsible_unit" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Waktu &amp; Tempat Pembuatan *</label>
                <input name="creation_time_place" type="text" required placeholder="Bandar Lampung, 2026" class="form-control">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Bentuk *</label>
                    <select name="format" required class="form-control">
                        <option value="Tercetak & Elektronik">Tercetak &amp; Elektronik</option>
                        <option value="Elektronik (PDF)">Elektronik (PDF)</option>
                        <option value="Tercetak">Tercetak</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Retensi *</label>
                    <select name="retention_period" required class="form-control">
                        <option value="Selama berlaku">Selama berlaku</option>
                        <option value="1 Tahun">1 Tahun</option>
                        <option value="3 Tahun">3 Tahun</option>
                        <option value="5 Tahun">5 Tahun</option>
                        <option value="Permanen">Permanen</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full">Simpan Item DIP</button>
        </form>
    </div>

    <div class="lg:col-span-8">
        <div class="card-institutional overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-surface-50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-4 py-3">No. DIP</th>
                            <th class="px-4 py-3">Jenis &amp; Ringkasan</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($items as $item)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold text-navy-900">{{ $item->dip_number }}</td>
                                <td class="px-4 py-3">
                                    <p class="text-xs font-semibold text-navy-900">{{ $item->information_type }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->summary }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $item->responsible_unit }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.dip.destroy', $item) }}" onsubmit="return confirm('Hapus item DIP ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
