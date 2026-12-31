@extends('layouts.public')
@section('title', 'Informasi yang Dikecualikan')

@section('content')
<x-page-header
    eyebrow="Informasi Publik"
    title="Daftar Informasi yang Dikecualikan"
    subtitle="Ringkasan klasifikasi informasi yang tidak dapat dibuka kepada publik berdasarkan Pasal 17 UU Nomor 14 Tahun 2008 dan hasil uji konsekuensi, tanpa membuka substansi yang bersifat rahasia."
    :breadcrumbs="[['label' => 'Informasi Publik'], ['label' => 'Informasi Dikecualikan']]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6">
        <x-alert type="warning" title="Prinsip Pengecualian Terbatas dan Ketat">
            Informasi yang ditampilkan di bawah ini hanyalah klasifikasi, dasar hukum, konsekuensi, dan jangka waktu pengecualian yang memang wajib diumumkan kepada publik. Substansi dokumen rahasia dilindungi dan tidak dipublikasikan.
        </x-alert>
    </div>

    @if ($items->isEmpty())
        <x-empty-state icon="lock" title="Belum ada daftar informasi dikecualikan" description="Data penetapan uji konsekuensi akan tampil setelah dipublikasikan oleh PPID." />
    @else
        <div class="space-y-4">
            @foreach ($items as $item)
                <article class="card-institutional p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-md bg-rose-50 px-2.5 py-1 font-mono text-xs font-bold text-rose-700">{{ $item->code }}</span>
                        <span class="text-xs text-slate-500">Tahun {{ $item->year }} &bull; {{ $item->decision_number ?? 'Penetapan Uji Konsekuensi' }}</span>
                    </div>
                    <h2 class="mt-3 font-heading text-lg font-bold text-navy-900">{{ $item->title }}</h2>

                    <div class="mt-4 grid gap-4 border-t border-slate-100 pt-4 text-xs sm:grid-cols-3">
                        <div>
                            <p class="font-bold tracking-wider text-slate-500 uppercase">Dasar Hukum</p>
                            <p class="mt-1 leading-relaxed text-slate-700">{{ $item->legal_basis }}</p>
                        </div>
                        <div>
                            <p class="font-bold tracking-wider text-slate-500 uppercase">Konsekuensi Jika Dibuka</p>
                            <p class="mt-1 leading-relaxed text-slate-700">{{ $item->consequence_if_opened }}</p>
                        </div>
                        <div>
                            <p class="font-bold tracking-wider text-slate-500 uppercase">Jangka Waktu Pengecualian</p>
                            <p class="mt-1 leading-relaxed text-slate-700">{{ $item->exclusion_period }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    @endif
</section>
@endsection
