@php $is_landscape = true; @endphp
@extends('documents.layouts.official-form')

@section('content')
    <div class="form-banner">
        <div class="form-title">Register Permohonan Informasi Publik Tahun {{ $report_year ?? now()->year }}</div>
        <div class="form-subtitle">Nomor Dokumen: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="form-table" style="font-size: 8.5pt;">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">No. Registrasi</th>
                <th style="width: 8%;">Tanggal</th>
                <th style="width: 14%;">Nama Pemohon</th>
                <th style="width: 22%;">Subjek Informasi</th>
                <th style="width: 10%;">Bentuk / Kirim</th>
                <th style="width: 9%;">Status</th>
                <th style="width: 10%;">Keputusan</th>
                <th style="width: 9%;">Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows ?? [] as $idx => $row)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="mono">{{ $row['registration_number'] ?? '-' }}</td>
                    <td>{{ $row['date'] ?? '-' }}</td>
                    <td>{{ $row['applicant_name'] ?? '-' }}<br><span style="font-size: 7.5pt; color: #4b5563;">({{ $row['applicant_type'] ?? '-' }})</span></td>
                    <td>{{ $row['subject'] ?? '-' }}</td>
                    <td>{{ $row['format'] ?? '-' }} / {{ $row['delivery'] ?? '-' }}</td>
                    <td>{{ $row['status'] ?? '-' }}</td>
                    <td>{{ $row['decision'] ?? '-' }}</td>
                    <td class="text-right">{{ $row['total_cost_formatted'] ?? 'Rp0' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data permohonan informasi untuk tahun {{ $report_year ?? '-' }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (! empty($cost_summary))
        <table class="form-table" style="font-size: 8.5pt;">
            <tr>
                <th style="width: 30%;">Rekapitulasi Total Biaya Penyalinan</th>
                <td><strong>{{ $cost_summary['copying']['formatted'] ?? 'Rp0' }}</strong> ({{ $cost_summary['copying']['words'] ?? 'Nol Rupiah' }})@if (! empty($cost_summary['copying']['is_free'])) — {{ $cost_summary['copying']['note'] }}@endif</td>
            </tr>
            <tr>
                <th>Rekapitulasi Total Biaya Pengiriman</th>
                <td><strong>{{ $cost_summary['delivery']['formatted'] ?? 'Rp0' }}</strong> ({{ $cost_summary['delivery']['words'] ?? 'Nol Rupiah' }})@if (! empty($cost_summary['delivery']['is_free'])) — {{ $cost_summary['delivery']['note'] }}@endif</td>
            </tr>
            <tr>
                <th>Total Keseluruhan Biaya Layanan</th>
                <td><strong>{{ $cost_summary['total']['formatted'] ?? 'Rp0' }}</strong> — <em>{{ $cost_summary['total']['words'] ?? 'Nol Rupiah' }}</em>@if (! empty($cost_summary['total']['is_free'])) ({{ $cost_summary['total']['note'] }})@endif</td>
            </tr>
        </table>
    @endif

    <table class="sig-table">
        <tr>
            <td style="width: 60%;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                    <div class="qr-caption">Kode Verifikasi: <span class="mono">{{ $verification_code ?? '' }}</span></div>
                @endif
            </td>
            <td style="width: 40%; text-align: center;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                {{ $official_position ?? 'PPID' }},<br><br><br><br>
                <strong>{{ $official_name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
@endsection
