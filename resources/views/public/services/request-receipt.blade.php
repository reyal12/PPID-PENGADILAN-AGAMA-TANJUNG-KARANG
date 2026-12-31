@extends('layouts.public')
@section('title', 'Bukti Registrasi Permohonan Informasi')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="card-institutional overflow-hidden">
        <div class="bg-navy-900 px-6 py-6 text-white sm:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-300">
                    <x-icon name="check-circle" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gold-400 uppercase">Permohonan Teregistrasi</p>
                    <h1 class="font-heading text-xl font-bold">Bukti Pendaftaran Permohonan Informasi</h1>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="rounded-xl border-2 border-gold-400/60 bg-gold-100/50 p-5 text-center">
                <p class="text-xs font-semibold tracking-wider text-slate-600 uppercase">Nomor Registrasi Anda</p>
                <p class="mt-1 font-mono text-2xl font-extrabold text-navy-900">{{ $receipt['registration_number'] }}</p>

                <div class="mt-4 inline-block rounded-lg bg-white px-4 py-2.5 shadow-2xs ring-1 ring-slate-200">
                    <p class="text-[11px] font-semibold text-slate-500 uppercase">Kode Akses Pelacakan (Simpan dengan Aman)</p>
                    <p class="mt-0.5 font-mono text-lg font-extrabold tracking-widest text-royal-600">{{ $receipt['access_token'] }}</p>
                </div>
            </div>

            <dl class="mt-6 divide-y divide-slate-100 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Nama Pemohon</dt>
                    <dd class="font-semibold text-navy-900">{{ $receipt['applicant_name'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-800">{{ $receipt['applicant_email'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Subjek Informasi</dt>
                    <dd class="text-right font-medium text-slate-800">{{ $receipt['request_subject'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Waktu Registrasi</dt>
                    <dd class="text-slate-700">{{ $receipt['created_at'] }}</dd>
                </div>
            </dl>

            <div class="mt-6">
                <x-alert type="warning" title="Penting!">
                    Kode akses hanya ditampilkan satu kali pada halaman ini. Mohon cetak atau catat Nomor Registrasi dan Kode Akses Anda untuk melacak status permohonan.
                </x-alert>
            </div>

            <div class="no-print mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-6">
                <div class="flex flex-wrap gap-2">
                    @if (! empty($receipt['receipt_verification_code']))
                        <a href="{{ route('documents.public.download', $receipt['receipt_verification_code']) }}" class="btn-primary">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Unduh Bukti PDF Resmi</span>
                        </a>
                        <a href="{{ route('documents.public.preview', $receipt['receipt_verification_code']) }}" target="_blank" class="btn-outline">
                            <x-icon name="file-text" class="h-4 w-4" />
                            <span>Preview PDF</span>
                        </a>
                    @endif
                    <button type="button" onclick="window.print()" class="btn-outline">
                        <x-icon name="printer" class="h-4 w-4" />
                        <span>Cetak Halaman</span>
                    </button>
                </div>
                <a href="{{ route('services.track') }}" class="btn-outline">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Lacak Status Permohonan</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
