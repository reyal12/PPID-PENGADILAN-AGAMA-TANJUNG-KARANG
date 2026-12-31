@extends('layouts.admin')
@section('title', 'Dashboard Overview')
@section('breadcrumb', 'Admin PPID / Overview')

@section('content')
{{-- Primary KPI Grid --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card-institutional p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Permohonan</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-navy-900 text-gold-400">
                <x-icon name="inbox" class="h-4 w-4" />
            </span>
        </div>
        <p class="mt-3 font-heading text-3xl font-extrabold text-navy-900">{{ $stats['total_requests'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['diterima'] }} baru &bull; {{ $stats['verifikasi'] }} verifikasi</p>
    </div>

    <div class="card-institutional p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-slate-500 uppercase">Sedang Diproses</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-royal-100 text-royal-600">
                <x-icon name="clock" class="h-4 w-4" />
            </span>
        </div>
        <p class="mt-3 font-heading text-3xl font-extrabold text-royal-600">{{ $stats['diproses'] + $stats['menunggu_kelengkapan'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['menunggu_kelengkapan'] }} menunggu kelengkapan</p>
    </div>

    <div class="card-institutional p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-slate-500 uppercase">Selesai / Ditolak</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                <x-icon name="check-circle" class="h-4 w-4" />
            </span>
        </div>
        <p class="mt-3 font-heading text-3xl font-extrabold text-emerald-700">{{ $stats['selesai'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['ditolak'] }} permohonan ditolak</p>
    </div>

    <div class="card-institutional p-5">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-slate-500 uppercase">Keberatan &amp; Dokumen</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                <x-icon name="shield-alert" class="h-4 w-4" />
            </span>
        </div>
        <p class="mt-3 font-heading text-3xl font-extrabold text-navy-900">{{ $stats['total_objections'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['open_objections'] }} keberatan aktif &bull; {{ $stats['published_documents'] }} dokumen publik</p>
    </div>
</div>

{{-- Main Content Grid --}}
<div class="mt-6 grid gap-6 lg:grid-cols-12">
    {{-- Recent Requests Table --}}
    <div class="lg:col-span-8">
        <div class="card-institutional overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Permohonan Informasi Terbaru</h2>
                    <p class="text-xs text-slate-500">Daftar permohonan masuk yang perlu ditindaklanjuti.</p>
                </div>
                <a href="{{ route('admin.requests.index') }}" class="text-xs font-semibold text-royal-600 hover:text-navy-900">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-surface-50 text-xs font-semibold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Registrasi</th>
                            <th class="px-5 py-3">Pemohon</th>
                            <th class="px-5 py-3">Subjek</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentRequests as $req)
                            <tr class="hover:bg-surface-50">
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-bold text-navy-900">{{ $req->registration_number }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="text-xs font-semibold text-slate-900">{{ $req->applicant?->name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $req->applicant?->email }}</p>
                                </td>
                                <td class="max-w-[220px] truncate px-5 py-3.5 text-xs text-slate-700">{{ $req->request_subject }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$req->status" /></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.requests.show', $req) }}" class="text-xs font-semibold text-royal-600 hover:text-navy-900">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada permohonan informasi yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Monthly Chart (Real DB Data) --}}
        <div class="card-institutional mt-6 p-5">
            <h2 class="font-heading text-base font-bold text-navy-900">Tren Permohonan Bulanan</h2>
            <p class="text-xs text-slate-500">Visualisasi berdasarkan jumlah permohonan nyata yang tersimpan di database.</p>
            @if ($monthlySeries->isEmpty())
                <div class="mt-4 rounded-lg border border-dashed border-slate-200 bg-surface-50 p-6 text-center text-xs text-slate-500">
                    Grafik akan tampil otomatis setelah terdapat data permohonan informasi.
                </div>
            @else
                @php
                    $chartWidth = 900;
                    $chartHeight = 300;
                    $chartPadLeft = 42;
                    $chartPadRight = 20;
                    $chartPadTop = 24;
                    $chartPadBottom = 44;
                    $plotWidth = $chartWidth - $chartPadLeft - $chartPadRight;
                    $plotHeight = $chartHeight - $chartPadTop - $chartPadBottom;
                    $maxVal = max(1, (int) $monthlySeries->max('total'));
                    $step = $monthlySeries->count() > 1 ? $plotWidth / ($monthlySeries->count() - 1) : $plotWidth;
                    $points = $monthlySeries->values()->map(function ($point, $index) use ($chartPadLeft, $chartPadTop, $plotHeight, $maxVal, $step) {
                        return [
                            'x' => round($chartPadLeft + ($index * $step), 2),
                            'y' => round($chartPadTop + $plotHeight - (((int) $point->total / $maxVal) * $plotHeight), 2),
                            'total' => (int) $point->total,
                            'ym' => $point->ym,
                        ];
                    });
                    $linePath = $points->map(fn ($point, $index) => ($index === 0 ? 'M' : 'L') . " {$point['x']} {$point['y']}")->implode(' ');
                    $areaPath = $linePath . " L {$points->last()['x']} " . ($chartPadTop + $plotHeight) . " L {$points->first()['x']} " . ($chartPadTop + $plotHeight) . ' Z';
                    $gridValues = collect([0.25, 0.5, 0.75, 1])->map(fn ($ratio) => (int) ceil($maxVal * $ratio));
                @endphp
                <div class="mt-5 overflow-hidden rounded border border-slate-200 bg-white">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                        <div>
                            <p class="text-xs font-semibold text-slate-700">Jumlah permohonan masuk</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">Periode {{ $monthlySeries->first()->ym }}–{{ $monthlySeries->last()->ym }}</p>
                        </div>
                        <span class="border-l-2 border-[#0F5C3A] pl-2 text-xs font-semibold text-slate-600">Total {{ $monthlySeries->sum('total') }}</span>
                    </div>
                    <div class="overflow-x-auto p-3">
                        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-auto min-w-[620px] w-full" role="img" aria-label="Grafik garis jumlah permohonan informasi per bulan">
                            @foreach ($gridValues as $gridValue)
                                @php $gridY = round($chartPadTop + $plotHeight - (($gridValue / $maxVal) * $plotHeight), 2); @endphp
                                <line x1="{{ $chartPadLeft }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $chartPadRight }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" />
                                <text x="{{ $chartPadLeft - 8 }}" y="{{ $gridY + 4 }}" text-anchor="end" fill="#64748b" font-size="11">{{ $gridValue }}</text>
                            @endforeach
                            <line x1="{{ $chartPadLeft }}" y1="{{ $chartPadTop + $plotHeight }}" x2="{{ $chartWidth - $chartPadRight }}" y2="{{ $chartPadTop + $plotHeight }}" stroke="#94a3b8" stroke-width="1" />
                            @foreach ($points as $point)
                                @php
                                    $barWidth = min(48, max(24, $step * .46));
                                    $barX = $point['x'] - ($barWidth / 2);
                                    $barY = $chartPadTop + $plotHeight - (($point['total'] / $maxVal) * $plotHeight);
                                    $barHeight = ($chartPadTop + $plotHeight) - $barY;
                                @endphp
                                <rect x="{{ $barX }}" y="{{ $barY }}" width="{{ $barWidth }}" height="{{ max(2, $barHeight) }}" rx="3" fill="#0F5C3A" fill-opacity=".18" stroke="#0F5C3A" stroke-opacity=".35" />
                            @endforeach
                            <path d="{{ $areaPath }}" fill="#0F5C3A" fill-opacity=".08" />
                            <path d="{{ $linePath }}" fill="none" stroke="#0F5C3A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            @foreach ($points as $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="white" stroke="#0F5C3A" stroke-width="3">
                                    <title>{{ $point['ym'] }}: {{ $point['total'] }} permohonan</title>
                                </circle>
                                <text x="{{ $point['x'] }}" y="{{ $chartHeight - 15 }}" text-anchor="middle" fill="#64748b" font-size="11">{{ $point['ym'] }}</text>
                                <text x="{{ $point['x'] }}" y="{{ $point['y'] - 10 }}" text-anchor="middle" fill="#0f172a" font-size="12" font-weight="600">{{ $point['total'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Right Column: Recent Activities & Latest Documents --}}
    <div class="space-y-6 lg:col-span-4">
        <div class="card-institutional p-5">
            <h2 class="font-heading text-base font-bold text-navy-900">Aktivitas Audit Terbaru</h2>
            <div class="mt-4 space-y-3">
                @forelse ($recentActivities as $log)
                    <div class="border-l-2 border-gold-500 pl-3">
                        <p class="text-xs font-semibold text-navy-900">{{ $log->description ?? $log->action }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $log->user?->name ?? 'Sistem' }} &bull; {{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada catatan aktivitas.</p>
                @endforelse
            </div>
        </div>

        <div class="card-institutional p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-heading text-base font-bold text-navy-900">Dokumen Terbaru</h2>
                <a href="{{ route('admin.documents.create') }}" class="text-xs font-semibold text-royal-600 hover:text-navy-900">+ Tambah</a>
            </div>
            <div class="mt-4 space-y-3">
                @foreach ($latestDocuments as $doc)
                    <div class="rounded-lg border border-slate-100 bg-surface-50 p-3">
                        <p class="text-xs font-semibold text-navy-900">{{ $doc->title }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $doc->category?->name }} &bull; {{ $doc->year }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
