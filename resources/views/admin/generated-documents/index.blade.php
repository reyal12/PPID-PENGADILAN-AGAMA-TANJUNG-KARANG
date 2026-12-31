@extends('layouts.admin')
@section('title', 'Arsip Dokumen PDF Resmi PPID')
@section('breadcrumb', 'Admin PPID / Arsip PDF Resmi')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.generated-documents.index') }}" class="card-institutional grid gap-3 p-4 sm:grid-cols-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. dokumen, registrasi, kode..." class="form-control">
        <select name="type" class="form-control">
            <option value="">Semua Jenis Dokumen</option>
            @foreach ($types as $t)
                <option value="{{ $t->value }}" @selected(request('type') === $t->value)>{{ $t->label() }}</option>
            @endforeach
        </select>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            <option value="issued" @selected(request('status') === 'issued')>Sah / Final</option>
            <option value="superseded" @selected(request('status') === 'superseded')>Digantikan Versi Baru</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
        </select>
        <button type="submit" class="btn-primary py-2 text-xs">Filter Arsip</button>
    </form>

    <div class="card-institutional overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-left font-semibold text-slate-600">
                    <tr>
                        <th class="px-4 py-3">No. Dokumen &amp; Jenis</th>
                        <th class="px-4 py-3">No. Registrasi</th>
                        <th class="px-4 py-3">Versi &amp; Status</th>
                        <th class="px-4 py-3">Penerbit &amp; Waktu</th>
                        <th class="px-4 py-3">Verifikasi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($documents as $doc)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3">
                                <p class="font-mono font-bold text-navy-900">{{ $doc->document_number }}</p>
                                <p class="text-slate-600">{{ $doc->document_type->label() }}</p>
                                @if ($doc->cancellation_reason)
                                    <p class="mt-1 text-[11px] text-rose-700">Alasan: {{ $doc->cancellation_reason }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-slate-700">{{ $doc->registration_number ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded px-2 py-0.5 text-[11px] font-bold {{ $doc->status === 'issued' ? 'bg-emerald-100 text-emerald-800' : ($doc->status === 'draft' ? 'bg-amber-100 text-amber-800' : ($doc->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700')) }}">
                                    v{{ $doc->version }} &bull; {{ $doc->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                <p class="font-semibold text-slate-800">{{ $doc->issuer_name }}</p>
                                <p class="text-[11px]">{{ $doc->issued_at->translatedFormat('d M Y, H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('documents.verify', $doc->verification_code) }}" target="_blank" class="font-mono text-[11px] text-royal-600 hover:underline">
                                    {{ $doc->verification_code }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    <a href="{{ route('admin.generated-documents.preview', $doc) }}" target="_blank" class="btn-outline px-2.5 py-1 text-[11px]">Preview</a>
                                    @if (! $doc->isDraft())
                                        <a href="{{ route('admin.generated-documents.download', $doc) }}" class="btn-outline px-2.5 py-1 text-[11px]">Unduh PDF</a>
                                        <a href="{{ route('admin.generated-documents.print', $doc) }}" target="_blank" class="btn-primary px-2.5 py-1 text-[11px]">Cetak via Browser</a>
                                    @endif
                                </div>
                                @if ($doc->status === 'issued' && auth()->user()->canAuthorizeOfficialDocuments())
                                    <form method="POST" action="{{ route('admin.generated-documents.cancel', $doc) }}" class="mt-2 flex items-center justify-end gap-1" onsubmit="return confirm('Batalkan dokumen resmi ini? Arsip tetap tersimpan.')">
                                        @csrf
                                        <input type="text" name="cancellation_reason" required minlength="5" placeholder="Alasan pembatalan..." class="form-control w-40 py-1 text-[11px]">
                                        <button type="submit" class="rounded bg-rose-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-rose-700 cursor-pointer">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada dokumen PDF resmi yang diterbitkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">
            {{ $documents->links() }}
        </div>
    </div>
</div>
@endsection
