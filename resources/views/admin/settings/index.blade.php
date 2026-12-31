@extends('layouts.admin')
@section('title', 'Pengaturan Identitas, Gambar & Tampilan Portal')
@section('breadcrumb', 'Admin PPID / Sistem / Pengaturan')

@section('content')
@php
    $assetCards = [
        [
            'key' => 'institution_logo',
            'label' => 'Logo Resmi Instansi (Header & Admin)',
            'default' => asset('images/official/logo-resmi-patk-hijau.jpeg'),
            'help' => 'Format PNG/JPG/WebP/SVG, maks 3 MB.',
        ],
        [
            'key' => 'hero_building_photo',
            'label' => 'Foto Gedung Hero (Halaman Selamat Datang)',
            'default' => asset('images/official/gedung-resmi-patk-utama.jpg'),
            'help' => 'Tampil monokrom abu-abu di hero atas. Maks 5 MB.',
        ],
        [
            'key' => 'profile_building_photo',
            'label' => 'Foto Gedung & Aparatur (Profil Singkat)',
            'default' => asset('images/official/foto-bersama-patk.jpg'),
            'help' => 'Tampil berwarna di seksi Profil Singkat. Maks 5 MB.',
        ],
        [
            'key' => 'maklumat_banner_photo',
            'label' => 'Banner Maklumat Pelayanan Resmi',
            'default' => asset('images/official/maklumat-pa-tanjungkarang.png'),
            'help' => 'Tampil pada tab Maklumat Pelayanan di Beranda. Maks 5 MB.',
        ],
        [
            'key' => 'doc_official_signature',
            'label' => 'Tanda Tangan Pejabat Penandatangan (PDF Resmi)',
            'default' => null,
            'help' => 'Format PNG transparan disarankan. Maks 2 MB.',
        ],
        [
            'key' => 'doc_official_stamp',
            'label' => 'Stempel Resmi Instansi / PPID (PDF Resmi)',
            'default' => null,
            'help' => 'Format PNG transparan disarankan. Maks 2 MB.',
        ],
    ];
@endphp

<div class="mx-auto max-w-5xl space-y-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- All Website Images Manager --}}
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Pengelola Gambar Website, Tanda Tangan &amp; Stempel Resmi (Admin)</h2>
            <p class="mt-1 text-xs text-slate-500">Ganti logo resmi, foto gedung, banner maklumat, serta tanda tangan dan stempel resmi pejabat untuk generator PDF.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                @foreach ($assetCards as $card)
                    @php
                        $customPath = $imageSettings[$card['key']] ?? null;
                        $previewUrl = $customPath ? asset('storage/' . $customPath) : $card['default'];
                    @endphp
                    <div class="rounded border border-slate-200 bg-surface-50 p-4">
                        <p class="text-xs font-bold text-navy-900">{{ $card['label'] }}</p>
                        <div class="mt-2.5 flex h-36 items-center justify-center overflow-hidden rounded border border-slate-200 {{ in_array($card['key'], ['doc_official_signature', 'doc_official_stamp']) ? 'bg-white' : 'bg-[#141B17]' }}">
                            @if ($previewUrl)
                                <img src="{{ $previewUrl }}" alt="{{ $card['label'] }}" class="h-full w-full {{ in_array($card['key'], ['institution_logo', 'doc_official_signature', 'doc_official_stamp']) ? 'object-contain p-3' : 'object-cover' }}">
                            @else
                                <span class="text-xs text-slate-400">Belum diunggah</span>
                            @endif
                        </div>
                        <div class="mt-3">
                            <input type="file" name="{{ $card['key'] }}" accept=".png,.jpg,.jpeg,.webp,.svg" class="form-control bg-white py-2 text-xs">
                            <p class="form-help">{{ $card['help'] }}</p>
                        </div>
                        @if ($customPath)
                            <div class="mt-2 text-right">
                                <button type="submit" form="reset-img-{{ $card['key'] }}" class="text-xs font-semibold text-rose-700 hover:underline cursor-pointer">Kembalikan ke Gambar Bawaan</button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Grouped Text Settings --}}
        @foreach ($settings as $group => $items)
            @php $textItems = $items->where('type', '!=', 'image'); @endphp
            @if ($textItems->isNotEmpty())
                <div class="card-institutional p-6">
                    <h2 class="font-heading text-base font-bold text-navy-900 uppercase">{{ $group }}</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($textItems as $item)
                            <div class="{{ $item->type === 'textarea' ? 'sm:col-span-2' : '' }}">
                                <label for="setting-{{ $item->key }}" class="form-label">{{ $item->label ?? $item->key }}</label>
                                @if ($item->key === 'doc_qr_enabled')
                                    <select id="setting-{{ $item->key }}" name="settings[{{ $item->key }}]" class="form-control">
                                        <option value="1" @selected((string) $item->value !== '0')>Aktif (Tampilkan QR Code Verifikasi)</option>
                                        <option value="0" @selected((string) $item->value === '0')>Nonaktif</option>
                                    </select>
                                @elseif ($item->key === 'doc_date_format')
                                    <select id="setting-{{ $item->key }}" name="settings[{{ $item->key }}]" class="form-control">
                                        <option value="d F Y" @selected($item->value === 'd F Y')>22 Desember 2026 (d F Y)</option>
                                        <option value="j F Y" @selected($item->value === 'j F Y')>5 Desember 2026 (j F Y)</option>
                                        <option value="d-m-Y" @selected($item->value === 'd-m-Y')>22-12-2026 (d-m-Y)</option>
                                        <option value="d/m/Y" @selected($item->value === 'd/m/Y')>22/12/2026 (d/m/Y)</option>
                                    </select>
                                @elseif ($item->type === 'textarea')
                                    <textarea id="setting-{{ $item->key }}" name="settings[{{ $item->key }}]" rows="3" class="form-control">{{ $item->value }}</textarea>
                                @else
                                    <input id="setting-{{ $item->key }}" name="settings[{{ $item->key }}]" type="{{ $item->key === 'doc_website' ? 'url' : ($item->key === 'office_email' ? 'email' : 'text') }}" value="{{ $item->value }}" class="form-control">
                                    @if ($item->key === 'doc_number_prefix')
                                        <p class="form-help">Contoh hasil nomor surat: <code>{{ $item->value ?: 'W8-A1' }}/0001/PPID-PT/XII/{{ now()->year }}</code></p>
                                    @elseif ($item->key === 'doc_official_nip')
                                        <p class="form-help">Format resmi 18 digit angka atau dengan spasi (contoh: 19800101 200501 1 001).</p>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        <div class="flex justify-end">
            <button type="submit" class="btn-primary px-8 py-3">Simpan Semua Pengaturan &amp; Gambar</button>
        </div>
    </form>

    {{-- Hidden Reset Forms for Custom Images --}}
    @foreach ($assetCards as $card)
        <form id="reset-img-{{ $card['key'] }}" method="POST" action="{{ route('admin.settings.reset-image', $card['key']) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endforeach

    {{-- Daftar Hari Libur Nasional & Khusus untuk Perhitungan Hari Kerja --}}
    <div class="card-institutional p-6">
        <h2 class="font-heading text-base font-bold text-navy-900">Hari Libur Nasional &amp; Khusus (Perhitungan Hari Kerja)</h2>
        <p class="mt-1 text-xs text-slate-500">Digunakan oleh sistem untuk menghitung batas waktu verifikasi (3 hari kerja), pemberitahuan (10 hari kerja), perpanjangan (7 hari kerja), dan keberatan (30 hari kerja).</p>

        <form method="POST" action="{{ route('admin.settings.holidays.store') }}" class="mt-4 grid gap-3 rounded border border-slate-200 bg-surface-50 p-4 sm:grid-cols-12">
            @csrf
            <div class="sm:col-span-3">
                <label class="form-label text-xs">Tanggal Libur *</label>
                <input name="holiday_date" type="date" required class="form-control py-2 text-xs">
            </div>
            <div class="sm:col-span-4">
                <label class="form-label text-xs">Nama Hari Libur *</label>
                <input name="name" type="text" required placeholder="Contoh: Hari Raya Idul Fitri" class="form-control py-2 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label class="form-label text-xs">Jenis *</label>
                <select name="type" required class="form-control py-2 text-xs">
                    <option value="nasional">Libur Nasional</option>
                    <option value="cuti_bersama">Cuti Bersama</option>
                    <option value="khusus">Libur Khusus Pengadilan</option>
                </select>
            </div>
            <div class="flex items-end sm:col-span-2">
                <button type="submit" class="btn-primary w-full py-2 text-xs">Tambah</button>
            </div>
        </form>

        @if (! empty($holidays) && $holidays->isNotEmpty())
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead class="bg-slate-50 text-left font-semibold text-slate-600">
                        <tr>
                            <th class="px-3 py-2">Tanggal</th>
                            <th class="px-3 py-2">Nama Hari Libur</th>
                            <th class="px-3 py-2">Jenis</th>
                            <th class="px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($holidays as $hol)
                            <tr>
                                <td class="whitespace-nowrap px-3 py-2 font-mono font-semibold text-navy-900">{{ $hol->holiday_date->translatedFormat('d M Y') }}</td>
                                <td class="px-3 py-2 text-slate-800">{{ $hol->name }}</td>
                                <td class="px-3 py-2 uppercase text-slate-600">{{ str_replace('_', ' ', $hol->type) }}</td>
                                <td class="px-3 py-2 text-right">
                                    <form method="POST" action="{{ route('admin.settings.holidays.destroy', $hol) }}" onsubmit="return confirm('Hapus hari libur ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $holidays->links() }}</div>
        @endif
    </div>

    @if (! empty($histories) && $histories->isNotEmpty())
        <div class="card-institutional p-6">
            <h2 class="font-heading text-base font-bold text-navy-900">Riwayat Perubahan Pengaturan &amp; Kop Surat</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead class="bg-slate-50 text-left font-semibold text-slate-600">
                        <tr>
                            <th class="px-3 py-2">Waktu</th>
                            <th class="px-3 py-2">Pengaturan</th>
                            <th class="px-3 py-2">Nilai Lama</th>
                            <th class="px-3 py-2">Nilai Baru</th>
                            <th class="px-3 py-2">Diubah Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($histories as $h)
                            <tr>
                                <td class="whitespace-nowrap px-3 py-2 text-slate-500">{{ $h->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-3 py-2 font-mono font-semibold text-navy-900">{{ $h->setting_key }}</td>
                                <td class="max-w-xs truncate px-3 py-2 text-slate-500">{{ $h->old_value ?? '-' }}</td>
                                <td class="max-w-xs truncate px-3 py-2 text-slate-800">{{ $h->new_value ?? '-' }}</td>
                                <td class="whitespace-nowrap px-3 py-2 text-slate-600">{{ $h->actor?->name ?? 'Sistem' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
