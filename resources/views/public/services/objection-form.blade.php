@extends('layouts.public')
@section('title', 'Pengajuan Keberatan Informasi Publik')

@section('content')
<x-page-header
    eyebrow="Layanan Keberatan — Atasan PPID"
    title="Formulir Pengajuan Keberatan Informasi"
    subtitle="Pemohon informasi berhak mengajukan keberatan tertulis kepada Atasan PPID sesuai Pasal 35 Undang-Undang Nomor 14 Tahun 2008."
    :breadcrumbs="[['label' => 'Layanan'], ['label' => 'Pengajuan Keberatan']]"
/>

<section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    @if ($errors->any())
        <div class="mb-6">
            <x-alert type="error" title="Mohon periksa kembali isian formulir keberatan">
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        </div>
    @endif

    <form method="POST" action="{{ route('services.objection.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="hidden" aria-hidden="true">
            <label for="website_url_trap">Jangan isi kolom ini</label>
            <input id="website_url_trap" name="website_url_trap" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div class="card-institutional p-6 sm:p-8">
            <h2 class="font-heading text-base font-bold text-navy-900">1. Identitas Permohonan &amp; Pemohon</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="related_registration_number" class="form-label">Nomor Registrasi Permohonan Informasi Terkait <span class="text-rose-600">*</span></label>
                    <input id="related_registration_number" name="related_registration_number" type="text" value="{{ old('related_registration_number') }}" required placeholder="Contoh: PPID-PATK-20261221-0001" class="form-control font-mono uppercase">
                </div>
                <div>
                    <label for="applicant_name" class="form-label">Nama Lengkap Pemohon <span class="text-rose-600">*</span></label>
                    <input id="applicant_name" name="applicant_name" type="text" value="{{ old('applicant_name') }}" required class="form-control">
                </div>
                <div>
                    <label for="applicant_email" class="form-label">Email Aktif <span class="text-rose-600">*</span></label>
                    <input id="applicant_email" name="applicant_email" type="email" value="{{ old('applicant_email') }}" required class="form-control">
                </div>
                <div>
                    <label for="applicant_phone" class="form-label">Nomor Telepon / WhatsApp <span class="text-rose-600">*</span></label>
                    <input id="applicant_phone" name="applicant_phone" type="tel" value="{{ old('applicant_phone') }}" required class="form-control">
                </div>
                <div>
                    <label class="form-label">Diajukan Melalui Kuasa?</label>
                    <label class="mt-2 inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="has_proxy" value="1" data-toggle-target="obj-proxy-fields" @checked(old('has_proxy')) class="h-4 w-4 rounded border-slate-300 text-navy-900">
                        <span>Ya, menggunakan kuasa pemohon</span>
                    </label>
                </div>
                <div class="sm:col-span-2">
                    <label for="applicant_address" class="form-label">Alamat Lengkap <span class="text-rose-600">*</span></label>
                    <textarea id="applicant_address" name="applicant_address" rows="2" required class="form-control">{{ old('applicant_address') }}</textarea>
                </div>
            </div>

            <div id="obj-proxy-fields" class="mt-5 hidden grid gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2">
                <div>
                    <label for="proxy_name" class="form-label">Nama Kuasa Pemohon</label>
                    <input id="proxy_name" name="proxy_name" type="text" value="{{ old('proxy_name') }}" class="form-control">
                </div>
                <div>
                    <label for="proxy_phone" class="form-label">Telepon Kuasa</label>
                    <input id="proxy_phone" name="proxy_phone" type="tel" value="{{ old('proxy_phone') }}" class="form-control">
                </div>
            </div>
        </div>

        <div class="card-institutional p-6 sm:p-8">
            <h2 class="font-heading text-base font-bold text-navy-900">2. Alasan &amp; Uraian Keberatan</h2>
            <div class="mt-5 space-y-5">
                <div>
                    <label for="objection_reason_id" class="form-label">Alasan Pengajuan Keberatan (Pasal 35 UU KIP) <span class="text-rose-600">*</span></label>
                    <select id="objection_reason_id" name="objection_reason_id" required class="form-control">
                        <option value="">-- Pilih Alasan Keberatan --</option>
                        @foreach ($reasons as $reason)
                            <option value="{{ $reason->id }}" @selected(old('objection_reason_id') == $reason->id)>{{ $reason->code }} — {{ $reason->label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="case_position" class="form-label">Kasus Posisi <span class="text-rose-600">*</span></label>
                    <textarea id="case_position" name="case_position" rows="3" required minlength="15" placeholder="Jelaskan secara singkat duduk perkara keberatan Anda..." class="form-control">{{ old('case_position') }}</textarea>
                </div>

                <div>
                    <label for="chronology" class="form-label">Kronologi Kejadian <span class="text-rose-600">*</span> <span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">PDF</span></label>
                    <textarea id="chronology" name="chronology" rows="4" required minlength="15" placeholder="Uraikan kronologi pengajuan permohonan hingga timbulnya keberatan..." class="form-control">{{ old('chronology') }}</textarea>
                </div>

                <div>
                    <label for="applicant_demand" class="form-label">Permintaan / Tuntutan Pemohon <span class="text-rose-600">*</span> <span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">PDF</span></label>
                    <textarea id="applicant_demand" name="applicant_demand" rows="3" required minlength="10" placeholder="Jelaskan tindakan atau keputusan yang Anda mohonkan kepada Atasan PPID..." class="form-control">{{ old('applicant_demand') }}</textarea>
                </div>

                <div>
                    <label for="attachments" class="form-label">Lampiran Pendukung (Opsional)</label>
                    <input id="attachments" name="attachments[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" data-file-preview="obj-files-preview" class="form-control">
                    <p class="form-help">Maksimal 3 berkas (PDF, JPG, PNG, DOC/DOCX), masing-masing maks 3 MB.</p>
                    <p id="obj-files-preview" class="mt-1 text-xs font-semibold text-royal-600"></p>
                </div>
            </div>
        </div>

        <div class="card-institutional bg-surface-50 p-6 sm:p-8">
            <label class="flex items-start gap-3 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" name="statement_agreed" value="1" required class="mt-1 h-4 w-4 rounded border-slate-300 text-navy-900">
                <span>Saya menyatakan bahwa seluruh uraian pengajuan keberatan ini adalah benar dan diajukan dengan itikad baik sesuai ketentuan peraturan perundang-undangan.</span>
            </label>

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('home') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-primary px-7 py-3">
                    <x-icon name="shield-alert" class="h-4 w-4" />
                    <span>Kirim Pengajuan Keberatan</span>
                </button>
            </div>
        </div>
    </form>
</section>
@endsection
