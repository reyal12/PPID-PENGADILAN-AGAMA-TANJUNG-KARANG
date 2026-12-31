@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Keputusan Penetapan Klasifikasi Informasi yang Dikecualikan</div>
        <div class="doc-number">Nomor Keputusan: <strong class="mono">{{ $decision_number ?? $document_number ?? '-' }}</strong></div>
    </div>

    <p class="text-justify">
        Berdasarkan hasil Pengujian Konsekuensi yang telah dilaksanakan sesuai ketentuan Pasal 17 dan Pasal 19 Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik serta SK Ketua Mahkamah Agung RI Nomor 2-144/KMA/SK/VIII/2022, dengan ini menetapkan klasifikasi informasi yang dikecualikan sebagai berikut:
    </p>

    <table class="data-table">
        <tr>
            <th style="width: 34%;">Kode Klasifikasi</th>
            <td class="mono font-bold">{{ $excluded_code ?? '-' }}</td>
        </tr>
        <tr>
            <th>Informasi yang Dikecualikan</th>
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
            <th>Status Pengecualian</th>
            <td><strong>{{ $exclusion_status ?? 'Penuh' }}</strong></td>
        </tr>
        <tr>
            <th>Jangka Waktu Pengecualian</th>
            <td>{{ $exclusion_period ?? '-' }}</td>
        </tr>
        <tr>
            <th>Ringkasan Hasil Uji Konsekuensi</th>
            <td>
                <strong>Hasil Pengujian:</strong> {{ $test_result ?? '-' }}<br>
                <strong>Konsekuensi Dibuka:</strong> {{ $consequence_if_opened ?? '-' }}<br>
                <strong>Pertimbangan Kepentingan Publik:</strong> {{ $public_interest_consideration ?? '-' }}
            </td>
        </tr>
        <tr>
            <th>Tanggal Penetapan</th>
            <td>{{ $issued_date ?? '-' }}</td>
        </tr>
    </table>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Keputusan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
                    </div>
                @endif
            </td>
            <td class="signature-right">
                Ditetapkan di {{ $city_name ?? 'Bandar Lampung' }}<br>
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
