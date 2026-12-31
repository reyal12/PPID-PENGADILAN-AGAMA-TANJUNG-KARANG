@extends('layouts.admin')
@section('title', 'Manajemen Dokumen & Regulasi')
@section('breadcrumb', 'Admin PPID / Informasi / Dokumen')

@section('header-actions')
    <a href="{{ route('admin.documents.create') }}" class="btn-primary py-2 text-xs">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Dokumen</span>
    </a>
@endsection

@section('content')
<form method="GET" class="card-institutional mb-5 p-4">
    <div class="grid gap-3 sm:grid-cols-12">
        <div class="sm:col-span-5">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau nomor dokumen..." class="form-control">
        </div>
        <div class="sm:col-span-5">
            <select name="category_id" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ strtoupper($cat->section) }} — {{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="btn-primary w-full">Filter</button>
        </div>
    </div>
</form>

<div class="card-institutional overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-surface-50 text-xs font-semibold text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3.5">Dokumen</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Tahun</th>
                    <th class="px-5 py-3.5">Berkas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($documents as $doc)
                    <tr class="hover:bg-surface-50">
                        <td class="max-w-md px-5 py-4">
                            <p class="font-semibold text-navy-900">{{ $doc->title }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $doc->document_number ?? '-' }}</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-700">{{ $doc->category?->name }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-600">{{ $doc->year }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-xs">
                            @if ($doc->file_path)
                                <span class="font-semibold text-emerald-700">Tersedia ({{ $doc->formattedSize() }})</span>
                            @else
                                <span class="text-slate-400">Belum diunggah</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-5 py-4"><x-status-badge :status="$doc->status" /></td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.documents.edit', $doc) }}" class="btn-outline py-1.5 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger py-1.5 text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-8 text-center text-sm text-slate-500">Belum ada dokumen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $documents->links() }}</div>
@endsection
