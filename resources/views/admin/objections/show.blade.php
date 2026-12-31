@extends('layouts.admin')
@section('title', 'Detail Keberatan ' . $objection->registration_number)
@section('breadcrumb', 'Admin PPID / Keberatan / Detail')

@section('header-actions')
    <a href="{{ route('admin.objections.index') }}" class="btn-outline py-2 text-xs">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="space-y-6 lg:col-span-7">
        <div class="card-institutional p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="font-mono text-lg font-bold text-navy-900">{{ $objection->registration_number }}</p>
                    <p class="text-xs text-slate-500">Permohonan Terkait: <strong class="font-mono">{{ $objection->related_registration_number }}</strong></p>
                    @if (! empty($deadlineInfo) && $objection->response_deadline && ! in_array($objection->status->value, ['selesai', 'ditolak'], true))
                        <p class="mt-1 inline-flex rounded px-2 py-0.5 text-[11px] font-bold {{ $deadlineInfo['is_overdue'] ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                            Batas Tanggapan: {{ $objection->response_deadline->translatedFormat('d M Y') }} &bull; {{ $deadlineInfo['label'] }}
                        </p>
                    @endif
                </div>
                <x-status-badge :status="$objection->status" />
            </div>

            <dl class="mt-5 space-y-4 text-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Pemohon</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $objection->applicant_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Kontak</dt>
                        <dd class="mt-1 text-slate-700">{{ $objection->applicant_email }} / {{ $objection->applicant_phone }}</dd>
                    </div>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Alasan Keberatan</dt>
                    <dd class="mt-1 font-medium text-navy-900">{{ $objection->reason?->code }} — {{ $objection->reason?->label }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Kasus Posisi</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-700">{{ $objection->case_position }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Kronologi</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-700">{{ $objection->chronology }}</dd>
                </div>
            </dl>
        </div>

        {{-- Dokumen Keberatan PDF --}}
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Dokumen Keberatan PDF Resmi</h2>
            @php
                $objButtons = [
                    ['type' => 'objection_form', 'label' => 'Formulir Keberatan', 'adminOnly' => false],
                    ['type' => 'objection_receipt', 'label' => 'Tanda Terima Keberatan', 'adminOnly' => false],
                    ['type' => 'superior_response', 'label' => 'Tanggapan Keberatan (Admin)', 'adminOnly' => true],
                ];
                $isAdminAuthorizer = auth()->user()->canAuthorizeOfficialDocuments();
            @endphp
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                @foreach ($objButtons as $btn)
                    @php
                        $activeDoc = $objection->generatedDocuments->first(fn ($d) => $d->document_type->value === $btn['type'] && $d->status === 'issued');
                        $draftDoc = $objection->generatedDocuments->first(fn ($d) => $d->document_type->value === $btn['type'] && $d->status === 'draft');
                        $disabled = $btn['adminOnly'] && ! $isAdminAuthorizer;
                    @endphp
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3">
                        <div class="flex items-center justify-between gap-1">
                            <p class="text-xs font-bold text-navy-900">{{ $btn['label'] }}</p>
                            @if ($activeDoc)
                                <span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">v{{ $activeDoc->version }}</span>
                            @elseif ($draftDoc)
                                <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-800">Draft</span>
                            @endif
                        </div>
                        @if ($activeDoc)
                            <p class="mt-1 font-mono text-[10px] text-slate-600">{{ $activeDoc->document_number }}</p>
                            <div class="mt-2 flex flex-wrap gap-1">
                                <a href="{{ route('admin.generated-documents.preview', $activeDoc) }}" target="_blank" class="btn-outline px-2 py-1 text-[11px]">Preview</a>
                                <a href="{{ route('admin.generated-documents.download', $activeDoc) }}" class="btn-outline px-2 py-1 text-[11px]">Unduh</a>
                                <a href="{{ route('admin.generated-documents.print', $activeDoc) }}" target="_blank" class="btn-primary px-2 py-1 text-[11px]">Cetak via Browser</a>
                            </div>
                        @elseif ($disabled)
                            <p class="mt-1 text-[11px] text-slate-400">Khusus Admin / Atasan PPID.</p>
                        @else
                            <div class="mt-2 flex flex-wrap gap-1">
                                <form method="POST" action="{{ route('admin.generated-documents.objection.generate', [$objection, $btn['type']]) }}" target="_blank">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="preview">
                                    <button type="submit" class="btn-outline px-2 py-1 text-[11px] cursor-pointer">Preview</button>
                                </form>
                                <form method="POST" action="{{ route('admin.generated-documents.objection.generate', [$objection, $btn['type']]) }}">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="draft">
                                    <button type="submit" class="btn-outline px-2 py-1 text-[11px] cursor-pointer">Draft</button>
                                </form>
                                <form method="POST" action="{{ route('admin.generated-documents.objection.generate', [$objection, $btn['type']]) }}" onsubmit="return confirm('Terbitkan dokumen final? Dokumen yang sudah terbit tidak dapat diubah.')">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="issue">
                                    <button type="submit" class="btn-primary px-2 py-1 text-[11px] cursor-pointer">Terbitkan Final</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Riwayat Status Keberatan</h2>
            <ol class="mt-4 space-y-4 border-l-2 border-royal-100 pl-5">
                @foreach ($objection->statusHistories as $hist)
                    <li class="relative">
                        <span class="absolute -left-[25px] top-1 h-3 w-3 rounded-full bg-navy-900 ring-4 ring-white"></span>
                        <p class="text-xs font-bold text-navy-900 uppercase">{{ $hist->to_status }}</p>
                        <p class="mt-0.5 text-xs text-slate-600">{{ $hist->note }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $hist->actor?->name ?? 'Sistem' }} &bull; {{ $hist->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <div class="lg:col-span-5">
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Tanggapan Atasan PPID</h2>
            <form method="POST" action="{{ route('admin.objections.status', $objection) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="status" class="form-label">Status Penanganan</label>
                        <select id="status" name="status" class="form-control" required>
                            @foreach ($statuses as $st)
                                <option value="{{ $st->value }}" @selected($objection->status === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="decision_type" class="form-label">Keputusan Keberatan</label>
                        <select id="decision_type" name="decision_type" class="form-control">
                            <option value="">-- Pilih Keputusan --</option>
                            <option value="diterima" @selected($objection->decision_type === 'diterima')>Keberatan Diterima</option>
                            <option value="diterima_sebagian" @selected($objection->decision_type === 'diterima_sebagian')>Diterima Sebagian</option>
                            <option value="ditolak" @selected($objection->decision_type === 'ditolak')>Keberatan Ditolak</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="note" class="form-label">Catatan Proses <span class="text-rose-600">*</span> <span class="ml-1 rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-bold text-slate-700">Internal</span></label>
                    <input id="note" name="note" type="text" required minlength="5" value="{{ old('note') }}" class="form-control">
                    @error('note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="examination_result" class="form-label">Hasil Pemeriksaan Atasan PPID</label>
                    <textarea id="examination_result" name="examination_result" rows="3" class="form-control">{{ old('examination_result', $objection->examination_result) }}</textarea>
                </div>
                <div>
                    <label for="legal_basis" class="form-label">Dasar Hukum Tanggapan</label>
                    <textarea id="legal_basis" name="legal_basis" rows="2" class="form-control">{{ old('legal_basis', $objection->legal_basis) }}</textarea>
                </div>
                <div>
                    <label for="follow_up_action" class="form-label">Tindakan Lanjutan</label>
                    <textarea id="follow_up_action" name="follow_up_action" rows="2" class="form-control">{{ old('follow_up_action', $objection->follow_up_action) }}</textarea>
                </div>
                <div>
                    <label for="response_summary" class="form-label">Ringkasan Tanggapan Tertulis</label>
                    <textarea id="response_summary" name="response_summary" rows="3" class="form-control">{{ old('response_summary', $objection->response_summary) }}</textarea>
                </div>
                <div>
                    <label for="response_file" class="form-label">Lampiran Surat Tanggapan (PDF)</label>
                    <input id="response_file" name="response_file" type="file" accept=".pdf,.doc,.docx" class="form-control">
                    @if ($objection->response_file_path)
                        <a href="{{ route('admin.objections.response', $objection) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-royal-600 hover:underline">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>Unduh lampiran tanggapan tersimpan</span>
                        </a>
                    @endif
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">Simpan Tanggapan Keberatan</button>
            </form>
        </div>
    </div>
</div>
@endsection
