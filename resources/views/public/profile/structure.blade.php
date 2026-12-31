@extends('layouts.public')
@section('title', 'Struktur Organisasi & Pejabat PPID')

@section('content')
<x-page-header
    eyebrow="Profil PPID"
    title="Struktur Organisasi & Pejabat PPID"
    subtitle="Susunan Pimpinan dan Pejabat Struktural Pengadilan Agama Tanjung Karang Kelas IA (sumber resmi: pa-tanjungkarang.go.id)."
    :breadcrumbs="[['label' => 'Profil PPID', 'url' => route('profile.section', 'profil-ppid')], ['label' => 'Struktur Organisasi']]"
/>

<section class="day-section bg-[#f7f9f8]">
    <div class="day-container">
        @php
            $pimpinanUtama = $officials->take(4);
            $pejabatPelaksana = $officials->slice(4);
        @endphp

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pimpinanUtama as $person)
                <div class="day-team-member">
                    @if ($person->photo_path)
                        <img src="{{ asset('storage/' . $person->photo_path) }}" alt="{{ $person->name }}" class="member-avatar">
                    @else
                        <div class="member-avatar flex items-center justify-center bg-[#f2f8f5] text-[#0F5C3A]">
                            <x-icon name="users" class="h-12 w-12" />
                        </div>
                    @endif
                    <h4>{{ $person->name }}</h4>
                    <span>{{ $person->position }}</span>
                    @if ($person->division)
                        <p class="mt-1.5 text-xs text-slate-500">{{ $person->division }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($pejabatPelaksana->isNotEmpty())
            <div class="mt-10">
                <div class="mb-5 flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#0F5C3A]"></span>
                    <h2 class="font-heading text-base font-bold tracking-wide text-[#141B17] uppercase">PPID Pelaksana — Panitera Muda &amp; Kepala Sub Bagian</h2>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pejabatPelaksana as $person)
                        @php
                            $words = preg_split('/\s+/', trim(preg_replace('/^(H\.|Hj\.|Dr\.|Drs\.|Dra\.)\s*/i', '', $person->name)));
                            $initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));
                            $hasHighResPhoto = $person->photo_path && !in_array($person->photo_path, [
                                'officials/erna-yuli.jpg',
                                'officials/syaiful-rohim.jpg',
                                'officials/ety-hasniyati.jpg',
                                'officials/sri-agustiningsih.jpg',
                                'officials/osi-yunastari.jpg',
                                'officials/erlin-faulina.jpg',
                            ], true);
                        @endphp
                        <div class="card-interactive flex items-center gap-4 p-5">
                            @if ($hasHighResPhoto)
                                <img src="{{ asset('storage/' . $person->photo_path) }}" alt="{{ $person->name }}" class="h-14 w-14 shrink-0 rounded-full border-2 border-[#DFEFE7] object-cover object-top">
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-[#C8A852]/50 bg-[#0F5C3A] font-heading text-base font-bold tracking-wider text-white">
                                    {{ $initials }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="font-heading text-sm font-bold leading-snug text-[#141B17]">{{ $person->name }}</h3>
                                <p class="mt-0.5 text-xs font-semibold text-[#0F5C3A]">{{ $person->position }}</p>
                                @if ($person->division)
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $person->division }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
