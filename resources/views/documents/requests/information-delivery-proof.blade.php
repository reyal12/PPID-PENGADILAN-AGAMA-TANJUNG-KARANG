@extends('documents.layouts.receipt')

@section('content')
    <div class="receipt-header">
        <div class="receipt-title">Berita Acara / Bukti Penyerahan Informasi Publik</div>
        <div class="receipt-number">Nomor: <strong class="mono">{{ $document_number ?? '-' }}</strong></div>
    </div>

    <p style="text-align: justify;">
        Pada hari ini, tanggal <strong>{{ $delivered_at ?? $issued_at ?? '-' }}</strong>, telah diserahkan informasi publik sebagai tindak lanjut atas permohonan informasi dengan rincian sebagai berikut:
    </p>

    <table class="detail-table">
        <tr>
            <td class="label-col">Nomor Registrasi Permohonan</td>
            <td class="mono font-bold">{{ $registration_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Nama Pemohon</td>
            <td><strong>{{ $applicant_name ?? '-' }}</strong> ({{ $applicant_identity_masked ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label-col">Penerima Informasi</td>
            <td>{{ $delivered_to ?? $applicant_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Subjek Informasi</td>
            <td>{{ $request_subject ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Uraian Informasi yang Diserahkan</td>
            <td style="white-space: pre-line;">{{ $delivery_notes ?? $response_summary ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Bentuk &amp; Metode Penyerahan</td>
            <td>{{ $requested_format ?? '-' }} &bull; {{ $delivery_method ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Biaya Penyalinan</td>
            <td>
                <strong>{{ $copying_cost_formatted ?? 'Rp0' }}</strong> — <em>{{ $copying_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($copying_cost_is_free)) ({{ $copying_cost_note ?? 'Tidak dipungut biaya' }})@endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Biaya Pengiriman</td>
            <td>
                <strong>{{ $delivery_cost_formatted ?? 'Rp0' }}</strong> — <em>{{ $delivery_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($delivery_cost_is_free)) ({{ $delivery_cost_note ?? 'Tidak dipungut biaya' }})@endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Total Biaya Layanan</td>
            <td>
                <strong>{{ $total_cost_formatted ?? 'Rp0' }}</strong><br>
                <span style="font-size: 9pt; color: #374151;">Terbilang total: <em>{{ $total_cost_words ?? 'Nol Rupiah' }}</em>@if (! empty($total_cost_is_free)) ({{ $total_cost_note ?? 'Tidak dipungut biaya' }})@endif</span>
            </td>
        </tr>
        <tr>
            <td class="label-col">Petugas yang Menyerahkan</td>
            <td>{{ $officer_name ?? '-' }}</td>
        </tr>
    </table>

    <table class="sig-table">
        <tr>
            <td style="width: 30%; text-align: center; vertical-align: middle;">
                @if (! empty($qr_data_uri))
                    <img src="{{ $qr_data_uri }}" alt="QR Verifikasi" class="qr-img"><br>
                    <div class="qr-caption"><span class="mono">{{ $verification_code ?? '' }}</span></div>
                @endif
            </td>
            <td style="width: 35%; text-align: center; vertical-align: top;">
                Yang Menerima,<br><br><br><br>
                <strong>{{ $delivered_to ?? $applicant_name ?? '-' }}</strong>
            </td>
            <td style="width: 35%; text-align: center; vertical-align: top;">
                {{ $city_name ?? 'Bandar Lampung' }}, {{ $issued_date ?? '-' }}<br>
                Yang Menyerahkan (Petugas PPID),<br><br><br><br>
                <strong>{{ $officer_name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
@endsection
