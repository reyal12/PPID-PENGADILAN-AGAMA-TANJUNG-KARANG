@extends('layouts.public')
@section('title', $category->name)

@section('content')
<x-page-header
    eyebrow="Informasi Publik"
    :title="$category->name"
    :subtitle="$category->description"
    :breadcrumbs="[['label' => 'Informasi Publik'], ['label' => $category->name]]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Category Switcher Tabs --}}
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ($allCategories as $cat)
            <a href="{{ route('information.category', $cat->slug) }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $cat->id === $category->id ? 'bg-navy-900 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-royal-50' }}">
                {{ $cat->name }}
            </a>
        @endforeach
        <a href="{{ route('information.dip') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-royal-50">Daftar Informasi Publik (DIP)</a>
        <a href="{{ route('information.excluded') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-royal-50">Informasi Dikecualikan</a>
    </div>

    {{-- Search & Year Filter --}}
    <form method="GET" class="card-institutional mb-6 p-4">
        <div class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-7">
                <label for="q" class="sr-only">Cari dokumen</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau nomor dokumen..." class="form-control">
            </div>
            <div class="sm:col-span-3">
                <label for="year" class="sr-only">Filter tahun</label>
                <select id="year" name="year" class="form-control">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected(request('year') == $y)>Tahun {{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
                @if (request()->hasAny(['q', 'year']))
                    <a href="{{ route('information.category', $category->slug) }}" class="btn-outline px-3">Reset</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Document Catalog Grid --}}
    @if ($documents->isEmpty())
        <x-empty-state title="Belum ada dokumen ditemukan" description="Coba ubah filter pencarian atau ajukan permohonan informasi secara online apabila dokumen belum tersedia." >
            <a href="{{ route('services.request.create') }}" class="btn-primary">Ajukan Permohonan Informasi</a>
        </x-empty-state>
    @else
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($documents as $doc)
                <article class="card-interactive flex flex-col justify-between p-6">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-md bg-royal-50 px-2.5 py-1 font-semibold text-royal-600">{{ $doc->document_number ?? 'Dokumen Resmi' }}</span>
                            <span class="font-medium text-slate-500">{{ $doc->year }}</span>
                        </div>
                        <h2 class="mt-3 font-heading text-base font-bold leading-snug text-navy-900">
                            <a href="{{ route('documents.show', $doc->slug) }}" class="hover:text-royal-600">{{ $doc->title }}</a>
                        </h2>
                        @if ($doc->summary)
                            <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600">{{ $doc->summary }}</p>
                        @endif
                    </div>

                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>{{ $doc->published_date?->translatedFormat('d M Y') ?? '-' }}</span>
                            <span>{{ $doc->responsible_unit ?? 'PPID' }}</span>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <a href="{{ route('documents.show', $doc->slug) }}" class="btn-outline flex-1 py-2 text-xs">Lihat Detail</a>
                            @if ($doc->file_path)
                                <a href="{{ route('documents.download', $doc->slug) }}" class="btn-primary flex-1 py-2 text-xs">
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    <span>Unduh</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $documents->links() }}</div>
    @endif
</section>
@endsection
