@extends('documents.layouts.official-form')

@section('content')
    <div class="form-banner">
        <div class="form-title">Formulir Permohonan Informasi Publik</div>
        <div class="form-subtitle">
            Nomor Registrasi: <strong class="mono">{{ $registration_number ?? '-' }}</strong> &bull;
            Nomor Dokumen: <strong class="mono">{{ $document_number ?? '-' }}</strong>
        </div>
    </div>

    <div class="section-title">I. Identitas Pemohon Informasi</div>
    <table class="form-table">
        <tr>
            <td style="width: 32%;" class="font-bold">Nama Pemohon</td>
            <td>{{ $applicant_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Kategori Pemohon</td>
            <td>{{ $applicant_type ?? 'Perorangan' }}</td>
        </tr>
        @if (! empty($applicant_organization) && $applicant_organization !== '-')
            <tr>
                <td class="font-bold">Nama Badan Hukum / Lembaga</td>
                <td>{{ $applicant_organization }}</td>
            </tr>
        @endif
        <tr>
            <td class="font-bold">Identitas ({{ $applicant_identity_type ?? 'KTP' }})</td>
            <td class="mono">{{ $applicant_identity_masked ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Alamat Lengkap</td>
            <td>{{ $applicant_address ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Nomor Telepon / Email</td>
            <td>{{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Pekerjaan</td>
            <td>{{ $applicant_occupation ?? '-' }}</td>
        </tr>
    </table>

    @if (! empty($has_proxy))
        <div class="section-title">II. Data Kuasa Pemohon</div>
        <table class="form-table">
            <tr>
                <td style="width: 32%;" class="font-bold">Nama Kuasa</td>
                <td>{{ $attorney_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="font-bold">Nomor Surat Kuasa</td>
                <td>{{ $proxy_letter_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="font-bold">Telepon / Alamat Kuasa</td>
                <td>{{ $attorney_phone ?? '-' }} / {{ $attorney_address ?? '-' }}</td>
            </tr>
        </table>
    @endif

    <div class="section-title">{{ ! empty($has_proxy) ? 'III.' : 'II.' }} Rincian Informasi yang Dimohon</div>
    <table class="form-table">
        <tr>
            <td style="width: 32%;" class="font-bold">Subjek / Judul Permohonan</td>
            <td><strong>{{ $request_subject ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="font-bold">Rincian Informasi yang Diminta</td>
            <td style="white-space: pre-line;">{{ $information_details ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Tujuan Penggunaan Informasi</td>
            <td style="white-space: pre-line;">{{ $purpose_of_use ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Cara Memperoleh Informasi</td>
            <td>{{ $obtain_method ?? 'Mendapatkan Salinan Informasi' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Bentuk Salinan Informasi</td>
            <td>{{ $requested_format ?? 'SOFTCOPY' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Cara Pengiriman / Penerimaan</td>
            <td>{{ $delivery_method ?? '-' }}</td>
        </tr>
        <tr>
            <td class="font-bold">Tanggal &amp; Waktu Pengajuan</td>
            <td>{{ $submitted_at ?? '-' }}</td>
        </tr>
    </table>

    <div class="statement-box">
        <strong>Pernyataan Pemohon:</strong><br>
        Saya menyatakan bahwa data dan informasi yang saya cantumkan dalam formulir permohonan ini adalah benar dan dapat dipertanggungjawabkan. Informasi yang diperoleh akan digunakan sesuai dengan tujuan penggunaan yang dinyatakan serta tunduk pada ketentuan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik dan SK KMA Nomor 2-144/KMA/SK/VIII/2022.
    </div>

    <table class="sig-table">
        <tr>
            <td style="width: 35%; text-align: center;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img"><br>
                    <div class="qr-caption">
                        Pindai untuk verifikasi keaslian<br>
                        <span class="mono">{{ $verification_code ?? '' }}</span>
                    </div>
                @endif
            </td>
            <td style="width: 30%; text-align: center;">
                Petugas Penerima,<br><br><br><br>
                <strong>{{ $officer_name ?? 'Petugas Layanan PPID' }}</strong>
            </td>
            <td style="width: 35%; text-align: center;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $received_at ?? $issued_date ?? '-' }}<br>
                Pemohon Informasi,<br><br>
                <em>(Diajukan secara elektronik melalui Portal PPID)</em><br><br>
                <strong>{{ $applicant_name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
@endsection
