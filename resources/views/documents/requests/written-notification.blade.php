@extends('documents.layouts.official-letter')

@section('content')
    <div class="doc-title-block">
        <div class="doc-title">Pemberitahuan Tertulis Atas Permohonan Informasi</div>
        <div class="doc-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 28%;">Nomor Registrasi</td>
            <td style="width: 3%;">:</td>
            <td class="mono font-bold">{{ $registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Permohonan</td>
            <td>:</td>
            <td>{{ $received_at ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pemohon</td>
            <td>:</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong> ({{ $applicant_identity_masked ?? '-' }})</td>
        </tr>
        <tr>
            <td>Alamat / Kontak</td>
            <td>:</td>
            <td>{{ $applicant_address ?? '-' }} &bull; {{ $applicant_phone ?? '-' }} / {{ $applicant_email ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-heading">I. Keputusan Atas Permohonan Informasi</div>
    <div class="box-notice">
        <strong>Keputusan PPID:</strong> {{ $decision ?? '-' }}<br>
        <strong>Subjek Permohonan:</strong> {{ $request_subject ?? '-' }}
    </div>

    <div class="section-heading">II. Rincian Pemberitahuan &amp; Biaya Layanan</div>
    <table class="data-table">
        <tr>
            <th style="width: 34%;">Rincian Informasi / Tanggapan</th>
            <td style="white-space: pre-line;">{{ $response_summary ?? '-' }}</td>
        </tr>
        <tr>
            <th>Bentuk Informasi</th>
            <td>{{ $requested_format ?? '-' }}</td>
        </tr>
        <tr>
            <th>Cara Memperoleh Informasi</th>
            <td>{{ $obtain_method ?? '-' }}</td>
        </tr>
        <tr>
            <th>Cara Pengiriman</th>
            <td>{{ $delivery_method ?? '-' }}</td>
        </tr>
        <tr>
            <th>Biaya Penyalinan</th>
            <td>
                <strong>{{ $copying_cost_formatted ?? 'Rp0' }}</strong><br>
                <span style="font-size: 9pt; color: #374151;">Terbilang: <em>{{ $copying_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($copying_cost_is_free)) ({{ $copying_cost_note ?? 'Tidak dipungut biaya' }})@endif</span>
            </td>
        </tr>
        <tr>
            <th>Biaya Pengiriman</th>
            <td>
                <strong>{{ $delivery_cost_formatted ?? 'Rp0' }}</strong><br>
                <span style="font-size: 9pt; color: #374151;">Terbilang: <em>{{ $delivery_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($delivery_cost_is_free)) ({{ $delivery_cost_note ?? 'Tidak dipungut biaya' }})@endif</span>
            </td>
        </tr>
        <tr>
            <th>Total Biaya</th>
            <td>
                <strong>{{ $total_cost_formatted ?? 'Rp0' }}</strong><br>
                <span style="font-size: 9pt; color: #374151;">Terbilang total: <em>{{ $total_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($total_cost_is_free)) ({{ $total_cost_note ?? 'Tidak dipungut biaya' }})@endif</span>
            </td>
        </tr>
        @if (! empty($decision_code) && $decision_code === 'diperpanjang')
            <tr>
                <th>Perpanjangan Waktu</th>
                <td>
                    <strong>Hingga:</strong> {{ $extension_deadline ?? '-' }}<br>
                    <strong>Alasan:</strong> {{ $extension_reason ?? '-' }}
                </td>
            </tr>
        @endif
        @if (! empty($information_granted) && $information_granted !== '-')
            <tr>
                <th>Informasi yang Diberikan</th>
                <td style="white-space: pre-line;">{{ $information_granted }}</td>
            </tr>
        @endif
        @if (! empty($information_denied) && $information_denied !== '-')
            <tr>
                <th>Informasi yang Tidak Diberikan</th>
                <td style="white-space: pre-line;">{{ $information_denied }}</td>
            </tr>
        @endif
        <tr>
            <th>Batas Waktu Pengambilan / Penerimaan</th>
            <td>{{ $pickup_deadline ?? '-' }}</td>
        </tr>
        @if (! empty($decision_code) && in_array($decision_code, ['ditolak', 'diberikan_sebagian'], true))
            <tr>
                <th>Alasan &amp; Dasar Hukum Penolakan</th>
                <td>
                    <strong>Alasan:</strong> {{ $rejection_reason ?? '-' }}<br>
                    <strong>Dasar Hukum:</strong> {{ $legal_basis ?? '-' }}
                </td>
            </tr>
        @endif
    </table>

    <div class="box-notice">
        <strong>Hak Mengajukan Keberatan:</strong><br>
        Pemohon informasi berhak mengajukan keberatan tertulis kepada Atasan PPID {{ $institution_name ?? '' }} apabila tidak puas atas pemberitahuan ini, paling lambat <strong>30 (tiga puluh) hari kerja</strong> sejak diterimanya pemberitahuan tertulis ini (paling lambat tanggal <strong>{{ $objection_deadline ?? '-' }}</strong>), sesuai Pasal 35 UU No. 14 Tahun 2008.
    </div>

    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                @if (! empty($qr_data_uri))
                    <div class="qr-box">
                        <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img">
                        <div class="qr-caption">Verifikasi Keabsahan<br><span class="mono">{{ $verification_code ?? '' }}</span></div>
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
