@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Laporan Ringkas Layanan Informasi Publik Tahun {{ $report_year ?? now()->year }}</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <p class="text-justify">
        Laporan ini menyajikan rekapitulasi resmi pelaksanaan layanan informasi publik pada {{ $institution_name ?? '' }} untuk periode Tahun {{ $report_year ?? now()->year }} berdasarkan data yang tercatat secara elektronik pada sistem Portal PPID.
    </p>

    <div class="section-heading">I. Rekapitulasi Permohonan Informasi Publik</div>
    <table class="data-table">
        <tr>
            <th style="width: 65%;">Total Permohonan Informasi Diterima</th>
            <td class="text-right font-bold">{{ $stats['total_requests'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Permohonan Selesai / Dipenuhi</th>
            <td class="text-right">{{ $stats['completed_requests'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Permohonan Dalam Proses / Verifikasi / Menunggu Kelengkapan</th>
            <td class="text-right">{{ $stats['in_progress_requests'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Permohonan Ditolak</th>
            <td class="text-right">{{ $stats['rejected_requests'] ?? 0 }}</td>
        </tr>
    </table>

    <div class="section-heading">II. Rekapitulasi Pengajuan Keberatan Informasi</div>
    <table class="data-table">
        <tr>
            <th style="width: 65%;">Total Pengajuan Keberatan Diterima</th>
            <td class="text-right font-bold">{{ $stats['total_objections'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Keberatan Selesai Ditanggapi</th>
            <td class="text-right">{{ $stats['completed_objections'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Keberatan Ditolak</th>
            <td class="text-right">{{ $stats['rejected_objections'] ?? 0 }}</td>
        </tr>
    </table>

    <div class="section-heading">III. Rekapitulasi Biaya Penyalinan &amp; Pengiriman</div>
    <table class="data-table">
        <tr>
            <th style="width: 38%;">Total Biaya Penyalinan</th>
            <td>
                <strong>{{ $cost_summary['copying']['formatted'] ?? 'Rp0' }}</strong><br>
                <span style="font-size: 8.5pt;">Terbilang: <em>{{ $cost_summary['copying']['words'] ?? 'Nol Rupiah' }}</em>@if (! empty($cost_summary['copying']['is_free'])) ({{ $cost_summary['copying']['note'] }})@endif</span>
            </td>
        </tr>
        <tr>
            <th>Total Biaya Pengiriman</th>
            <td>
                <strong>{{ $cost_summary['delivery']['formatted'] ?? 'Rp0' }}</strong><br>
                <span style="font-size: 8.5pt;">Terbilang: <em>{{ $cost_summary['delivery']['words'] ?? 'Nol Rupiah' }}</em>@if (! empty($cost_summary['delivery']['is_free'])) ({{ $cost_summary['delivery']['note'] }})@endif</span>
            </td>
        </tr>
        <tr>
            <th>Total Keseluruhan Biaya</th>
            <td>
                <strong>{{ $cost_summary['total']['formatted'] ?? 'Rp0' }}</strong><br>
                <span style="font-size: 8.5pt;">Terbilang total: <em>{{ $cost_summary['total']['words'] ?? 'Nol Rupiah' }}</em>@if (! empty($cost_summary['total']['is_free'])) ({{ $cost_summary['total']['note'] }})@endif</span>
            </td>
        </tr>
    </table>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Laporan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                {{ $official_position ?? 'Pejabat Pengelola Informasi dan Dokumentasi' }},
                <div class="signature-visual">
                    @if (! empty($stamp_data_uri))
                        <img src="{{ $stamp_data_uri }}" alt="Stempel Resmi" class="stamp-img">
                    @endif
                    @if (! empty($signature_data_uri))
                        <img src="{{ $signature_data_uri }}" alt="Tanda Tangan" class="sig-img">
                    @endif
                </div>
                <strong>{{ $official_name ?? '-' }}</strong>
                @if (! empty($official_nip))
                    <br>NIP. {{ $official_nip }}
                @endif
            </td>
        </tr>
    </table>
@endsection
