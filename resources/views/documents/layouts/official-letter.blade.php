<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $document_title ?? 'Dokumen Resmi PPID' }} - {{ $document_number ?? '' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 18mm 18mm 20mm;
        }
        body {
            font-family: "DejaVu Serif", Georgia, serif;
            font-size: 10pt;
            line-height: 1.45;
            color: #111827;
            margin: 0;
            padding: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .draft-banner {
            border: 2px dashed #b45309;
            background: #fef3c7;
            color: #92400e;
            font-weight: bold;
            font-size: 9pt;
            text-align: center;
            padding: 5px 8px;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 12px 0;
            table-layout: fixed;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #374151;
            padding: 5px 7px;
            vertical-align: top;
            font-size: 9.5pt;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }
        .kop-logo-cell {
            width: 72px;
            vertical-align: middle;
            text-align: center;
            padding-right: 10px;
        }
        .kop-logo {
            width: 64px;
            height: auto;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
        }
        .kop-parent { font-size: 10pt; font-weight: bold; letter-spacing: 0.4px; }
        .kop-sub { font-size: 9.5pt; font-weight: bold; }
        .kop-main { font-size: 13pt; font-weight: bold; margin: 2px 0; }
        .kop-ppid { font-size: 9.5pt; font-weight: bold; color: #1f2937; }
        .kop-contact { font-size: 8.5pt; line-height: 1.3; margin-top: 2px; }
        .doc-title-block {
            text-align: center;
            margin: 12px 0 14px 0;
        }
        .doc-title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }
        .doc-number {
            font-size: 10pt;
            margin-top: 2px;
        }
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.meta-table td {
            padding: 2.5px 4px;
            vertical-align: top;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 12px 0;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #374151;
            padding: 5px 7px;
            vertical-align: top;
            font-size: 10pt;
        }
        table.data-table th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-align: left;
        }
        .section-heading {
            font-weight: bold;
            font-size: 10.5pt;
            text-transform: uppercase;
            margin: 12px 0 6px 0;
            border-bottom: 1px solid #9ca3af;
            padding-bottom: 2px;
        }
        .box-notice {
            border: 1px solid #4b5563;
            background-color: #f9fafb;
            padding: 8px 10px;
            margin: 10px 0;
            font-size: 10pt;
        }
        .signature-block {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .signature-cell {
            width: 55%;
            vertical-align: bottom;
        }
        .signature-right {
            width: 45%;
            vertical-align: top;
            text-align: left;
        }
        .signature-visual {
            position: relative;
            height: 64px;
            margin: 4px 0;
        }
        .sig-img {
            max-height: 58px;
            max-width: 150px;
            position: relative;
            z-index: 2;
        }
        .stamp-img {
            max-height: 62px;
            max-width: 62px;
            position: absolute;
            left: -14px;
            top: 0;
            opacity: 0.78;
            z-index: 1;
        }
        .qr-box {
            border: 1px solid #d1d5db;
            padding: 6px;
            display: inline-block;
            text-align: center;
            width: 165px;
        }
        .qr-img {
            width: 72px;
            height: 72px;
        }
        .qr-caption {
            font-size: 7.5pt;
            line-height: 1.25;
            color: #374151;
            margin-top: 3px;
        }
        .footer-bar {
            margin-top: 16px;
            border-top: 1px solid #9ca3af;
            padding-top: 5px;
            font-size: 8pt;
            color: #4b5563;
        }
        .text-justify { text-align: justify; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .mono { font-family: "Courier New", Courier, monospace; }
        p { margin: 4px 0 8px 0; }
    </style>
</head>
<body>
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                @if (! empty($logo_data_uri))
                    <img src="{{ $logo_data_uri }}" alt="Logo Instansi" class="kop-logo">
                @endif
            </td>
            <td class="kop-text">
                <div class="kop-parent">{{ strtoupper($institution_parent ?? 'MAHKAMAH AGUNG REPUBLIK INDONESIA') }}</div>
                <div class="kop-sub">{{ strtoupper($institution_directorate ?? 'DIREKTORAT JENDERAL BADAN PERADILAN AGAMA') }}</div>
                <div class="kop-sub">{{ strtoupper($institution_high_court ?? 'PENGADILAN TINGGI AGAMA BANDAR LAMPUNG') }}</div>
                <div class="kop-main">{{ strtoupper($institution_name ?? 'PENGADILAN AGAMA TANJUNG KARANG KELAS IA') }}</div>
                <div class="kop-ppid">{{ strtoupper($ppid_name ?? 'PEJABAT PENGELOLA INFORMASI DAN DOKUMENTASI (PPID)') }}</div>
                <div class="kop-contact">
                    {{ $office_address ?? '' }}<br>
                    Telp: {{ $office_phone ?? '-' }} | Faks: {{ $office_fax ?? '-' }} | Email: {{ $office_email ?? '-' }} | Web: {{ $office_website ?? '-' }}
                    @if (! empty($letterhead_note))
                        <br>{{ $letterhead_note }}
                    @endif
                </div>
            </td>
        </tr>
    </table>

    @if (! empty($is_draft))
        <div class="draft-banner">DRAFT / PRATINJAU — BELUM DITERBITKAN SEBAGAI DOKUMEN RESMI FINAL</div>
    @endif

    @yield('content')

    <div class="footer-bar">
        {{ $footer_text ?? '' }}<br>
        No. Dokumen: <span class="mono">{{ $document_number ?? '-' }}</span> |
        Diterbitkan: {{ $issued_at ?? '-' }} |
        Penerbit: {{ $issuer_name ?? '-' }} ({{ $issuer_role ?? '-' }}) |
        Versi: {{ $version ?? 1 }} |
        Kode Verifikasi: <span class="mono">{{ $verification_code ?? '-' }}</span>
    </div>
    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(495, 815, "Halaman {PAGE_NUM} dari {PAGE_COUNT}", null, 8, array(0.3, 0.3, 0.3));
        }
    </script>
</body>
</html>
