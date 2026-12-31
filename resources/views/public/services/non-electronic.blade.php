@extends('layouts.public')
@section('title', 'Formulir Non-Elektronik PPID')

@section('content')
<x-page-header
    eyebrow="Layanan Informasi"
    title="Formulir Non-Elektronik PPID"
    subtitle="Daftar formulir resmi yang disahkan untuk pengajuan permohonan informasi dan keberatan secara langsung melalui Meja Layanan PPID (PTSP)."
    :breadcrumbs="[['label' => 'Layanan'], ['label' => 'Formulir Non-Elektronik']]"
/>

<section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6">
        <x-alert type="info" title="Alternatif Pengajuan Daring">
            Selain mengunduh formulir cetak di bawah ini, Anda dapat langsung mengajukan <a href="{{ route('services.request.create') }}" class="font-semibold underline">Permohonan Informasi secara Online</a> atau <a href="{{ route('services.objection.create') }}" class="font-semibold underline">Pengajuan Keberatan secara Online</a>.
        </x-alert>
    </div>

    <div class="space-y-4">
        @forelse ($forms as $form)
            <div class="card-institutional flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                <div>
                    <span class="font-mono text-xs font-bold text-royal-600">{{ $form->document_number ?? 'FORM-PPID' }}</span>
                    <h2 class="mt-1 font-heading text-base font-bold text-navy-900">{{ $form->title }}</h2>
                    @if ($form->summary)
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $form->summary }}</p>
                    @endif
                </div>
                <div class="shrink-0">
                    @if ($form->file_path)
                        <a href="{{ route('documents.download', $form->slug) }}" class="btn-primary py-2 text-xs">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            <span>Unduh Formulir</span>
                        </a>
                    @else
                        <span class="inline-block rounded-lg border border-slate-200 bg-surface-50 px-3 py-2 text-xs text-slate-500">Menunggu unggahan berkas resmi</span>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state icon="file-down" title="Formulir belum tersedia" description="Administrator dapat mengunggah berkas formulir resmi melalui Dashboard Admin > Dokumen & Regulasi." />
        @endforelse
    </div>
</section>
@endsection
