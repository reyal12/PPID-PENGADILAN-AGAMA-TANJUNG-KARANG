@php $is_landscape = true; @endphp
@extends('documents.layouts.official-form')

@section('content')
    <div class="form-banner">
        <div class="form-title">Register Pengajuan Keberatan Informasi Publik Tahun {{ $report_year ?? now()->year }}</div>
        <div class="form-subtitle">Nomor Dokumen: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="form-table" style="font-size: 8.5pt;">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 15%;">No. Keberatan</th>
                <th style="width: 15%;">No. Permohonan</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 16%;">Nama Pemohon</th>
                <th style="width: 21%;">Alasan Keberatan</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Keputusan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows ?? [] as $idx => $row)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="mono">{{ $row['registration_number'] ?? '-' }}</td>
                    <td class="mono">{{ $row['related_registration_number'] ?? '-' }}</td>
                    <td>{{ $row['date'] ?? '-' }}</td>
                    <td>{{ $row['applicant_name'] ?? '-' }}</td>
                    <td>{{ $row['reason'] ?? '-' }}</td>
                    <td>{{ $row['status'] ?? '-' }}</td>
                    <td>{{ $row['decision'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data pengajuan keberatan untuk tahun {{ $report_year ?? '-' }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                {{ $official_position ?? 'Atasan PPID' }},<br><br><br><br>
                <strong>{{ $official_name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
@endsection
