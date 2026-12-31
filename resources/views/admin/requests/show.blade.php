@extends('layouts.admin')
@section('title', 'Detail Permohonan ' . $item->registration_number)
@section('breadcrumb', 'Admin PPID / Permohonan / Detail')

@section('header-actions')
    <a href="{{ route('admin.requests.index') }}" class="btn-outline py-2 text-xs">Kembali ke Daftar</a>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="space-y-6 lg:col-span-7">
        <div class="card-institutional p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="font-mono text-lg font-bold text-navy-900">{{ $item->registration_number }}</p>
                    <p class="text-xs text-slate-500">Diterima pada {{ $item->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    @if (! empty($deadlineInfo) && $item->response_deadline && ! in_array($item->status->value, ['selesai', 'ditolak'], true))
                        <p class="mt-1 inline-flex items-center gap-1 rounded px-2 py-0.5 text-[11px] font-bold {{ $deadlineInfo['is_overdue'] ? 'bg-rose-100 text-rose-800' : ($deadlineInfo['is_due_soon'] ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                            Batas Layanan: {{ $item->response_deadline->translatedFormat('d M Y') }} &bull; {{ $deadlineInfo['label'] }}
                        </p>
                    @endif
                </div>
                <x-status-badge :status="$item->status" />
            </div>

            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Nama Pemohon</dt>
                    <dd class="mt-1 font-semibold text-navy-900">{{ $item->applicant?->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Kategori / Identitas</dt>
                    <dd class="mt-1 text-slate-700">{{ ucfirst($item->applicant?->type ?? 'perorangan') }} &bull; {{ $item->applicant?->identity_type }} ({{ $item->applicant?->identity_number_masked ?? '-' }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Email &amp; Telepon</dt>
                    <dd class="mt-1 text-slate-700">{{ $item->applicant?->email }} / {{ $item->applicant?->phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Metode &amp; Format</dt>
                    <dd class="mt-1 text-slate-700">{{ strtoupper($item->delivery_method) }} ({{ strtoupper($item->copy_format) }})</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-500">Alamat</dt>
                    <dd class="mt-1 text-slate-700">{{ $item->applicant?->address }}</dd>
                </div>
                <div class="sm:col-span-2 border-t border-slate-100 pt-4">
                    <dt class="text-xs font-semibold text-slate-500">Subjek Informasi</dt>
                    <dd class="mt-1 font-semibold text-navy-900">{{ $item->request_subject }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-500">Rincian Informasi yang Diminta</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-700">{{ $item->details }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-500">Tujuan Penggunaan Informasi</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-700">{{ $item->purpose }}</dd>
                </div>
            </dl>

            {{-- Private Protected Files --}}
            <div class="mt-6 border-t border-slate-100 pt-5">
                <h3 class="text-xs font-bold tracking-wider text-slate-500 uppercase">Berkas Lampiran (Penyimpanan Privat Terproteksi)</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if ($item->applicant?->identity_card_path)
                        <a href="{{ route('admin.requests.identity', $item) }}" class="btn-outline py-1.5 text-xs">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>Unduh Kartu Identitas</span>
                        </a>
                    @endif
                    @if ($item->power_of_attorney_path)
                        <a href="{{ route('admin.requests.power-of-attorney', $item) }}" class="btn-outline py-1.5 text-xs">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>Unduh Surat Kuasa</span>
                        </a>
                    @endif
                    @foreach ($item->attachments as $att)
                        <a href="{{ route('admin.requests.attachment', [$item, $att]) }}" class="btn-outline py-1.5 text-xs">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>{{ $att->original_name }}</span>
                        </a>
                    @endforeach
                    @if (!$item->applicant?->identity_card_path && $item->attachments->isEmpty())
                        <p class="text-xs text-slate-500">Tidak ada lampiran berkas yang diunggah pemohon.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Dokumen PDF Resmi Permohonan --}}
        <div class="card-institutional p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Dokumen PDF Resmi Permohonan</h2>
                    <p class="text-xs text-slate-500">Terbitkan, pratinjau, unduh, atau cetak bukti administrasi resmi berbasis snapshot database.</p>
                </div>
                <a href="{{ route('admin.generated-documents.index', ['q' => $item->registration_number]) }}" class="text-xs font-semibold text-royal-600 hover:underline">Lihat di Arsip</a>
            </div>

            @php
                $docButtons = [
                    ['type' => 'application_form', 'label' => 'Formulir Permohonan', 'adminOnly' => false],
                    ['type' => 'application_receipt', 'label' => 'Tanda Bukti Permohonan', 'adminOnly' => false],
                    ['type' => 'completeness_request', 'label' => 'Surat Permintaan Kelengkapan', 'adminOnly' => false],
                    ['type' => 'written_notification', 'label' => 'Pemberitahuan Tertulis', 'adminOnly' => false],
                    ['type' => 'rejection_letter', 'label' => 'Surat Penolakan (Admin)', 'adminOnly' => true],
                    ['type' => 'information_delivery_proof', 'label' => 'Bukti Penyerahan Informasi', 'adminOnly' => false],
                ];
                $isAdminAuthorizer = auth()->user()->canAuthorizeOfficialDocuments();
            @endphp

            <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                @foreach ($docButtons as $btn)
                    @php
                        $activeDoc = $item->generatedDocuments->first(fn ($d) => $d->document_type->value === $btn['type'] && $d->status === 'issued');
                        $draftDoc = $item->generatedDocuments->first(fn ($d) => $d->document_type->value === $btn['type'] && $d->status === 'draft');
                        $disabled = $btn['adminOnly'] && ! $isAdminAuthorizer;
                    @endphp
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold text-navy-900">{{ $btn['label'] }}</p>
                            @if ($activeDoc)
                                <span class="rounded bg-emerald-100 px-1.5 py-0.5 font-mono text-[10px] font-bold text-emerald-800">Final v{{ $activeDoc->version }}</span>
                            @elseif ($draftDoc)
                                <span class="rounded bg-amber-100 px-1.5 py-0.5 font-mono text-[10px] font-bold text-amber-800">Draft</span>
                            @endif
                        </div>

                        @if ($activeDoc)
                            <p class="mt-1 font-mono text-[11px] text-slate-600">{{ $activeDoc->document_number }}</p>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <a href="{{ route('admin.generated-documents.preview', $activeDoc) }}" target="_blank" class="btn-outline px-2 py-1 text-[11px]">Preview</a>
                                <a href="{{ route('admin.generated-documents.download', $activeDoc) }}" class="btn-outline px-2 py-1 text-[11px]">Unduh PDF</a>
                                <a href="{{ route('admin.generated-documents.print', $activeDoc) }}" target="_blank" class="btn-primary px-2 py-1 text-[11px]">Cetak via Browser</a>
                            </div>
                            @if ($isAdminAuthorizer)
                                <form method="POST" action="{{ route('admin.generated-documents.request.generate', [$item, $btn['type']]) }}" class="mt-2 flex gap-1" onsubmit="return confirm('Terbitkan versi baru? Dokumen lama akan ditandai Digantikan dan tetap diarsipkan.')">
                                    @csrf
                                    <input type="text" name="reissue_reason" required minlength="5" placeholder="Alasan terbit ulang..." class="form-control py-1 text-[11px]">
                                    <button type="submit" class="rounded bg-amber-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-amber-700 cursor-pointer">Terbit Ulang</button>
                                </form>
                            @endif
                        @elseif ($disabled)
                            <p class="mt-1 text-[11px] text-slate-400">Hanya dapat diterbitkan oleh Admin / Pejabat PPID.</p>
                        @else
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <form method="POST" action="{{ route('admin.generated-documents.request.generate', [$item, $btn['type']]) }}" target="_blank">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="preview">
                                    <button type="submit" class="btn-outline px-2 py-1 text-[11px] cursor-pointer">Preview</button>
                                </form>
                                <form method="POST" action="{{ route('admin.generated-documents.request.generate', [$item, $btn['type']]) }}">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="draft">
                                    <button type="submit" class="btn-outline px-2 py-1 text-[11px] cursor-pointer">Simpan Draft</button>
                                </form>
                                <form method="POST" action="{{ route('admin.generated-documents.request.generate', [$item, $btn['type']]) }}" onsubmit="return confirm('Terbitkan dokumen final? Setelah diterbitkan, isi dokumen terkunci sebagai snapshot resmi dan tidak dapat diubah.')">
                                    @csrf
                                    <input type="hidden" name="doc_action" value="issue">
                                    <button type="submit" class="btn-primary px-2 py-1 text-[11px] cursor-pointer">Terbitkan Final</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($item->generatedDocuments->isNotEmpty())
                <div class="mt-5 border-t border-slate-100 pt-4">
                    <h3 class="text-xs font-bold tracking-wider text-slate-500 uppercase">Riwayat Penerbitan Dokumen ({{ $item->generatedDocuments->count() }})</h3>
                    <div class="mt-2 space-y-2">
                        @foreach ($item->generatedDocuments as $gdoc)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded border border-slate-100 px-3 py-2 text-xs">
                                <div>
                                    <span class="font-mono font-bold text-navy-900">{{ $gdoc->document_number }}</span>
                                    <span class="text-slate-500">&bull; {{ $gdoc->document_type->label() }} (v{{ $gdoc->version }})</span>
                                    <span class="ml-1 rounded px-1.5 py-0.5 text-[10px] font-bold {{ $gdoc->status === 'issued' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">{{ $gdoc->statusLabel() }}</span>
                                    <p class="text-[11px] text-slate-400">{{ $gdoc->issuer_name }} &bull; {{ $gdoc->issued_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                </div>
                                <div class="flex gap-1.5">
                                    <a href="{{ route('admin.generated-documents.preview', $gdoc) }}" target="_blank" class="text-royal-600 hover:underline">Preview</a>
                                    <a href="{{ route('admin.generated-documents.download', $gdoc) }}" class="text-royal-600 hover:underline">Unduh</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Status History Timeline --}}
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Riwayat Perubahan Status</h2>
            <ol class="mt-4 space-y-4 border-l-2 border-royal-100 pl-5">
                @foreach ($item->statusHistories as $hist)
                    <li class="relative">
                        <span class="absolute -left-[25px] top-1 h-3 w-3 rounded-full bg-navy-900 ring-4 ring-white"></span>
                        <p class="text-xs font-bold text-navy-900 uppercase">{{ str_replace('_', ' ', $hist->to_status) }}</p>
                        <p class="mt-0.5 text-xs text-slate-600">{{ $hist->note }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $hist->actor?->name ?? 'Sistem' }} &bull; {{ $hist->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Right Column: Process / Update Status --}}
    <div class="lg:col-span-5">
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Tindak Lanjut, Biaya &amp; Data PDF Resmi</h2>
            <form method="POST" action="{{ route('admin.requests.status', $item) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="status" class="form-label">Status Permohonan <span class="text-rose-600">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            @foreach ($statuses as $st)
                                <option value="{{ $st->value }}" @selected($item->status === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="decision_type" class="form-label">Keputusan Pemberitahuan</label>
                        <select id="decision_type" name="decision_type" class="form-control">
                            <option value="">-- Pilih Keputusan --</option>
                            <option value="diberikan" @selected($item->decision_type === 'diberikan')>Informasi Diberikan</option>
                            <option value="diberikan_sebagian" @selected($item->decision_type === 'diberikan_sebagian')>Diberikan Sebagian</option>
                            <option value="belum_tersedia" @selected($item->decision_type === 'belum_tersedia')>Informasi Belum Tersedia</option>
                            <option value="tidak_dikuasai" @selected($item->decision_type === 'tidak_dikuasai')>Informasi Tidak Dikuasai</option>
                            <option value="ditolak" @selected($item->decision_type === 'ditolak')>Informasi Ditolak</option>
                            <option value="diperpanjang" @selected($item->decision_type === 'diperpanjang')>Waktu Diperpanjang</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="note" class="form-label">Catatan Riwayat Status <span class="text-rose-600">*</span> <span class="ml-1 rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-bold text-slate-700">Internal</span></label>
                    <input id="note" name="note" type="text" required minlength="5" value="{{ old('note') }}" placeholder="Wajib diisi — contoh: Berkas lengkap, sedang dikoordinasikan" class="form-control">
                    @error('note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="response_summary" class="form-label">Ringkasan Tanggapan / Pemberitahuan Tertulis <span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">PDF</span></label>
                    <textarea id="response_summary" name="response_summary" rows="3" class="form-control">{{ old('response_summary', $item->response_summary) }}</textarea>
                    @error('response_summary') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="copying_cost" class="form-label">Biaya Penyalinan (Rp) <span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">PDF</span></label>
                        <input id="copying_cost" name="copying_cost" type="number" min="0" step="1" value="{{ old('copying_cost', $item->copying_cost ?? 0) }}" class="form-control">
                        <p class="form-help">{{ \App\Support\Terbilang::describeCost($item->copying_cost ?? 0)['display'] }}</p>
                        @error('copying_cost') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="delivery_cost" class="form-label">Biaya Pengiriman (Rp) <span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">PDF</span></label>
                        <input id="delivery_cost" name="delivery_cost" type="number" min="0" step="1" value="{{ old('delivery_cost', $item->delivery_cost ?? 0) }}" class="form-control">
                        <p class="form-help">{{ \App\Support\Terbilang::describeCost($item->delivery_cost ?? 0)['display'] }}</p>
                        @error('delivery_cost') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="rounded border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                    @php $totalCostInfo = \App\Support\Terbilang::describeCost(((int) ($item->copying_cost ?? 0)) + ((int) ($item->delivery_cost ?? 0))); @endphp
                    <strong>Total Biaya Tersimpan:</strong> {{ $totalCostInfo['formatted'] }}<br>
                    <span class="text-slate-600">Terbilang: <em>{{ $totalCostInfo['words'] }}</em>@if ($totalCostInfo['is_free']) ({{ $totalCostInfo['note'] }})@endif</span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="extension_deadline" class="form-label">Batas Perpanjangan (jika diperpanjang)</label>
                        <input id="extension_deadline" name="extension_deadline" type="date" value="{{ old('extension_deadline', $item->extension_deadline?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div>
                        <label for="extension_reason" class="form-label">Alasan Perpanjangan</label>
                        <input id="extension_reason" name="extension_reason" type="text" value="{{ old('extension_reason', $item->extension_reason) }}" class="form-control">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="information_granted" class="form-label">Informasi yang Diberikan</label>
                        <textarea id="information_granted" name="information_granted" rows="2" class="form-control">{{ old('information_granted', $item->information_granted) }}</textarea>
                    </div>
                    <div>
                        <label for="information_denied" class="form-label">Informasi yang Tidak Diberikan</label>
                        <textarea id="information_denied" name="information_denied" rows="2" class="form-control">{{ old('information_denied', $item->information_denied) }}</textarea>
                    </div>
                </div>

                <div>
                    <label for="missing_requirements" class="form-label">Kekurangan Data/Dokumen (Untuk Surat Kelengkapan)</label>
                    <textarea id="missing_requirements" name="missing_requirements" rows="2" class="form-control" placeholder="Isi jika pemohon perlu melengkapi berkas...">{{ old('missing_requirements', $item->missing_requirements) }}</textarea>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="completeness_deadline" class="form-label">Batas Perbaikan</label>
                        <input id="completeness_deadline" name="completeness_deadline" type="date" value="{{ old('completeness_deadline', $item->completeness_deadline?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div>
                        <label for="pickup_deadline" class="form-label">Batas Pengambilan</label>
                        <input id="pickup_deadline" name="pickup_deadline" type="date" value="{{ old('pickup_deadline', $item->pickup_deadline?->format('Y-m-d')) }}" class="form-control">
                    </div>
                </div>

                <div class="rounded border border-rose-100 bg-rose-50/40 p-3 space-y-3">
                    <p class="text-[11px] font-bold text-rose-800 uppercase">Khusus Penolakan / Pengecualian</p>
                    <div>
                        <label for="rejection_reason" class="form-label">Alasan Penolakan</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="2" class="form-control">{{ old('rejection_reason', $item->rejection_reason) }}</textarea>
                    </div>
                    <div>
                        <label for="rejection_legal_basis" class="form-label">Dasar Hukum Pengecualian</label>
                        <textarea id="rejection_legal_basis" name="rejection_legal_basis" rows="2" class="form-control" placeholder="Contoh: Pasal 17 huruf h UU No. 14 Tahun 2008">{{ old('rejection_legal_basis', $item->rejection_legal_basis) }}</textarea>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <div>
                            <label for="consequence_test_number" class="form-label">No. Uji Konsekuensi</label>
                            <input id="consequence_test_number" name="consequence_test_number" type="text" value="{{ old('consequence_test_number', $item->consequence_test_number) }}" class="form-control">
                        </div>
                        <div>
                            <label for="exclusion_period" class="form-label">Jangka Waktu Pengecualian</label>
                            <input id="exclusion_period" name="exclusion_period" type="text" value="{{ old('exclusion_period', $item->exclusion_period) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="delivered_to" class="form-label">Nama Penerima Informasi</label>
                        <input id="delivered_to" name="delivered_to" type="text" value="{{ old('delivered_to', $item->delivered_to) }}" placeholder="Untuk Bukti Penyerahan" class="form-control">
                    </div>
                    <div>
                        <label for="delivery_notes" class="form-label">Catatan Penyerahan</label>
                        <input id="delivery_notes" name="delivery_notes" type="text" value="{{ old('delivery_notes', $item->delivery_notes) }}" class="form-control">
                    </div>
                </div>

                <div>
                    <label for="response_file" class="form-label">Unggah Berkas Jawaban / Dokumen (Opsional)</label>
                    <input id="response_file" name="response_file" type="file" accept=".pdf,.doc,.docx,.zip" class="form-control">
                    @if ($item->response_file_path)
                        <a href="{{ route('admin.requests.response', $item) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-royal-600 hover:underline">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>Unduh berkas jawaban tersimpan</span>
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary w-full py-2.5">Simpan Data &amp; Status Permohonan</button>
            </form>
        </div>
    </div>
</div>
@endsection
