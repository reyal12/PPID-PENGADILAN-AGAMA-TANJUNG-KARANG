@extends('layouts.public')
@section('title', $announcement->title)

@section('content')
<x-page-header
    :eyebrow="$announcement->category ?? 'Informasi Terbaru'"
    :title="$announcement->title"
    :subtitle="$announcement->published_at?->translatedFormat('d F Y')"
    :breadcrumbs="[['label' => 'Informasi Terbaru', 'url' => route('announcements.index')], ['label' => 'Detail']]"
/>

<section class="day-section bg-[#f7f9f8]">
    <div class="day-container">
        <div class="grid gap-8 lg:grid-cols-12">
            <article class="card-institutional overflow-hidden lg:col-span-8">
                @if ($announcement->coverUrl())
                    <div class="bg-[#141B17]">
                        <img src="{{ $announcement->coverUrl() }}" alt="{{ $announcement->title }}" class="max-h-[460px] w-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-8">
                    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span class="rounded bg-[#DFEFE7] px-2.5 py-1 font-semibold text-[#0F5C3A]">{{ $announcement->category ?? 'Informasi' }}</span>
                        <span>Dipublikasikan {{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                    </div>

                    <div class="whitespace-pre-line text-sm leading-relaxed text-[#444444] sm:text-[15px]">{{ $announcement->content }}</div>

                    {{-- Multi-Photo Gallery with Click-to-Enlarge Pop-up --}}
                    @if ($announcement->photos->count() > 1)
                        <div class="mt-8 border-t border-slate-200 pt-6">
                            <h2 class="font-heading text-base font-bold text-[#141B17]">Dokumentasi Foto ({{ $announcement->photos->count() }} Foto)</h2>
                            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($announcement->photos as $photo)
                                    <button type="button" onclick="document.getElementById('lightbox-img').src='{{ asset('storage/' . $photo->file_path) }}'; document.getElementById('photo-lightbox').classList.remove('hidden'); document.getElementById('photo-lightbox').classList.add('flex');" class="group overflow-hidden rounded border border-slate-200 bg-slate-100 cursor-pointer">
                                        <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->caption ?? $announcement->title }}" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 border-t border-slate-200 pt-6">
                        <a href="{{ route('announcements.index') }}" class="btn-outline text-xs">&larr; Kembali ke Informasi Terbaru</a>
                    </div>
                </div>
            </article>

            <aside class="space-y-4 lg:col-span-4">
                <div class="card-institutional p-5">
                    <h2 class="border-b border-slate-200 pb-3 font-heading text-sm font-bold text-[#141B17]">Informasi Terbaru Lainnya</h2>
                    <div class="mt-3 space-y-3">
                        @forelse ($others as $other)
                            <a href="{{ route('announcements.show', $other->slug) }}" class="flex items-start gap-3 rounded p-2 transition hover:bg-[#f2f8f5]">
                                @if ($other->coverUrl())
                                    <img src="{{ $other->coverUrl() }}" alt="{{ $other->title }}" class="h-14 w-16 shrink-0 rounded object-cover">
                                @endif
                                <div class="min-w-0">
                                    <p class="text-[11px] text-slate-500">{{ $other->published_at?->translatedFormat('d M Y') }}</p>
                                    <p class="line-clamp-2 text-xs font-bold text-[#141B17]">{{ $other->title }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada informasi lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- Photo Lightbox Pop-up --}}
<div id="photo-lightbox" data-modal class="no-print fixed inset-0 z-[9999] hidden items-center justify-center bg-black/85 p-4" role="dialog" aria-modal="true">
    <button type="button" data-close-modal class="absolute top-5 right-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white hover:bg-[#0F5C3A] cursor-pointer" aria-label="Tutup foto">
        <x-icon name="x" class="h-6 w-6" />
    </button>
    <img id="lightbox-img" src="" alt="Pratinjau Foto" class="max-h-[88vh] max-w-[92vw] rounded shadow-2xl">
</div>
@endsection
