@extends('layouts.public')
@section('title', $profile?->title ?? $validSections[$section])

@section('content')
<x-page-header
    :eyebrow="$group"
    :title="$profile?->title ?? $validSections[$section]"
    :subtitle="$profile?->subtitle"
    :breadcrumbs="[['label' => $group], ['label' => $validSections[$section]]]"
/>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-12">
        <aside class="lg:col-span-4">
            <div class="card-institutional p-5">
                <h2 class="text-xs font-bold tracking-wider text-gold-600 uppercase">{{ $group }}</h2>
                <nav class="mt-3 space-y-1">
                    @foreach ($siblings as $item)
                        @php
                            $routeName = $group === 'Profil PPID' ? 'profile.section' : 'standards.section';
                        @endphp
                        <a href="{{ route($routeName, $item->section_key) }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $item->section_key === $section ? 'bg-navy-900 text-white' : 'text-slate-700 hover:bg-royal-50 hover:text-navy-900' }}">
                            {{ $validSections[$item->section_key] ?? $item->title }}
                        </a>
                    @endforeach
                    @if ($group === 'Profil PPID')
                        <a href="{{ route('profile.structure') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-royal-50 hover:text-navy-900">
                            Struktur &amp; Pejabat PPID
                        </a>
                    @endif
                </nav>
            </div>
        </aside>

        <article class="lg:col-span-8">
            <div class="card-institutional p-6 sm:p-9">
                <div class="space-y-4 text-sm leading-relaxed text-slate-700 sm:text-[15px]">
                    @foreach (explode("\n\n", $profile?->content ?? 'Konten sedang disiapkan oleh administrator PPID.') as $paragraph)
                        @if (str_starts_with(trim($paragraph), '[Catatan'))
                            <x-alert type="info">{{ trim($paragraph) }}</x-alert>
                        @else
                            <div class="whitespace-pre-line">{{ $paragraph }}</div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('services.request.create') }}" class="btn-primary">Ajukan Permohonan Informasi</a>
                    <a href="{{ route('services.objection.create') }}" class="btn-outline">Pengajuan Keberatan</a>
                </div>
            </div>
        </article>
    </div>
</section>
@endsection
