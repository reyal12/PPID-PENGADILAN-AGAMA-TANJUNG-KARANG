@extends('layouts.public')
@section('title', 'Daftar Informasi Publik (DIP)')

@section('content')
<x-page-header
    eyebrow="Informasi Publik"
    title="Daftar Informasi Publik (DIP)"
    subtitle="Katalog terstruktur seluruh informasi publik yang berada di bawah penguasaan Pengadilan Agama Tanjung Karang Kelas IA sesuai SK KMA Nomor 2-144/KMA/SK/VIII/2022."
    :breadcrumbs="[['label' => 'Informasi Publik'], ['label' => 'Daftar Informasi Publik (DIP)']]"
/>

<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <form method="GET" class="card-institutional mb-6 p-4">
        <div class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-5">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor DIP, jenis informasi, ringkasan, atau unit..." class="form-control">
            </div>
            <div class="sm:col-span-3">
                <select name="category_id" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="year" class="form-control">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
                @if (request()->hasAny(['q', 'year', 'category_id']))
                    <a href="{{ route('information.dip') }}" class="btn-outline px-3">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card-institutional overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-navy-900 text-xs font-semibold tracking-wider text-white uppercase">
                    <tr>
                        <th class="px-4 py-3.5">No. DIP</th>
                        <th class="px-4 py-3.5">Jenis &amp; Ringkasan Informasi</th>
                        <th class="px-4 py-3.5">Penanggung Jawab</th>
                        <th class="px-4 py-3.5">Waktu &amp; Tempat</th>
                        <th class="px-4 py-3.5">Bentuk</th>
                        <th class="px-4 py-3.5">Retensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-surface-50">
                            <td class="whitespace-nowrap px-4 py-4 font-mono text-xs font-bold text-navy-900">
                                {{ $item->dip_number }}
                                @if ($item->category)
                                    <span class="mt-1 block font-sans text-[11px] font-medium text-royal-600">{{ $item->category->name }}</span>
                                @endif
                            </td>
                            <td class="min-w-[260px] px-4 py-4">
                                <p class="font-semibold text-navy-900">{{ $item->information_type }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $item->summary }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-700">{{ $item->responsible_unit }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{{ $item->creation_time_place }}</td>
                            <td class="px-4 py-4 text-xs text-slate-600">{{ $item->format }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{{ $item->retention_period }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-sm text-slate-500">Belum ada item Daftar Informasi Publik yang sesuai kriteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
</section>
@endsection
