@extends('layouts.admin')
@section('title', 'Struktur Organisasi & Pejabat PPID')
@section('breadcrumb', 'Admin PPID / Konten Website / Struktur')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.content.structures.store') }}" enctype="multipart/form-data" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Tambah Pejabat PPID</h2>
            <div>
                <label class="form-label">Nama Lengkap Pejabat *</label>
                <input name="name" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Jabatan dalam PPID *</label>
                <input name="position" type="text" required placeholder="Contoh: Atasan PPID / PPID Pelaksana" class="form-control">
            </div>
            <div>
                <label class="form-label">Bidang / Unit</label>
                <input name="division" type="text" placeholder="Contoh: Kepaniteraan / Kesekretariatan" class="form-control">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">NIP</label>
                    <input name="nip" type="text" class="form-control">
                </div>
                <div>
                    <label class="form-label">Urutan</label>
                    <input name="sort_order" type="number" value="11" min="0" class="form-control">
                </div>
            </div>
            <div>
                <label class="form-label">Foto Resmi (JPG/PNG/WebP, Maks 2 MB)</label>
                <input name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            </div>
            <button type="submit" class="btn-primary w-full">Tambah Pejabat</button>
        </form>
    </div>

    <div class="lg:col-span-8">
        <div class="card-institutional overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-heading text-base font-bold text-navy-900">Daftar Pimpinan &amp; Pejabat (Edit &amp; Ganti Foto)</h2>
                <p class="text-xs text-slate-500">Klik tombol Edit untuk mengganti foto resmi, nama, jabatan, atau urutan tampil.</p>
            </div>
            <div class="divide-y divide-slate-200 bg-white">
                @foreach ($officials as $person)
                    <div class="p-4 sm:px-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                @if ($person->photo_path)
                                    <img src="{{ asset('storage/' . $person->photo_path) }}" alt="{{ $person->name }}" class="h-12 w-12 rounded-full border border-slate-200 object-cover object-top">
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-royal-50 text-xs font-bold text-royal-600">
                                        #{{ $person->sort_order }}
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-navy-900">{{ $person->name }}</p>
                                    <p class="text-xs font-medium text-royal-600">{{ $person->position }}</p>
                                    <p class="text-[11px] text-slate-500">Urutan #{{ $person->sort_order }} @if($person->division) &bull; {{ $person->division }} @endif</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="document.getElementById('edit-struct-{{ $person->id }}').classList.toggle('hidden')" class="btn-outline py-1.5 text-xs">Edit / Ganti Foto</button>
                                <form method="POST" action="{{ route('admin.content.structures.destroy', $person) }}" onsubmit="return confirm('Hapus data pejabat {{ $person->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger py-1.5 text-xs">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form id="edit-struct-{{ $person->id }}" method="POST" action="{{ route('admin.content.structures.update', $person) }}" enctype="multipart/form-data" class="mt-4 hidden rounded border border-slate-200 bg-surface-50 p-4">
                            @csrf @method('PUT')
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="form-label text-xs">Nama Lengkap *</label>
                                    <input name="name" type="text" value="{{ $person->name }}" required class="form-control py-2 text-xs">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Jabatan *</label>
                                    <input name="position" type="text" value="{{ $person->position }}" required class="form-control py-2 text-xs">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Bidang / Unit</label>
                                    <input name="division" type="text" value="{{ $person->division }}" class="form-control py-2 text-xs">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="form-label text-xs">NIP</label>
                                        <input name="nip" type="text" value="{{ $person->nip }}" class="form-control py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="form-label text-xs">Urutan</label>
                                        <input name="sort_order" type="number" value="{{ $person->sort_order }}" min="0" class="form-control py-2 text-xs">
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="form-label text-xs">Unggah Foto Baru (JPG/PNG/WebP, Maks 3 MB — menggantikan foto lama)</label>
                                    <input name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control py-2 text-xs">
                                </div>
                            </div>
                            <div class="mt-3 flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('edit-struct-{{ $person->id }}').classList.add('hidden')" class="btn-outline py-1.5 text-xs">Batal</button>
                                <button type="submit" class="btn-primary py-1.5 text-xs">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
