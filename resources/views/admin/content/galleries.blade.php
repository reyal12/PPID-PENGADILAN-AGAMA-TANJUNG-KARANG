@extends('layouts.admin')
@section('title', 'Dokumentasi & Penghargaan')
@section('breadcrumb', 'Admin PPID / Konten Website / Dokumentasi')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.content.galleries.store') }}" enctype="multipart/form-data" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Tambah Dokumentasi / Penghargaan</h2>
            <div>
                <label class="form-label">Judul *</label>
                <input name="title" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Jenis *</label>
                <select name="type" class="form-control">
                    <option value="photo">Foto Kegiatan</option>
                    <option value="award">Penghargaan Resmi</option>
                    <option value="video">Video Profil</option>
                </select>
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Unggah Gambar (JPG/PNG/WebP, Maks 3 MB)</label>
                <input name="media" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            </div>
            <div>
                <label class="form-label">Tautan Video / Eksternal (Opsional)</label>
                <input name="external_url" type="url" placeholder="https://..." class="form-control">
            </div>
            <button type="submit" class="btn-primary w-full">Simpan Item</button>
        </form>
    </div>

    <div class="lg:col-span-8">
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($galleries as $item)
                <div class="card-institutional overflow-hidden">
                    @if ($item->media_path)
                        <img src="{{ asset('storage/' . $item->media_path) }}" alt="{{ $item->title }}" class="h-40 w-full object-cover">
                    @endif
                    <div class="p-4">
                        <span class="text-[10px] font-bold tracking-wider text-royal-600 uppercase">{{ $item->type }}</span>
                        <h3 class="mt-1 font-heading text-sm font-bold text-navy-900">{{ $item->title }}</h3>
                        <p class="mt-1 text-xs text-slate-600">{{ $item->description }}</p>
                        <form method="POST" action="{{ route('admin.content.galleries.destroy', $item) }}" class="mt-3" onsubmit="return confirm('Hapus item ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2">
                    <x-empty-state icon="image" title="Belum ada dokumentasi" description="Unggah foto kegiatan, piagam penghargaan resmi, atau tautan video profil satuan kerja." />
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
