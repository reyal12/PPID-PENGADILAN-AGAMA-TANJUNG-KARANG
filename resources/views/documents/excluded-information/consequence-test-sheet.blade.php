@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Lembar Pengujian Konsekuensi Informasi Dikecualikan</div>
        <div class="doc-number">Nomor Dokumen Uji Konsekuensi: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="data-table">
        <tr>
            <th style="width: 34%;">Kode / Tahun Klasifikasi</th>
            <td class="mono font-bold">{{ $excluded_code ?? '-' }} / {{ $year ?? '-' }}</td>
        </tr>
        <tr>
            <th>Informasi yang Diuji</th>
            <td><strong>{{ $excluded_title ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Unit Penguasa Informasi</th>
            <td>{{ $responsible_unit ?? '-' }}</td>
        </tr>
        <tr>
            <th>Dasar Hukum Pengecualian</th>
            <td style="white-space: pre-line;">{{ $legal_basis ?? '-' }}</td>
        </tr>
        <tr>
            <th>Konsekuensi Apabila Informasi Dibuka</th>
            <td style="white-space: pre-line;">{{ $consequence_if_opened ?? '-' }}</td>
        </tr>
        <tr>
            <th>Manfaat Apabila Informasi Ditutup</th>
            <td style="white-space: pre-line;">{{ $benefit_if_closed ?? '-' }}</td>
        </tr>
        <tr>
            <th>Pertimbangan Kepentingan Publik</th>
            <td style="white-space: pre-line;">{{ $public_interest_consideration ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jangka Waktu Pengecualian</th>
            <td>{{ $exclusion_period ?? '-' }}</td>
        </tr>
        <tr>
            <th>Hasil Pengujian Konsekuensi</th>
            <td><strong>{{ $test_result ?? '-' }}</strong> (Status Pengecualian: {{ $exclusion_status ?? 'Penuh' }})</td>
        </tr>
        <tr>
            <th>Tanggal Pengujian</th>
            <td>{{ $tested_at ?? $issued_date ?? '-' }}</td>
        </tr>
        <tr>
            <th>Pemeriksa / Tim Penguji</th>
            <td>{{ $examiner_name ?? '-' }} ({{ $examiner_position ?? '-' }})</td>
        </tr>
    </table>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                Pemeriksa / Tim Penguji,<br><br><br><br>
                <strong>{{ $examiner_name ?? '-' }}</strong><br>
                <span style="font-size: 9pt;">{{ $examiner_position ?? '-' }}</span>
                @if (! empty($qr_data_uri))
                    <div style="margin-top: 10px;">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption"><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                Disetujui oleh,<br>
                {{ $approved_by_position ?? $official_position ?? 'Pejabat PPID' }},
                <div class="signature-visual">
                    @if (! empty($stamp_data_uri))
                        <img src="{{ $stamp_data_uri }}" alt="Stempel Resmi" class="stamp-img">
                    @endif
                    @if (! empty($signature_data_uri))
                        <img src="{{ $signature_data_uri }}" alt="Tanda Tangan" class="sig-img">
                    @endif
                </div>
                <strong>{{ $approved_by_name ?? $official_name ?? '-' }}</strong>
                @if (! empty($official_nip))
                    <br>NIP. {{ $official_nip }}
                @endif
            </td>
        </tr>
    </table>
@endsection
