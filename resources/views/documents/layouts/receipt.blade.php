<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $document_title ?? 'Tanda Bukti Resmi PPID' }} - {{ $document_number ?? '' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 18mm 16mm 18mm;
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
        }
        tr { page-break-inside: avoid; }
        .receipt-frame {
            border: 2px solid #1f2937;
            padding: 14px 16px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .kop-logo-cell { width: 66px; vertical-align: middle; text-align: center; padding-right: 10px; }
        .kop-logo { width: 58px; height: auto; }
        .kop-text { text-align: center; vertical-align: middle; }
        .kop-parent { font-size: 9.5pt; font-weight: bold; }
        .kop-main { font-size: 12.5pt; font-weight: bold; margin: 2px 0; }
        .kop-ppid { font-size: 9.5pt; font-weight: bold; }
        .kop-contact { font-size: 8pt; line-height: 1.25; }
        .receipt-header {
            text-align: center;
            margin: 10px 0 12px 0;
        }
        .receipt-title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }
        .receipt-number { font-size: 10pt; margin-top: 3px; }
        .highlight-box {
            border: 1.5px dashed #374151;
            background-color: #f9fafb;
            padding: 8px 12px;
            margin: 10px 0;
            text-align: center;
        }
        .reg-big {
            font-family: "Courier New", Courier, monospace;
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table.detail-table td {
            border: 1px solid #4b5563;
            padding: 5px 8px;
            vertical-align: top;
        }
        table.detail-table td.label-col {
            width: 34%;
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            page-break-inside: avoid;
        }
        .qr-img { width: 76px; height: 76px; }
        .qr-caption { font-size: 7.5pt; color: #374151; }
        .footer-bar {
            margin-top: 14px;
            border-top: 1px solid #9ca3af;
            padding-top: 5px;
            font-size: 8pt;
            color: #4b5563;
        }
        .mono { font-family: "Courier New", Courier, monospace; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="receipt-frame">
        <table class="kop-table">
            <tr>
                <td class="kop-logo-cell">
                    @if (! empty($logo_data_uri))
                        <img src="{{ $logo_data_uri }}" alt="Logo Instansi" class="kop-logo">
                    @endif
                </td>
                <td class="kop-text">
                    <div class="kop-parent">{{ strtoupper($institution_parent ?? 'MAHKAMAH AGUNG REPUBLIK INDONESIA') }}</div>
                    <div class="kop-main">{{ strtoupper($institution_name ?? 'PENGADILAN AGAMA TANJUNG KARANG KELAS IA') }}</div>
                    <div class="kop-ppid">{{ strtoupper($ppid_name ?? 'PEJABAT PENGELOLA INFORMASI DAN DOKUMENTASI (PPID)') }}</div>
                    <div class="kop-contact">{{ $office_address ?? '' }} &bull; Telp: {{ $office_phone ?? '-' }}</div>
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
            Versi: {{ $version ?? 1 }} |
            Kode Verifikasi: <span class="mono">{{ $verification_code ?? '-' }}</span>
        </div>
    </div>
</body>
</html>
