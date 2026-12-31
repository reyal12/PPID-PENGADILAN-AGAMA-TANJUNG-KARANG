<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $document_title ?? 'Formulir Resmi PPID' }} - {{ $document_number ?? '' }}</title>
    <style>
        @page {
            size: A4 {{ ! empty($is_landscape) ? 'landscape' : 'portrait' }};
            margin: 14mm 16mm 16mm 16mm;
        }
        body {
            font-family: "DejaVu Serif", Georgia, serif;
            font-size: 9.5pt;
            line-height: 1.4;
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
        }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        table.form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed;
        }
        table.form-table th,
        table.form-table td {
            border: 1px solid #374151;
            padding: 4.5px 6px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .kop-logo-cell { width: 64px; vertical-align: middle; text-align: center; padding-right: 8px; }
        .kop-logo { width: 56px; height: auto; }
        .kop-text { text-align: center; vertical-align: middle; }
        .kop-parent { font-size: 9.5pt; font-weight: bold; }
        .kop-sub { font-size: 9pt; font-weight: bold; }
        .kop-main { font-size: 12pt; font-weight: bold; margin: 1px 0; }
        .kop-contact { font-size: 8pt; line-height: 1.25; }
        .form-banner {
            text-align: center;
            background-color: #f3f4f6;
            border: 1px solid #374151;
            padding: 6px 10px;
            margin-bottom: 10px;
        }
        .form-title { font-size: 11.5pt; font-weight: bold; text-transform: uppercase; margin: 0; }
        .form-subtitle { font-size: 9pt; margin-top: 2px; }
        table.form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.form-table th,
        table.form-table td {
            border: 1px solid #374151;
            padding: 4.5px 6px;
            vertical-align: top;
        }
        table.form-table th {
            background-color: #f3f4f6;
            text-align: left;
            font-weight: bold;
        }
        .section-title {
            font-weight: bold;
            font-size: 10pt;
            background-color: #e5e7eb;
            padding: 4px 7px;
            border: 1px solid #374151;
            border-bottom: none;
            text-transform: uppercase;
            margin-top: 8px;
        }
        .statement-box {
            border: 1px solid #374151;
            padding: 7px 9px;
            font-size: 9.5pt;
            background-color: #fafafa;
            margin-top: 8px;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            page-break-inside: avoid;
        }
        .sig-table td { vertical-align: top; padding: 4px; }
        .qr-img { width: 68px; height: 68px; }
        .qr-caption { font-size: 7.5pt; color: #374151; }
        .footer-bar {
            margin-top: 12px;
            border-top: 1px solid #9ca3af;
            padding-top: 4px;
            font-size: 7.8pt;
            color: #4b5563;
        }
        .mono { font-family: "Courier New", Courier, monospace; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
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
                <div class="kop-sub">{{ strtoupper($institution_high_court ?? 'PENGADILAN TINGGI AGAMA BANDAR LAMPUNG') }}</div>
                <div class="kop-main">{{ strtoupper($institution_name ?? 'PENGADILAN AGAMA TANJUNG KARANG KELAS IA') }}</div>
                <div class="kop-contact">
                    {{ $ppid_name ?? 'PPID' }} &bull; {{ $office_address ?? '' }} &bull; Telp: {{ $office_phone ?? '-' }}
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
        Penerbit: {{ $issuer_name ?? '-' }} |
        Versi: {{ $version ?? 1 }} |
        Verifikasi: <span class="mono">{{ $verification_code ?? '-' }}</span>
    </div>
    <script type="text/php">
        if (isset($pdf)) {
            $w = $pdf->get_width();
            $h = $pdf->get_height();
            $pdf->page_text($w - 110, $h - 24, "Halaman {PAGE_NUM} dari {PAGE_COUNT}", null, 8, array(0.3, 0.3, 0.3));
        }
    </script>
</body>
</html>
