@extends('documents.layouts.receipt')

@section('content')
    <div class="receipt-header">
        <div class="receipt-title">Tanda Terima Pengajuan Keberatan Informasi</div>
        <div class="receipt-number">Nomor Dokumen: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <div class="highlight-box">
        <div style="font-size: 9pt; text-transform: uppercase; color: #374151;">Nomor Registrasi Keberatan</div>
        <div class="reg-big">{{ $objection_registration_number ?? '-' }}</div>
        <div style="font-size: 9pt; margin-top: 3px;">
            Nomor Registrasi Permohonan Terkait: <strong class="mono">{{ $registration_number ?? '-' }}</strong>
        </div>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label-col">Nama Pemohon</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Alasan Keberatan</td>
            <td>[{{ $objection_reason_code ?? '-' }}] {{ $objection_reason ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Tanggal Diterima</td>
            <td>{{ $submitted_at ?? $received_at ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Batas Waktu Pemberian Tanggapan</td>
            <td><strong>{{ $response_deadline ?? '-' }}</strong> (30 hari kerja sejak keberatan dicatat dalam register keberatan).</td>
        </tr>
        <tr>
            <td class="label-col">Petugas Penerima</td>
            <td>{{ $officer_name ?? 'Petugas Layanan Informasi PPID' }}</td>
        </tr>
    </table>

    <table class="sig-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img"><br>
                    <div class="qr-caption">Verifikasi Keabsahan:<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                @endif
            </td>
            <td style="width: 55%; text-align: center; vertical-align: top;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                Petugas Penerima Keberatan PPID,<br><br><br><br>
                <strong>{{ $officer_name ?? '-' }}</strong><br>
                <span style="font-size: 9pt;">{{ $institution_name ?? '' }}</span>
            </td>
        </tr>
    </table>
@endsection
