@extends('documents.layouts.official-form')

@section('content')
    <div class="form-banner">
        <div class="form-title">Formulir Pengajuan Keberatan Atas Layanan Informasi Publik</div>
        <div class="form-subtitle">
            No. Registrasi Keberatan: <strong class="mono">{{ $objection_registration_number ?? '-' }}</strong> &bull;
            No. Permohonan Terkait: <strong class="mono">{{ $registration_number ?? '-' }}</strong>
        </div>
    </div>

    <div class="section-title">I. Identitas Pemohon Keberatan</div>
    <table class="form-table">
        <tr>
            <td style="width: 32%;" class="font-bold">Nama Pemohon</td>
            <td>{{ $applicant_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Identitas (Disamarkan)</td>
            <td class="mono">{{ $applicant_identity_masked ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Alamat Lengkap</td>
            <td>{{ $applicant_address ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Kontak (Telepon / Email)</td>
            <td>{{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }}</td>
        </tr>
        @if (! empty($has_proxy))
            <tr>
                <td class="font-bold">Kuasa Pemohon</td>
                <td>{{ $attorney_name ?? '-' }} ({{ $attorney_phone ?? '-' }})</td>
            </tr>
        @endif
    </table>

    <div class="section-title">II. Alasan &amp; Uraian Keberatan</div>
    <table class="form-table">
        <tr>
            <td style="width: 32%;" class="font-bold">Alasan Pengajuan Keberatan</td>
            <td><strong>[{{ $objection_reason_code ?? '-' }}]</strong> {{ $objection_reason ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Kasus Posisi</td>
            <td style="white-space: pre-line;">{{ $case_position ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Uraian Kejadian / Kronologi</td>
            <td style="white-space: pre-line;">{{ $chronology ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Permintaan / Tuntutan Pemohon</td>
            <td style="white-space: pre-line;">{{ $applicant_demand ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Lampiran Pendukung</td>
            <td>
                @if (! empty($attachment_names))
                    {{ implode(', ', $attachment_names) }}
                @else
                    Tidak ada lampiran tambahan
                @endif
            </td>
        </tr>
        <tr>
            <td class="font-bold">Tanggal Pengajuan</td>
            <td>{{ $submitted_at ?? '-' }}</td>
        </tr>
    </table>

    <div class="statement-box">
        Demikian pengajuan keberatan ini disampaikan secara benar kepada Atasan PPID {{ $institution_name ?? '' }} untuk diperiksa dan ditanggapi sesuai ketentuan Pasal 35–36 UU No. 14 Tahun 2008.
    </div>

    <table class="sig-table">
        <tr>
            <td style="width: 35%; text-align: center;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img"><br>
                    <div class="qr-caption"><span class="mono">{{ $verification_code ?? '' }}</span></div>
                @endif
            </td>
            <td style="width: 30%; text-align: center;">
                Petugas Penerima,<br><br><br><br>
                <strong>{{ $officer_name ?? '-' }}</strong>
            </td>
            <td style="width: 35%; text-align: center;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $received_at ?? $issued_date ?? '-' }}<br>
                Pemohon Keberatan,<br><br>
                <em>(Disetujui secara elektronik)</em><br><br>
                <strong>{{ $applicant_name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
@endsection
