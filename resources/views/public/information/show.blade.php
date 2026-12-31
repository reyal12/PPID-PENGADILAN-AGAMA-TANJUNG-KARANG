@extends('layouts.public')
@section('title', $document->title)

@section('content')
<x-page-header
    :eyebrow="$document->category?->name ?? 'Dokumen Publik'"
    :title="$document->title"
    :subtitle="$document->document_number ? 'Nomor Dokumen: ' . $document->document_number : null"
    :breadcrumbs="[['label' => 'Informasi Publik', 'url' => route('information.dip')], ['label' => $document->category?->name ?? 'Dokumen'], ['label' => 'Detail']]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="card-institutional p-6 sm:p-8">
                <h2 class="font-heading text-lg font-bold text-navy-900">Ringkasan Informasi</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ $document->summary ?? 'Dokumen resmi publikasi PPID Pengadilan Agama Tanjung Karang Kelas IA.' }}</p>

                <dl class="mt-6 grid gap-4 border-t border-slate-200 pt-6 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Kategori</dt>
                        <dd class="mt-1 font-semibold text-navy-900">{{ $document->category?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Nomor Dokumen</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $document->document_number ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Unit Penanggung Jawab</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $document->responsible_unit ?? 'PPID PA Tanjung Karang Kelas IA' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Tanggal Publikasi</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $document->published_date?->translatedFormat('d F Y') ?? $document->year }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Bentuk Informasi</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $document->information_format }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-slate-500">Jangka Waktu Penyimpanan</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $document->retention_period ?? 'Selama berlaku' }}</dd>
                    </div>
                </dl>

                <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-6">
                    @if ($document->file_path)
                        <a href="{{ route('documents.download', $document->slug) }}" class="btn-primary">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Unduh Berkas ({{ $document->formattedSize() }})</span>
                        </a>
                    @else
                        <x-alert type="info" title="Berkas Elektronik Belum Diunggah">
                            Referensi dokumen ini telah tercatat dalam katalog. Apabila Anda membutuhkan salinan resmi, silakan ajukan melalui formulir permohonan informasi atau hubungi meja layanan PPID.
                        </x-alert>
                    @endif
                </div>
            </div>
        </div>

        <aside class="space-y-4 lg:col-span-4">
            <div class="card-institutional p-5">
                <h3 class="font-heading text-sm font-bold text-navy-900">Dokumen Terkait</h3>
                <div class="mt-3 space-y-3">
                    @forelse ($related as $item)
                        <a href="{{ route('documents.show', $item->slug) }}" class="block rounded-lg border border-slate-100 p-3 transition hover:border-royal-500/30 hover:bg-royal-50">
                            <p class="text-xs font-bold text-navy-900">{{ $item->title }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">Tahun {{ $item->year }}</p>
                        </a>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada dokumen terkait lainnya.</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
