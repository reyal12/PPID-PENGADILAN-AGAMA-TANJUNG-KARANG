@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Keputusan Perubahan Klasifikasi Informasi Publik</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <p class="text-justify">
        Sehubungan dengan peninjauan ulang atas klasifikasi informasi yang dikecualikan pada {{ $institution_name ?? '' }}, dengan ini ditetapkan perubahan klasifikasi informasi dengan rincian sebagai berikut:
    </p>

    <table class="data-table">
        <tr>
            <th style="width: 34%;">Kode &amp; Judul Informasi</th>
            <td><span class="mono font-bold">{{ $excluded_code ?? '-' }}</span> — <strong>{{ $excluded_title ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Nomor Keputusan Sebelumnya</th>
            <td class="mono">{{ $previous_decision_number ?? '-' }}</td>
        </tr>
        <tr>
            <th>Klasifikasi Lama</th>
            <td>{{ $previous_classification ?? '-' }}</td>
        </tr>
        <tr>
            <th>Klasifikasi Baru</th>
            <td><strong>{{ $new_classification ?? '-' }}</strong></td>
        </tr>
        <tr>
            <th>Alasan Perubahan Klasifikasi</th>
            <td style="white-space: pre-line;">{{ $classification_change_reason ?? '-' }}</td>
        </tr>
        <tr>
            <th>Dasar Hukum</th>
            <td style="white-space: pre-line;">{{ $legal_basis ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Perubahan</th>
            <td>{{ $classification_changed_at ?? $issued_date ?? '-' }}</td>
        </tr>
        <tr>
            <th>Riwayat Versi Klasifikasi</th>
            <td>Versi Klasifikasi #{{ $excluded_version ?? 1 }} (Versi Dokumen PDF #{{ $version ?? 1 }})</td>
        </tr>
    </table>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Perubahan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                Disetujui di {{ $city_name ?? 'Bandar Lampung' }}<br>
                Pada tanggal {{ $issued_date ?? '-' }}<br>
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
