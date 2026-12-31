@extends('layouts.public')
@section('title', 'Laporan & Statistik Layanan Informasi Publik')

@section('content')
<x-page-header
    eyebrow="Akuntabilitas &amp; Pelaporan"
    title="Laporan &amp; Statistik Layanan Informasi Publik"
    subtitle="Rekapitulasi permohonan informasi, pengajuan keberatan, serta publikasi laporan tahunan layanan PPID Pengadilan Agama Tanjung Karang Kelas IA."
    :breadcrumbs="[['label' => 'Laporan & Statistik']]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Live DB Stats --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
        @php
            $statBoxes = [
                ['Total Permohonan', $stats['total'], 'bg-navy-900 text-white'],
                ['Diterima / Verifikasi', $stats['diterima'] + $stats['verifikasi'], 'bg-white text-navy-900'],
                ['Sedang Diproses', $stats['diproses'] + $stats['menunggu_kelengkapan'], 'bg-white text-royal-600'],
                ['Selesai', $stats['selesai'], 'bg-white text-emerald-700'],
                ['Ditolak', $stats['ditolak'], 'bg-white text-rose-700'],
                ['Total Keberatan', $stats['keberatan_total'], 'bg-white text-amber-700'],
            ];
        @endphp
        @foreach ($statBoxes as [$label, $val, $cls])
            <div class="rounded-xl border border-slate-200 p-5 shadow-2xs {{ $cls }}">
                <p class="text-xs font-medium opacity-80">{{ $label }}</p>
                <p class="mt-2 font-heading text-3xl font-extrabold">{{ $val }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        {{-- Publikasi Laporan --}}
        <div class="lg:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-heading text-xl font-bold text-navy-900">Dokumen Laporan Layanan Informasi</h2>
                @if ($years->isNotEmpty())
                    <form method="GET" class="flex items-center gap-2">
                        <select name="year" onchange="this.form.submit()" class="form-control py-1.5 text-xs">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}" @selected(request('year') == $y)>Tahun {{ $y }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            <div class="mt-4 space-y-4">
                @forelse ($reports as $rep)
                    <article class="card-institutional flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="rounded bg-royal-50 px-2 py-0.5 font-semibold text-royal-600 uppercase">{{ $rep->period_type }}</span>
                                <span class="font-semibold text-slate-600">Tahun {{ $rep->year }}</span>
                            </div>
                            <h3 class="mt-2 font-heading text-base font-bold text-navy-900">{{ $rep->title }}</h3>
                            @if ($rep->summary)
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $rep->summary }}</p>
                            @endif
                        </div>
                        <div class="shrink-0">
                            @if ($rep->file_path)
                                <a href="{{ route('reports.download', $rep) }}" class="btn-primary py-2 text-xs">
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    <span>Unduh Laporan</span>
                                </a>
                            @else
                                <span class="inline-block rounded-lg border border-slate-200 bg-surface-50 px-3 py-2 text-xs font-medium text-slate-500">Berkas belum diunggah</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <x-empty-state icon="bar-chart" title="Belum ada laporan terpublikasi" description="Laporan tahunan dan berkala akan tampil di sini setelah diunggah oleh administrator PPID." />
                @endforelse
            </div>

            <div class="mt-6">{{ $reports->links() }}</div>
        </div>

        {{-- Rekapitulasi Bulanan --}}
        <aside class="lg:col-span-4">
            <div class="card-institutional p-5">
                <h3 class="font-heading text-base font-bold text-navy-900">Rekapitulasi Permohonan per Bulan</h3>
                <p class="mt-1 text-xs text-slate-500">Dihitung otomatis dari data permohonan yang tercatat dalam sistem.</p>

                @if ($monthlySummary->isEmpty())
                    <p class="mt-4 rounded-lg bg-surface-50 p-4 text-xs text-slate-500">Belum ada data permohonan masuk.</p>
                @else
                    <div class="mt-4 divide-y divide-slate-100 text-sm">
                        @foreach ($monthlySummary as $row)
                            <div class="flex items-center justify-between py-2.5">
                                <span class="font-medium text-slate-700">{{ $row->month }}</span>
                                <span class="rounded-full bg-royal-50 px-2.5 py-0.5 text-xs font-bold text-navy-900">{{ $row->total }} permohonan</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </aside>
    </div>
</section>
@endsection
