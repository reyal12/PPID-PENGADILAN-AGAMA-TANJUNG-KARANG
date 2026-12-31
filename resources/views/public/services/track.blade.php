@extends('layouts.public')
@section('title', 'Lacak Status Permohonan & Keberatan')

@section('content')
<x-page-header
    eyebrow="Pelacakan Aman"
    title="Lacak Status Permohonan &amp; Keberatan"
    subtitle="Masukkan Nomor Registrasi beserta Kode Akses unik yang tertera pada bukti registrasi Anda untuk memantau perkembangan layanan."
    :breadcrumbs="[['label' => 'Layanan'], ['label' => 'Lacak Permohonan']]"
/>

<section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="card-institutional p-6 sm:p-8">
        <form method="POST" action="{{ route('services.track.submit') }}" class="grid gap-4 sm:grid-cols-12">
            @csrf
            <div class="sm:col-span-6">
                <label for="registration_number" class="form-label">Nomor Registrasi <span class="text-rose-600">*</span></label>
                <input id="registration_number" name="registration_number" type="text" value="{{ old('registration_number', $registration_number ?? '') }}" required placeholder="Contoh: PPID-PATK-20261221-0001" class="form-control font-mono uppercase">
            </div>
            <div class="sm:col-span-4">
                <label for="access_token" class="form-label">Kode Akses Pelacakan <span class="text-rose-600">*</span></label>
                <input id="access_token" name="access_token" type="text" value="{{ old('access_token') }}" required placeholder="8 karakter kode akses" class="form-control font-mono uppercase">
            </div>
            <div class="flex items-end sm:col-span-2">
                <button type="submit" class="btn-primary w-full py-2.5">Lacak</button>
            </div>
        </form>
        <p class="mt-3 text-xs text-slate-500">
            Demi melindungi privasi pemohon, status permohonan hanya dapat dilihat menggunakan kombinasi Nomor Registrasi dan Kode Akses yang benar.
        </p>
    </div>

    @if ($searched && !$record)
        <div class="mt-6">
            <x-alert type="error" title="Data Tidak Ditemukan">
                Kombinasi Nomor Registrasi dan Kode Akses tidak cocok. Pastikan Anda memasukkan huruf dan angka sesuai bukti registrasi yang diterbitkan sistem.
            </x-alert>
        </div>
    @endif

    @if ($record)
        <div class="card-institutional mt-6 overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-surface-50 px-6 py-5">
                <div>
                    <p class="text-xs font-semibold text-slate-500">{{ $recordType === 'objection' ? 'Pengajuan Keberatan Informasi' : 'Permohonan Informasi Publik' }}</p>
                    <h2 class="font-mono text-lg font-bold text-navy-900">{{ $record->registration_number }}</h2>
                </div>
                <x-status-badge :status="$record->status" />
            </div>

            <div class="p-6">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Nama Pemohon</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $recordType === 'objection' ? $record->applicant_name : $record->applicant?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Tanggal Registrasi</dt>
                        <dd class="mt-1 text-slate-700">{{ $record->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-slate-500">{{ $recordType === 'objection' ? 'Alasan Keberatan' : 'Subjek Informasi Diminta' }}</dt>
                        <dd class="mt-1 text-slate-800">{{ $recordType === 'objection' ? $record->reason?->label : $record->request_subject }}</dd>
                    </div>
                    @if ($record->response_summary)
                        <div class="sm:col-span-2 rounded-lg border border-emerald-200 bg-emerald-50 p-4">
                            <dt class="text-xs font-bold text-emerald-800 uppercase">Tanggapan Resmi PPID</dt>
                            <dd class="mt-1 text-sm text-emerald-900">{{ $record->response_summary }}</dd>
                        </div>
                    @endif
                    @if ($recordType === 'request' && $record->rejection_reason)
                        <div class="sm:col-span-2 rounded-lg border border-rose-200 bg-rose-50 p-4">
                            <dt class="text-xs font-bold text-rose-800 uppercase">Alasan Penolakan</dt>
                            <dd class="mt-1 text-sm text-rose-900">{{ $record->rejection_reason }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <h3 class="font-heading text-sm font-bold text-navy-900">Riwayat Perubahan Status</h3>
                    <ol class="mt-4 space-y-4 border-l-2 border-royal-100 pl-5">
                        @foreach ($record->statusHistories as $hist)
                            <li class="relative">
                                <span class="absolute -left-[25px] top-1 h-3 w-3 rounded-full bg-navy-900 ring-4 ring-white"></span>
                                <p class="text-xs font-bold text-navy-900 uppercase">{{ str_replace('_', ' ', $hist->to_status) }}</p>
                                <p class="mt-0.5 text-xs text-slate-600">{{ $hist->note }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $hist->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    @endif
</section>
@endsection
