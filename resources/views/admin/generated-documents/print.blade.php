<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak {{ $doc->document_type->label() }} - {{ $doc->document_number }}</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #1e293b; color: #fff; display: flex; flex-direction: column; height: 100vh; }
        .toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 18px; background: #0f172a; border-bottom: 1px solid #334155; font-size: 13px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 6px; font-weight: 600; font-size: 12px; text-decoration: none; border: none; cursor: pointer; }
        .btn-print { background: #10b981; color: #fff; }
        .btn-download { background: #334155; color: #fff; }
        iframe { flex: 1; width: 100%; border: none; background: #525659; }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>
            <strong>{{ $doc->document_type->label() }}</strong> &bull;
            <span style="font-family: monospace;">{{ $doc->document_number }}</span> (v{{ $doc->version }})
            <div style="font-size: 11px; color: #94a3b8;">Pencetakan ke printer fisik dilakukan melalui dialog print browser Anda.</div>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="button" class="btn btn-print" onclick="document.getElementById('pdf-frame').contentWindow.print()">Cetak via Browser</button>
            <a href="{{ route('admin.generated-documents.download', $doc) }}" class="btn btn-download">Unduh PDF</a>
        </div>
    </div>
    <iframe id="pdf-frame" src="{{ route('admin.generated-documents.preview', $doc) }}"></iframe>
</body>
</html>
