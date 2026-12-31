@extends('layouts.public')
@section('title', 'Pencarian Informasi Publik')

@section('content')
<x-page-header
    eyebrow="Pencarian Terpadu"
    title="Cari Informasi Publik &amp; Regulasi"
    subtitle="Telusuri dokumen informasi publik, Daftar Informasi Publik (DIP), regulasi, dan pengumuman resmi Pengadilan Agama Tanjung Karang Kelas IA."
    :breadcrumbs="[['label' => 'Pencarian']]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <form action="{{ route('search') }}" method="GET" class="card-institutional p-5">
        <div class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-7">
                <label for="q" class="form-label">Kata Kunci</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Ketik judul dokumen, nomor regulasi, atau topik informasi..." class="form-control" required>
            </div>
            <div class="sm:col-span-3">
                <label for="kategori" class="form-label">Filter Kategori</label>
                <select id="kategori" name="kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end sm:col-span-2">
                <button type="submit" class="btn-primary w-full py-2.5">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>
            </div>
        </div>
    </form>

    @if ($q === '')
        <div class="mt-8">
            <x-empty-state icon="search" title="Masukkan kata kunci pencarian" description="Contoh pencarian: SK KMA, SOP, DIP, DIPA, laporan, atau formulir permohonan." />
        </div>
    @else
        @php
            $totalFound = $documents->count() + $dipItems->count() + $announcements->count() + $pages->count();
        @endphp

        <div class="mt-6 flex items-center justify-between">
            <p class="text-sm text-slate-600">
                Ditemukan <strong class="text-navy-900">{{ $totalFound }}</strong> hasil untuk kata kunci <strong class="text-navy-900">"{{ $q }}"</strong>.
            </p>
        </div>

        @if ($totalFound === 0)
            <div class="mt-6">
                <x-empty-state icon="search" title="Tidak ada hasil yang cocok" description="Coba gunakan kata kunci yang lebih umum atau ajukan permohonan informasi secara langsung jika informasi yang Anda cari belum tersedia di katalog.">
                    <a href="{{ route('services.request.create') }}" class="btn-primary">Ajukan Permohonan Informasi</a>
                </x-empty-state>
            </div>
        @else
            <div class="mt-6 space-y-8">
                @if ($documents->isNotEmpty())
                    <div>
                        <h2 class="font-heading text-lg font-bold text-navy-900">Dokumen &amp; Regulasi ({{ $documents->count() }})</h2>
                        <div class="mt-3 grid gap-4 md:grid-cols-2">
                            @foreach ($documents as $doc)
                                <div class="card-interactive p-5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="rounded bg-royal-50 px-2 py-0.5 font-semibold text-royal-600">{{ $doc->category?->name }}</span>
                                        <span class="text-slate-500">Tahun {{ $doc->year }}</span>
                                    </div>
                                    <h3 class="mt-2 font-heading text-base font-bold text-navy-900">
                                        <a href="{{ route('documents.show', $doc->slug) }}" class="hover:text-royal-600">{{ $doc->title }}</a>
                                    </h3>
                                    @if ($doc->summary)
                                        <p class="mt-1.5 text-xs text-slate-600">{{ $doc->summary }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($dipItems->isNotEmpty())
                    <div>
                        <h2 class="font-heading text-lg font-bold text-navy-900">Daftar Informasi Publik ({{ $dipItems->count() }})</h2>
                        <div class="mt-3 space-y-2.5">
                            @foreach ($dipItems as $dip)
                                <div class="card-institutional p-4">
                                    <span class="text-xs font-bold text-gold-600">{{ $dip->dip_number }}</span>
                                    <h3 class="text-sm font-bold text-navy-900">{{ $dip->information_type }}</h3>
                                    <p class="mt-1 text-xs text-slate-600">{{ $dip->summary }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($announcements->isNotEmpty())
                    <div>
                        <h2 class="font-heading text-lg font-bold text-navy-900">Pengumuman ({{ $announcements->count() }})</h2>
                        <div class="mt-3 space-y-2.5">
                            @foreach ($announcements as $ann)
                                <a href="{{ route('announcements.show', $ann->slug) }}" class="card-interactive block p-4">
                                    <p class="text-xs text-slate-500">{{ $ann->published_at?->translatedFormat('d F Y') }}</p>
                                    <h3 class="mt-1 text-sm font-bold text-navy-900">{{ $ann->title }}</h3>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    @endif
</section>
@endsection
