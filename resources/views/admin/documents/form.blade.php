@extends('layouts.admin')
@section('title', $document->exists ? 'Edit Dokumen' : 'Tambah Dokumen Baru')
@section('breadcrumb', 'Admin PPID / Dokumen / Form')

@section('content')
<div class="mx-auto max-w-3xl">
    <form method="POST" action="{{ $document->exists ? route('admin.documents.update', $document) : route('admin.documents.store') }}" enctype="multipart/form-data" class="card-institutional space-y-5 p-6 sm:p-8">
        @csrf
        @if ($document->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="category_id" class="form-label">Kategori Dokumen <span class="text-rose-600">*</span></label>
                <select id="category_id" name="category_id" required class="form-control">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $document->category_id) == $cat->id)>{{ strtoupper($cat->section) }} — {{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="title" class="form-label">Judul Dokumen <span class="text-rose-600">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required class="form-control">
            </div>

            <div>
                <label for="document_number" class="form-label">Nomor Dokumen / SK / Peraturan</label>
                <input id="document_number" name="document_number" type="text" value="{{ old('document_number', $document->document_number) }}" class="form-control">
            </div>

            <div>
                <label for="year" class="form-label">Tahun <span class="text-rose-600">*</span></label>
                <input id="year" name="year" type="number" min="2000" max="2100" value="{{ old('year', $document->year ?? now()->year) }}" required class="form-control">
            </div>

            <div>
                <label for="published_date" class="form-label">Tanggal Publikasi</label>
                <input id="published_date" name="published_date" type="date" value="{{ old('published_date', $document->published_date?->format('Y-m-d') ?? now()->toDateString()) }}" class="form-control">
            </div>

            <div>
                <label for="status" class="form-label">Status Publikasi <span class="text-rose-600">*</span></label>
                <select id="status" name="status" class="form-control" required>
                    <option value="published" @selected(old('status', $document->status ?? 'published') === 'published')>Published (Publik)</option>
                    <option value="draft" @selected(old('status', $document->status) === 'draft')>Draft</option>
                    <option value="archived" @selected(old('status', $document->status) === 'archived')>Archived</option>
                </select>
            </div>

            <div>
                <label for="responsible_unit" class="form-label">Unit Penanggung Jawab</label>
                <input id="responsible_unit" name="responsible_unit" type="text" value="{{ old('responsible_unit', $document->responsible_unit ?? 'PPID PA Tanjung Karang Kelas IA') }}" class="form-control">
            </div>

            <div>
                <label for="retention_period" class="form-label">Jangka Waktu Penyimpanan</label>
                <input id="retention_period" name="retention_period" type="text" value="{{ old('retention_period', $document->retention_period ?? 'Selama berlaku') }}" class="form-control">
            </div>

            <div class="sm:col-span-2">
                <label for="summary" class="form-label">Ringkasan Dokumen</label>
                <textarea id="summary" name="summary" rows="3" class="form-control">{{ old('summary', $document->summary) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="file" class="form-label">Unggah Berkas Dokumen (PDF/DOC/XLS/PPT, Maks 10 MB)</label>
                <input id="file" name="file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="form-control">
                @if ($document->file_path)
                    <p class="form-help">Berkas saat ini: {{ basename($document->file_path) }} ({{ $document->formattedSize() }})</p>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.documents.index') }}" class="btn-outline">Batal</a>
            <button type="submit" class="btn-primary">Simpan Dokumen</button>
        </div>
    </form>
</div>
@endsection
