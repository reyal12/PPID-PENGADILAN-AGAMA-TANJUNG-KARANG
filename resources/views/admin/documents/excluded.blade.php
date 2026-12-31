@extends('layouts.admin')
@section('title', 'Manajemen Informasi Dikecualikan')
@section('breadcrumb', 'Admin PPID / Informasi / Dikecualikan')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <form method="POST" action="{{ route('admin.excluded.store') }}" class="card-institutional space-y-4 p-5">
            @csrf
            <h2 class="font-heading text-base font-bold text-navy-900">Tambah Klasifikasi Dikecualikan</h2>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Kode *</label>
                    <input name="code" type="text" required placeholder="DIK-004" class="form-control">
                </div>
                <div>
                    <label class="form-label">Tahun *</label>
                    <input name="year" type="number" min="2000" max="2100" value="{{ old('year', now()->year) }}" required class="form-control">
                </div>
            </div>
            <div>
                <label class="form-label">Judul Klasifikasi *</label>
                <input name="title" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Unit Penguasa Informasi</label>
                <input name="responsible_unit" type="text" placeholder="Kepaniteraan / Kesekretariatan" class="form-control">
            </div>
            <div>
                <label class="form-label">Dasar Hukum *</label>
                <textarea name="legal_basis" rows="2" required class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Konsekuensi Jika Dibuka *</label>
                <textarea name="consequence_if_opened" rows="2" required class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Manfaat Jika Ditutup</label>
                <textarea name="benefit_if_closed" rows="2" class="form-control"></textarea>
            </div>
            <div>
                <label class="form-label">Hasil Pengujian Konsekuensi</label>
                <select name="test_result" class="form-control">
                    <option value="">-- Belum Diuji --</option>
                    <option value="dikecualikan_penuh">Dikecualikan Penuh</option>
                    <option value="dikecualikan_sebagian">Dikecualikan Sebagian</option>
                    <option value="dibuka">Dinyatakan Terbuka</option>
                </select>
            </div>
            <div>
                <label class="form-label">Jangka Waktu Pengecualian *</label>
                <input name="exclusion_period" type="text" required class="form-control">
            </div>
            <div>
                <label class="form-label">Nomor Penetapan Uji Konsekuensi</label>
                <input name="decision_number" type="text" class="form-control">
            </div>
            <button type="submit" class="btn-primary w-full">Simpan Klasifikasi</button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-4">
        @foreach ($items as $item)
            <div class="card-institutional p-5 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="font-mono text-xs font-bold text-rose-700">{{ $item->code }} &bull; {{ $item->year }} &bull; v{{ $item->version ?? 1 }}</span>
                        <h3 class="mt-1 font-heading text-sm font-bold text-navy-900">{{ $item->title }}</h3>
                        <p class="mt-1 text-xs text-slate-600"><strong>Dasar Hukum:</strong> {{ $item->legal_basis }}</p>
                        <p class="mt-1 text-xs text-slate-600"><strong>Jangka Waktu:</strong> {{ $item->exclusion_period }} &bull; <strong>Hasil Uji:</strong> {{ $item->test_result ?: 'Belum diisi' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.excluded.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                    </form>
                </div>

                {{-- Dokumen Pengecualian PDF --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[11px] font-bold tracking-wider text-slate-600 uppercase">Dokumen Pengecualian PDF (Admin)</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ([
                            'consequence_test_sheet' => 'Lembar Uji Konsekuensi',
                            'exclusion_decision' => 'Keputusan Klasifikasi',
                            'classification_change_decision' => 'Keputusan Perubahan Klasifikasi',
                        ] as $docKey => $docLabel)
                            @php
                                $activeDoc = $item->generatedDocuments->first(fn ($d) => $d->document_type->value === $docKey && $d->status === 'issued');
                            @endphp
                            @if ($activeDoc)
                                <a href="{{ route('admin.generated-documents.preview', $activeDoc) }}" target="_blank" class="btn-outline px-2 py-1 text-[11px]">Preview {{ $docLabel }}</a>
                                <a href="{{ route('admin.generated-documents.print', $activeDoc) }}" target="_blank" class="btn-primary px-2.5 py-1 text-[11px]">Cetak via Browser (v{{ $activeDoc->version }})</a>
                                <a href="{{ route('admin.generated-documents.download', $activeDoc) }}" class="btn-outline px-2 py-1 text-[11px]">Unduh PDF</a>
                            @else
                                <form method="POST" action="{{ route('admin.generated-documents.excluded.generate', [$item, $docKey]) }}" target="_blank" class="inline">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="preview">
                                    <button type="submit" class="btn-outline px-2 py-1 text-[11px] cursor-pointer">Preview {{ $docLabel }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.generated-documents.excluded.generate', [$item, $docKey]) }}" class="inline" onsubmit="return confirm('Terbitkan PDF resmi final untuk {{ $docLabel }}?')">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="issue">
                                    <button type="submit" class="btn-primary px-2.5 py-1 text-[11px] cursor-pointer">Terbitkan {{ $docLabel }}</button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Quick Update Form for Uji Konsekuensi & Perubahan Klasifikasi --}}
                <details class="rounded border border-slate-200 p-3 text-xs">
                    <summary class="cursor-pointer font-semibold text-navy-900">Lengkapi Data Uji Konsekuensi / Perubahan Klasifikasi</summary>
                    <form method="POST" action="{{ route('admin.excluded.update', $item) }}" class="mt-3 grid gap-2 sm:grid-cols-2">
                        @csrf @method('PUT')
                        <input name="responsible_unit" type="text" value="{{ $item->responsible_unit }}" placeholder="Unit Penguasa Informasi" class="form-control py-1.5 text-xs">
                        <input name="decision_number" type="text" value="{{ $item->decision_number }}" placeholder="Nomor Keputusan" class="form-control py-1.5 text-xs">
                        <select name="test_result" class="form-control py-1.5 text-xs">
                            <option value="">-- Hasil Uji Konsekuensi --</option>
                            <option value="dikecualikan_penuh" @selected($item->test_result === 'dikecualikan_penuh')>Dikecualikan Penuh</option>
                            <option value="dikecualikan_sebagian" @selected($item->test_result === 'dikecualikan_sebagian')>Dikecualikan Sebagian</option>
                            <option value="dibuka" @selected($item->test_result === 'dibuka')>Dibuka untuk Publik</option>
                        </select>
                        <input name="examiner_name" type="text" value="{{ $item->examiner_name }}" placeholder="Nama Pemeriksa / Tim Penguji" class="form-control py-1.5 text-xs">
                        <input name="previous_classification" type="text" value="{{ $item->previous_classification }}" placeholder="Klasifikasi Lama (untuk Perubahan)" class="form-control py-1.5 text-xs">
                        <input name="new_classification" type="text" value="{{ $item->new_classification }}" placeholder="Klasifikasi Baru (untuk Perubahan)" class="form-control py-1.5 text-xs">
                        <textarea name="classification_change_reason" rows="2" placeholder="Alasan Perubahan Klasifikasi..." class="form-control py-1.5 text-xs sm:col-span-2">{{ $item->classification_change_reason }}</textarea>
                        <div class="sm:col-span-2 text-right">
                            <button type="submit" class="btn-primary px-4 py-1.5 text-xs">Simpan Data Uji / Klasifikasi</button>
                        </div>
                    </form>
                </details>
            </div>
        @endforeach
        {{ $items->links() }}
    </div>
</div>
@endsection
