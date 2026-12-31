@extends('documents.layouts.receipt')

@section('content')
    <div class="receipt-header">
        <div class="receipt-title">Tanda Bukti Penerimaan Permohonan Informasi</div>
        <div class="receipt-number">Nomor Tanda Bukti: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <div class="highlight-box">
        <div style="font-size: 9pt; text-transform: uppercase; color: #374151;">Nomor Registrasi Permohonan</div>
        <div class="reg-big">{{ $registration_number ?? '-' }}</div>
        <div style="font-size: 8.5pt; color: #4b5563; margin-top: 3px;">
            Kode Akses Pelacakan: <em>{{ $tracking_code_notice ?? 'Disampaikan secara terpisah saat registrasi' }}</em>
        </div>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label-col">Tanggal Penerimaan</td>
            <td>{{ $submitted_at ?? $received_at ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Nama Pemohon</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Identitas (Disamarkan)</td>
            <td class="mono">{{ $applicant_identity_masked ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Ringkasan Informasi Dimohon</td>
            <td>
                <strong>{{ $request_subject ?? '-' }}</strong><br>
                {{ \Illuminate\Support\Str::limit($information_details ?? '-', 300) }}
            </td>
        </tr>
        <tr>
            <td class="label-col">Bentuk &amp; Cara Pengiriman</td>
            <td>{{ $requested_format ?? '-' }} &bull; {{ $delivery_method ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Petugas Penerima</td>
            <td>{{ $officer_name ?? 'Petugas Layanan Informasi PPID' }}</td>
        </tr>
        <tr>
            <td class="label-col">Estimasi Batas Waktu Layanan</td>
            <td>
                <strong>{{ $response_deadline ?? '-' }}</strong> (10 hari kerja sejak permohonan diterima lengkap, dapat diperpanjang paling lama 7 hari kerja hingga {{ $extension_deadline ?? '-' }}).
            </td>
        </tr>
    </table>

    <table class="sig-table">
        <tr>
            <td style="width: 45%; vertical-align: middle;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img"><br>
                    <div class="qr-caption">
                        Verifikasi keabsahan bukti:<br>
                        <span class="mono">{{ $verification_code ?? '' }}</span>
                    </div>
                @endif
            </td>
            <td style="width: 55%; text-align: center; vertical-align: top;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                Petugas Meja Layanan Informasi PPID,<br><br><br><br>
                <strong>{{ $officer_name ?? 'Petugas Layanan Informasi PPID' }}</strong><br>
                <span style="font-size: 9pt;">{{ $institution_name ?? '' }}</span>
            </td>
        </tr>
    </table>
@endsection
