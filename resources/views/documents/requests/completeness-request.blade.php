@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Surat Permintaan Kelengkapan Permohonan Informasi</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 28%;">Nomor Registrasi</td>
            <td style="width: 3%;">:</td>
            <td class="mono font-bold">{{ $registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Penerbitan</td>
            <td>:</td>
            <td>{{ $issued_date ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kepada Yth.</td>
            <td>:</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td>Alamat / Kontak</td>
            <td>:</td>
            <td>{{ $applicant_address ?? '-' }} ({{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }})</td>
        </tr>
    </table>

    <p class="text-justify">
        Sehubungan dengan permohonan informasi publik Saudara/i yang teregistrasi dengan nomor
        <strong class="mono">{{ $registration_number ?? '-' }}</strong> tanggal {{ $received_at ?? '-' }} perihal
        <strong>"{{ $request_subject ?? '-' }}"</strong>, setelah dilakukan pemeriksaan administratif berdasarkan
        SK Ketua Mahkamah Agung RI Nomor 2-144/KMA/SK/VIII/2022 tentang Standar Pelayanan Informasi Publik di Pengadilan,
        bersama ini kami sampaikan bahwa permohonan Saudara/i masih memerlukan kelengkapan data/dokumen sebagai berikut:
    </p>

    <div class="box-notice">
        <strong>Rincian Kekurangan Data / Dokumen:</strong><br>
        <div style="white-space: pre-line; margin-top: 4px;">{{ $missing_requirements ?? '-' }}</div>
    </div>

    <table class="data-table">
        <tr>
            <th style="width: 34%;">Dasar Permintaan Kelengkapan</th>
            <td>Pasal 22 UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik dan SK KMA No. 2-144/KMA/SK/VIII/2022 tentang Standar Pelayanan Informasi Publik di Pengadilan.</td>
        </tr>
        <tr>
            <th>Batas Waktu Perbaikan</th>
            <td><strong>{{ $completeness_deadline ?? '-' }}</strong> (3 hari kerja sejak surat pemberitahuan ini diterima).</td>
        </tr>
        <tr>
            <th>Cara Mengirim Kelengkapan</th>
            <td>
                Kelengkapan dapat dikirimkan melalui email resmi <strong>{{ $office_email ?? '-' }}</strong> dengan mencantumkan Nomor Registrasi <strong class="mono">{{ $registration_number ?? '-' }}</strong>, atau disampaikan langsung ke Meja Layanan PPID {{ $institution_name ?? '' }}.
            </td>
        </tr>
    </table>

    <p class="text-justify">
        Apabila sampai dengan batas waktu tersebut kelengkapan belum diterima, permohonan informasi akan dicatat sebagai tidak lengkap sesuai ketentuan yang berlaku. Atas perhatian dan kerja sama Saudara/i, kami ucapkan terima kasih.
    </p>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Dokumen<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                Petugas Layanan Informasi PPID,<br><br><br><br>
                <strong>{{ $officer_name ?? '-' }}</strong><br>
                {{ $institution_name ?? '' }}
            </td>
        </tr>
    </table>
@endsection
