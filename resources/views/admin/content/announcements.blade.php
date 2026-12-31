@extends('layouts.admin')
@section('title', 'Manajemen Informasi & Pengumuman Terbaru')
@section('breadcrumb', 'Admin PPID / Konten Website / Informasi Terbaru')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Form Tambah Informasi Terbaru (Multi-Foto) --}}
    <div class="lg:col-span-5">
        <form method="POST" action="{{ route('admin.content.announcements.store') }}" enctype="multipart/form-data" class="card-institutional space-y-4 p-5">
            @csrf
            <div class="border-b border-slate-100 pb-3">
                <h2 class="font-heading text-base font-bold text-navy-900">Tambah Informasi Terbaru</h2>
                <p class="mt-0.5 text-xs text-slate-500">Langsung tampil di Beranda &amp; halaman Informasi Terbaru. Bisa unggah beberapa foto sekaligus.</p>
            </div>

            <div>
                <label class="form-label">Judul Informasi *</label>
                <input name="title" type="text" required placeholder="Contoh: Kegiatan Sosialisasi Layanan e-Court & PPID" class="form-control">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="Informasi">Informasi</option>
                        <option value="Pengumuman">Pengumuman</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Layanan">Layanan</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Tanggal Publikasi</label>
                    <input name="published_at" type="date" value="{{ now()->toDateString() }}" class="form-control">
                </div>
            </div>

            <div>
                <label class="form-label">Ringkasan Singkat (tampil di kartu beranda)</label>
                <input name="summary" type="text" placeholder="1–2 kalimat ringkasan informasi..." class="form-control">
            </div>

            <div>
                <label class="form-label">Isi Informasi Lengkap *</label>
                <textarea name="content" rows="5" required placeholder="Tulis informasi lengkap di sini..." class="form-control"></textarea>
            </div>

            <div>
                <label class="form-label">Unggah Foto (Bisa pilih beberapa foto sekaligus, maks 8 foto @ 4 MB)</label>
                <input name="photos[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp" data-file-preview="ann-photos-preview" class="form-control">
                <p class="form-help">Foto pertama otomatis menjadi gambar sampul (cover) pada kartu beranda.</p>
                <p id="ann-photos-preview" class="mt-1 text-xs font-semibold text-royal-600"></p>
            </div>

            <div class="grid grid-cols-2 items-center gap-3">
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="published">Published (Tampil)</option>
                        <option value="draft">Draft (Disembunyikan)</option>
                    </select>
                </div>
                <label class="mt-5 inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_pinned" value="1" class="h-4 w-4 rounded border-slate-300 text-navy-900">
                    <span>Sematkan di Paling Atas</span>
                </label>
            </div>

            <button type="submit" class="btn-primary w-full py-2.5">Publikasikan Informasi</button>
        </form>
    </div>

    {{-- Daftar Informasi Terbaru (Edit + Kelola Multi-Foto + Hapus) --}}
    <div class="space-y-4 lg:col-span-7">
        @forelse ($announcements as $ann)
            <div class="card-institutional p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex min-w-0 flex-1 items-start gap-3.5">
                        @if ($ann->coverUrl())
                            <img src="{{ $ann->coverUrl() }}" alt="{{ $ann->title }}" class="h-16 w-20 shrink-0 rounded border border-slate-200 object-cover">
                        @else
                            <div class="flex h-16 w-20 shrink-0 items-center justify-center rounded border border-dashed border-slate-300 bg-surface-50 text-slate-400">
                                <x-icon name="image" class="h-5 w-5" />
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <x-status-badge :status="$ann->status" />
                                <span class="rounded bg-royal-50 px-2 py-0.5 font-semibold text-royal-600">{{ $ann->category ?? 'Informasi' }}</span>
                                <span class="text-slate-500">{{ $ann->published_at?->translatedFormat('d M Y') }}</span>
                                <span class="text-slate-500">&bull; {{ $ann->photos->count() }} foto</span>
                            </div>
                            <h3 class="mt-1.5 font-heading text-sm font-bold text-navy-900">{{ $ann->title }}</h3>
                            @if ($ann->summary)
                                <p class="mt-1 line-clamp-2 text-xs text-slate-600">{{ $ann->summary }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" onclick="document.getElementById('edit-ann-{{ $ann->id }}').classList.toggle('hidden')" class="btn-outline py-1.5 text-xs">Edit &amp; Foto</button>
                        <form method="POST" action="{{ route('admin.content.announcements.destroy', $ann) }}" onsubmit="return confirm('Hapus informasi ini beserta seluruh fotonya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger py-1.5 text-xs">Hapus</button>
                        </form>
                    </div>
                </div>

                {{-- Inline Edit & Multi-Photo Manager --}}
                <div id="edit-ann-{{ $ann->id }}" class="mt-4 hidden rounded border border-slate-200 bg-surface-50 p-4">
                    @if ($ann->photos->isNotEmpty())
                        <div class="mb-4">
                            <p class="mb-2 text-xs font-bold text-navy-900">Foto Terpasang ({{ $ann->photos->count() }})</p>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach ($ann->photos as $ph)
                                    <div class="relative overflow-hidden rounded border border-slate-200 bg-white">
                                        <img src="{{ asset('storage/' . $ph->file_path) }}" alt="Foto" class="h-16 w-20 object-cover">
                                        <form method="POST" action="{{ route('admin.content.announcements.photos.destroy', [$ann, $ph]) }}" class="absolute top-1 right-1" onsubmit="return confirm('Hapus foto ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="flex h-5 w-5 items-center justify-center rounded-full bg-rose-700 text-[10px] font-bold text-white cursor-pointer" title="Hapus foto">&times;</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.content.announcements.update', $ann) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf @method('PUT')
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="form-label text-xs">Judul *</label>
                                <input name="title" type="text" value="{{ $ann->title }}" required class="form-control py-2 text-xs">
                            </div>
                            <div>
                                <label class="form-label text-xs">Kategori</label>
                                <select name="category" class="form-control py-2 text-xs">
                                    @foreach (['Informasi', 'Pengumuman', 'Kegiatan', 'Layanan'] as $cat)
                                        <option value="{{ $cat }}" @selected(($ann->category ?? 'Informasi') === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label text-xs">Status</label>
                                <select name="status" class="form-control py-2 text-xs">
                                    <option value="published" @selected($ann->status === 'published')>Published</option>
                                    <option value="draft" @selected($ann->status === 'draft')>Draft</option>
                                    <option value="archived" @selected($ann->status === 'archived')>Archived</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="form-label text-xs">Ringkasan</label>
                                <input name="summary" type="text" value="{{ $ann->summary }}" class="form-control py-2 text-xs">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="form-label text-xs">Isi Informasi *</label>
                                <textarea name="content" rows="4" required class="form-control py-2 text-xs">{{ $ann->content }}</textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="form-label text-xs">Tambah Foto Baru (Bisa pilih beberapa sekaligus)</label>
                                <input name="photos[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control bg-white py-2 text-xs">
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_pinned" value="1" @checked($ann->is_pinned) class="h-4 w-4 rounded border-slate-300 text-navy-900">
                                <span>Sematkan di atas</span>
                            </label>
                            <div class="flex gap-2">
                                <button type="button" onclick="document.getElementById('edit-ann-{{ $ann->id }}').classList.add('hidden')" class="btn-outline py-1.5 text-xs">Batal</button>
                                <button type="submit" class="btn-primary py-1.5 text-xs">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <x-empty-state icon="megaphone" title="Belum ada informasi terbaru" description="Tambahkan informasi atau kegiatan terbaru beserta fotonya melalui formulir di samping." />
        @endforelse
        {{ $announcements->links() }}
    </div>
</div>
@endsection
