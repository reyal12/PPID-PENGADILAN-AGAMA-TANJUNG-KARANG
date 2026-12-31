@extends('layouts.public')
@section('title', $activeCategory ? $activeCategory->name : 'Regulasi & SOP PPID')

@section('content')
<x-page-header
    eyebrow="Regulasi &amp; Pedoman"
    :title="$activeCategory ? $activeCategory->name : 'Regulasi, Pedoman, SOP &amp; SK PPID'"
    :subtitle="$activeCategory ? $activeCategory->description : 'Kumpulan dasar hukum, Surat Keputusan PPID, Standar Operasional Prosedur (SOP), dan pedoman keterbukaan informasi publik.'"
    :breadcrumbs="[['label' => 'Regulasi', 'url' => route('regulations.index')], ...($activeCategory ? [['label' => $activeCategory->name]] : [])]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('regulations.index') }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ !$activeCategory ? 'bg-navy-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-royal-50' }}">
            Semua Regulasi
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('regulations.category', $cat->slug) }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeCategory?->id === $cat->id ? 'bg-navy-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-royal-50' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <form method="GET" class="card-institutional mb-6 p-4">
        <div class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-7">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul regulasi, nomor SK, atau SOP..." class="form-control">
            </div>
            <div class="sm:col-span-3">
                <select name="year" class="form-control">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected(request('year') == $y)>Tahun {{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
            </div>
        </div>
    </form>

    @if ($documents->isEmpty())
        <x-empty-state icon="scale" title="Belum ada regulasi yang cocok" description="Dokumen regulasi akan tampil setelah ditambahkan melalui Dashboard Admin." />
    @else
        <div class="space-y-4">
            @foreach ($documents as $doc)
                <article class="card-interactive flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded bg-royal-50 px-2.5 py-0.5 font-semibold text-royal-600">{{ $doc->category?->name }}</span>
                            @if ($doc->document_number)
                                <span class="font-mono font-semibold text-slate-600">{{ $doc->document_number }}</span>
                            @endif
                            <span class="text-slate-400">&bull; Tahun {{ $doc->year }}</span>
                        </div>
                        <h2 class="mt-2 font-heading text-base font-bold text-navy-900">
                            <a href="{{ route('documents.show', $doc->slug) }}" class="hover:text-royal-600">{{ $doc->title }}</a>
                        </h2>
                        @if ($doc->summary)
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $doc->summary }}</p>
                        @endif
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('documents.show', $doc->slug) }}" class="btn-outline py-2 text-xs">Detail</a>
                        @if ($doc->file_path)
                            <a href="{{ route('documents.download', $doc->slug) }}" class="btn-primary py-2 text-xs">
                                <x-icon name="download" class="h-3.5 w-3.5" />
                                <span>Unduh</span>
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $documents->links() }}</div>
    @endif
</section>
@endsection
