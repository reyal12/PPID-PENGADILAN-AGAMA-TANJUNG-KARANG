@extends('layouts.public')
@section('title', 'Verifikasi Keaslian Dokumen Resmi PPID')

@section('content')
<section class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="card-institutional overflow-hidden">
        @if ($document && $document->isValid())
            <div class="bg-emerald-800 px-6 py-6 text-white">
                <p class="text-xs font-semibold tracking-wider text-emerald-200 uppercase">Hasil Verifikasi Dokumen Resmi</p>
                <h1 class="mt-1 font-heading text-xl font-bold">Dokumen Terverifikasi &amp; Sah</h1>
            </div>
        @elseif ($document)
            <div class="bg-amber-700 px-6 py-6 text-white">
                <p class="text-xs font-semibold tracking-wider text-amber-200 uppercase">Hasil Verifikasi Dokumen Resmi</p>
                <h1 class="mt-1 font-heading text-xl font-bold">Dokumen {{ $document->statusLabel() }}</h1>
            </div>
        @else
            <div class="bg-rose-800 px-6 py-6 text-white">
                <p class="text-xs font-semibold tracking-wider text-rose-200 uppercase">Hasil Verifikasi Dokumen Resmi</p>
                <h1 class="mt-1 font-heading text-xl font-bold">Dokumen Tidak Ditemukan / Tidak Valid</h1>
            </div>
        @endif

        <div class="p-6 sm:p-8">
            @if ($document)
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Status Dokumen</dt>
                        <dd class="font-bold {{ $document->isValid() ? 'text-emerald-700' : 'text-amber-700' }}">{{ $document->statusLabel() }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Jenis Dokumen</dt>
                        <dd class="text-right font-semibold text-navy-900">{{ $document->document_type->label() }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Nomor Dokumen</dt>
                        <dd class="font-mono font-bold text-navy-900">{{ $document->document_number }}</dd>
                    </div>
                    @if ($document->registration_number)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-slate-500">Nomor Registrasi (Disamarkan)</dt>
                            <dd class="font-mono font-semibold text-slate-800">{{ $document->maskedRegistrationNumber() }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Tanggal Penerbitan</dt>
                        <dd class="text-slate-800">{{ $document->issued_at->translatedFormat('d F Y, H:i') }} WIB (Versi {{ $document->version }})</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Instansi Penerbit</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $document->snapshot_data['institution_name'] ?? 'Pengadilan Agama Tanjung Karang Kelas IA' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Kode Verifikasi</dt>
                        <dd class="font-mono text-xs font-bold text-navy-900">{{ $document->verification_code }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3">
                        <dt class="text-slate-500">Sidik Jari Digital (SHA-256)</dt>
                        <dd class="break-all rounded bg-slate-50 p-2 font-mono text-[11px] text-slate-700">{{ $document->file_hash }}</dd>
                    </div>
                </dl>

                @if (! $document->isValid() && $document->cancellation_reason)
                    <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                        <strong>Keterangan Status:</strong> {{ $document->cancellation_reason }}
                    </div>
                @endif

                <p class="mt-5 text-xs text-slate-500">
                    Demi perlindungan data pribadi, halaman verifikasi ini tidak menampilkan NIK, alamat lengkap, lampiran identitas, maupun kode akses pemohon.
                </p>
            @else
                <p class="text-sm text-slate-700">
                    Kode verifikasi <span class="font-mono font-bold">{{ $code }}</span> tidak terdaftar dalam arsip dokumen resmi Portal PPID Pengadilan Agama Tanjung Karang Kelas IA.
                </p>
            @endif

            <div class="mt-6 border-t border-slate-100 pt-4">
                <a href="{{ route('home') }}" class="btn-outline text-xs">Kembali ke Beranda PPID</a>
            </div>
        </div>
    </div>
</section>
@endsection
