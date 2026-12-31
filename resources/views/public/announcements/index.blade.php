@extends('layouts.public')
@section('title', 'Informasi & Pengumuman Terbaru')

@section('content')
<x-page-header
    eyebrow="Informasi Terkini"
    title="Informasi & Pengumuman Terbaru"
    subtitle="Berita layanan, kegiatan, dan pemberitahuan resmi PPID Pengadilan Agama Tanjung Karang Kelas IA."
    :breadcrumbs="[['label' => 'Informasi Terbaru']]"
/>

<section class="day-section bg-[#f7f9f8]">
    <div class="day-container">
        @if ($announcements->isEmpty())
            <x-empty-state icon="megaphone" title="Belum ada informasi terbaru" description="Informasi dan kegiatan resmi akan ditampilkan di sini setelah dipublikasikan oleh administrator." />
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($announcements as $ann)
                    <article class="card-interactive flex flex-col overflow-hidden">
                        <a href="{{ route('announcements.show', $ann->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-[#141B17]">
                            @if ($ann->coverUrl())
                                <img src="{{ $ann->coverUrl() }}" alt="{{ $ann->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105" loading="lazy">
                            @else
                                <img src="{{ asset('images/official/gedung-resmi-patk-utama.jpg') }}" alt="{{ $ann->title }}" class="h-full w-full object-cover opacity-80" loading="lazy">
                            @endif
                            <span class="absolute top-3 left-3 rounded bg-[#0F5C3A] px-2.5 py-1 text-[11px] font-semibold text-white">{{ $ann->category ?? 'Informasi' }}</span>
                            @if ($ann->photos->count() > 1)
                                <span class="absolute right-3 bottom-3 rounded bg-black/75 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $ann->photos->count() }} Foto</span>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <p class="text-xs text-slate-500">{{ $ann->published_at?->translatedFormat('d F Y') }}</p>
                                <h2 class="mt-1.5 font-heading text-base font-bold leading-snug text-[#141B17]">
                                    <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-[#0F5C3A]">{{ $ann->title }}</a>
                                </h2>
                                @if ($ann->summary)
                                    <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600">{{ $ann->summary }}</p>
                                @endif
                            </div>
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#0F5C3A] hover:underline">
                                <span>Baca Selengkapnya</span>
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $announcements->links() }}</div>
        @endif
    </div>
</section>
@endsection
