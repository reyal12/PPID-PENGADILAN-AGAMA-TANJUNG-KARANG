@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Surat Keputusan Penolakan Permohonan Informasi</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 30%;">Nomor Registrasi Permohonan</td>
            <td style="width: 3%;">:</td>
            <td class="mono font-bold">{{ $registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pemohon</td>
            <td>:</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td>Identitas (Disamarkan)</td>
            <td>:</td>
            <td class="mono">{{ $applicant_identity_masked ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat / Kontak</td>
            <td>:</td>
            <td>{{ $applicant_address ?? '-' }} ({{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }})</td>
        </tr>
    </table>

    <p class="text-justify">
        Berdasarkan hasil verifikasi, pemeriksaan klasifikasi informasi, dan ketentuan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik serta SK Ketua Mahkamah Agung RI Nomor 2-144/KMA/SK/VIII/2022, dengan ini PPID {{ $institution_name ?? '' }} memutuskan untuk <strong>MENOLAK</strong> (atau menolak sebagian) permohonan informasi publik dengan rincian sebagai berikut:
    </p>

    <table class="data-table">
        <tr>
            <th style="width: 34%;">Informasi yang Ditolak</th>
            <td>
                <strong>{{ $request_subject ?? '-' }}</strong><br>
                <span style="white-space: pre-line;">{{ $information_details ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <th>Alasan Penolakan</th>
            <td style="white-space: pre-line;">{{ $rejection_reason ?? '-' }}</td>
        </tr>
        <tr>
            <th>Dasar Hukum Pengecualian</th>
            <td style="white-space: pre-line;">{{ $legal_basis ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nomor Keputusan / Uji Konsekuensi</th>
            <td class="mono">{{ $consequence_test_number ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jangka Waktu Pengecualian</th>
            <td>{{ $exclusion_period ?? '-' }}</td>
        </tr>
    </table>

    <div class="box-notice">
        <strong>Hak Mengajukan Keberatan:</strong><br>
        Pemohon informasi berhak mengajukan keberatan secara tertulis kepada Atasan PPID {{ $institution_name ?? '' }} atas penolakan ini dalam jangka waktu paling lambat <strong>30 (tiga puluh) hari kerja</strong> sejak diterimanya surat penolakan ini, yaitu sampai dengan tanggal <strong>{{ $objection_deadline ?? '-' }}</strong>.
    </div>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Surat Penolakan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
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
