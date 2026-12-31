@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Tanggapan Tertulis Atasan PPID Atas Keberatan Informasi</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 30%;">Nomor Registrasi Keberatan</td>
            <td style="width: 3%;">:</td>
            <td class="mono font-bold">{{ $objection_registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nomor Permohonan Terkait</td>
            <td>:</td>
            <td class="mono">{{ $registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pemohon</td>
            <td>:</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong> ({{ $applicant_identity_masked ?? '-' }})</td>
        </tr>
        <tr>
            <td>Alamat / Kontak</td>
            <td>:</td>
            <td>{{ $applicant_address ?? '-' }} ({{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }})</td>
        </tr>
    </table>

    <div class="section-heading">I. Ringkasan Keberatan &amp; Hasil Pemeriksaan</div>
    <table class="data-table">
        <tr>
            <th style="width: 32%;">Ringkasan Keberatan</th>
            <td>
                <strong>Alasan:</strong> {{ $objection_reason ?? '-' }}<br>
                <span style="white-space: pre-line;">{{ $case_position ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <th>Hasil Pemeriksaan Atasan PPID</th>
            <td style="white-space: pre-line;">{{ $examination_result ?? '-' }}</td>
        </tr>
        <tr>
            <th>Keputusan Atasan PPID</th>
            <td><strong>{{ $decision ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Dasar Hukum</th>
            <td style="white-space: pre-line;">{{ $legal_basis ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tindakan Lanjutan</th>
            <td style="white-space: pre-line;">{{ $follow_up_action ?? '-' }}</td>
        </tr>
    </table>

    <div class="box-notice">
        <strong>Informasi Hak Mengajukan Penyelesaian Sengketa Informasi:</strong><br>
        Apabila Pemohon Informasi tidak puas atas tanggapan Atasan PPID ini, Pemohon berhak mengajukan permohonan penyelesaian sengketa informasi publik kepada <strong>Komisi Informasi</strong> paling lambat <strong>14 (empat belas) hari kerja</strong> sejak diterimanya tanggapan tertulis ini sesuai Pasal 37 ayat (2) UU Nomor 14 Tahun 2008.
    </div>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Tanggapan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                Atasan PPID / {{ $official_position ?? 'Pejabat Penerbit' }},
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
