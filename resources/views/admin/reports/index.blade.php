@extends('layouts.admin')
@section('title', 'Laporan & Rekapitulasi Layanan')
@section('breadcrumb', 'Admin PPID / Laporan')

@section('header-actions')
    <div class="flex flex-wrap items-center gap-2">
        <form method="POST" action="{{ route('admin.generated-documents.report.generate', 'public_information_register') }}">
            @csrf
            <input type="hidden" name="year" value="{{ now()->year }}">
            <button type="submit" class="btn-outline py-2 text-xs cursor-pointer">PDF Register Permohonan</button>
        </form>
        <form method="POST" action="{{ route('admin.generated-documents.report.generate', 'objection_register') }}">
            @csrf
            <input type="hidden" name="year" value="{{ now()->year }}">
            <button type="submit" class="btn-outline py-2 text-xs cursor-pointer">PDF Register Keberatan</button>
        </form>
        @if (auth()->user()->canAuthorizeOfficialDocuments())
            <form method="POST" action="{{ route('admin.generated-documents.report.generate', 'annual_service_report') }}">
                @csrf
                <input type="hidden" name="year" value="{{ now()->year }}">
                <button type="submit" class="btn-outline py-2 text-xs cursor-pointer">PDF Laporan Tahunan</button>
            </form>
        @endif
        <a href="{{ route('admin.reports.export-csv') }}" class="btn-primary py-2 text-xs">
            <x-icon name="download" class="h-4 w-4" />
            <span>Ekspor CSV</span>
        </a>
    </div>
@endsection

@section('content')
<div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-5">
    <div class="card-institutional p-4"><p class="text-xs text-slate-500">Total Permohonan</p><p class="mt-1 font-heading text-2xl font-bold text-navy-900">{{ $summary['total'] }}</p></div>
    <div class="card-institutional p-4"><p class="text-xs text-slate-500">Dalam Proses</p><p class="mt-1 font-heading text-2xl font-bold text-royal-600">{{ $summary['proses'] }}</p></div>
    <div class="card-institutional p-4"><p class="text-xs text-slate-500">Selesai</p><p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $summary['selesai'] }}</p></div>
    <div class="card-institutional p-4"><p class="text-xs text-slate-500">Ditolak</p><p class="mt-1 font-heading text-2xl font-bold text-rose-700">{{ $summary['ditolak'] }}</p></div>
    <div class="card-institutional p-4"><p class="text-xs text-slate-500">Keberatan</p><p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $summary['keberatan'] }}</p></div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.reports.store') }}" enctype="multipart/form-data" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Publikasikan Laporan Layanan</h2>
            <div>
                <label class="form-label">Judul Laporan *</label>
                <input name="title" type="text" required class="form-control">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Periode *</label>
                    <select name="period_type" class="form-control">
                        <option value="tahunan">Tahunan</option>
                        <option value="semester">Semester</option>
                        <option value="triwulan">Triwulan</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Tahun *</label>
                    <input name="year" type="number" min="2000" max="2100" value="{{ old('year', now()->year) }}" required class="form-control">
                </div>
            </div>
            <div>
                <label class="form-label">Ringkasan</label>
                <textarea name="summary" rows="3" class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Berkas Laporan (PDF/XLS, Maks 10 MB)</label>
                <input name="file" type="file" accept=".pdf,.xls,.xlsx" class="form-control">
            </div>
            <button type="submit" class="btn-primary w-full">Simpan Laporan</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-3">
        @foreach ($reports as $rep)
            <div class="card-institutional flex items-start justify-between gap-4 p-5">
                <div>
                    <span class="rounded bg-royal-50 px-2 py-0.5 text-[11px] font-bold text-royal-600 uppercase">{{ $rep->period_type }} &bull; {{ $rep->year }}</span>
                    <h3 class="mt-2 font-heading text-sm font-bold text-navy-900">{{ $rep->title }}</h3>
                    <p class="mt-1 text-xs text-slate-600">{{ $rep->summary }}</p>
                </div>
                <form method="POST" action="{{ route('admin.reports.destroy', $rep) }}" onsubmit="return confirm('Hapus laporan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                </form>
            </div>
        @endforeach
        {{ $reports->links() }}
    </div>
</div>
@endsection
