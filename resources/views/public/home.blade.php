@extends('layouts.public')
@section('title', 'Portal PPID PA Tanjung Karang Kelas IA')

@section('content')
@php
    $heroImage = !empty($siteSettings['hero_building_photo'])
        ? asset('storage/' . $siteSettings['hero_building_photo'])
        : asset('images/official/gedung-resmi-patk-utama.jpg');
    $profilePhoto = !empty($siteSettings['profile_building_photo'])
        ? asset('storage/' . $siteSettings['profile_building_photo'])
        : asset('images/official/foto-bersama-patk.jpg');
    $maklumatPhoto = !empty($siteSettings['maklumat_banner_photo'])
        ? asset('storage/' . $siteSettings['maklumat_banner_photo'])
        : asset('images/official/maklumat-pa-tanjungkarang.jpg');
    $waClean = preg_replace('/[^0-9]/', '', $siteSettings['office_whatsapp'] ?? '085126660188');
    if (str_starts_with($waClean, '0')) {
        $waClean = '62' . substr($waClean, 1);
    }
@endphp

{{-- ======= 1:1 Hero Section (Grayscale Monochrome Building Photo + Clean Official Hierarchy) ======= --}}
<section id="hero" class="flex-col justify-center">
    <div class="hero-bg-grayscale" style="background-image: url('{{ $heroImage }}');" aria-hidden="true"></div>
    <div class="day-container relative z-10 my-auto py-8" data-aos="fade-up" data-aos-delay="120">
        <div class="max-w-3xl">
            <div class="mx-auto mb-4 h-1 w-16 bg-[#C8A852] md:mx-0"></div>
            <p class="mb-2 text-xs font-semibold tracking-[2.5px] text-[#C8A852] uppercase">Mahkamah Agung Republik Indonesia</p>
            <h1>Selamat Datang</h1>
            <h2>
                di Portal Resmi Pejabat Pengelola Informasi dan Dokumentasi (PPID)<br>
                Pengadilan Agama Tanjung Karang Kelas IA
            </h2>
            <button type="button" data-open-modal="hero-quick-modal" class="btn-get-started">
                <span>Mulai Layanan</span>
            </button>
        </div>
    </div>
    <div class="relative z-10 mt-auto w-full border-t border-white/10 bg-[#0F1411]/70 py-3 backdrop-blur-xs">
        <div class="day-container flex flex-wrap items-center justify-between gap-3 text-xs text-white/75">
            <span>Ditjen Badan Peradilan Agama &bull; PTA Bandar Lampung &bull; PA Tanjung Karang Kelas IA</span>
            <span>Senin–Kamis 08.00–16.30 WIB &bull; Jumat 08.00–17.00 WIB</span>
        </div>
    </div>
</section>

{{-- ======= Hero "Mulai Layanan" Pop-up Modal ======= --}}
<div id="hero-quick-modal" data-modal class="no-print fixed inset-0 z-[9999] hidden items-center justify-center bg-black/75 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-label="Mulai Layanan PPID">
    <div class="w-full max-w-xl overflow-hidden rounded bg-white shadow-2xl">
        <div class="flex items-center justify-between bg-[#141B17] px-6 py-4 text-white">
            <div>
                <p class="text-[11px] font-bold tracking-widest text-[#C8A852] uppercase">Akses Cepat Layanan</p>
                <h3 class="font-heading text-lg font-bold">PPID PA Tanjung Karang Kelas IA</h3>
            </div>
            <button type="button" data-close-modal class="text-white/70 hover:text-white cursor-pointer" aria-label="Tutup pop-up">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>
        <div class="p-6">
            <form action="{{ route('search') }}" method="GET" class="mb-5 flex gap-2">
                <input type="search" name="q" required placeholder="Cari dokumen, DIP, SOP, atau regulasi..." class="form-control">
                <button type="submit" class="btn-primary shrink-0">Cari</button>
            </form>
            <div class="grid gap-3 sm:grid-cols-2">
                <a href="{{ route('services.request.create') }}" class="rounded border border-slate-200 p-4 transition hover:border-[#0F5C3A] hover:bg-[#F2F8F5]">
                    <p class="font-heading text-sm font-bold text-[#141B17]">Ajukan Permohonan</p>
                    <p class="mt-1 text-xs text-slate-600">Formulir permohonan informasi publik online.</p>
                </a>
                <a href="{{ route('services.track') }}" class="rounded border border-slate-200 p-4 transition hover:border-[#0F5C3A] hover:bg-[#F2F8F5]">
                    <p class="font-heading text-sm font-bold text-[#141B17]">Lacak Permohonan</p>
                    <p class="mt-1 text-xs text-slate-600">Cek progres dengan nomor registrasi &amp; token.</p>
                </a>
                <a href="{{ route('services.objection.create') }}" class="rounded border border-slate-200 p-4 transition hover:border-[#0F5C3A] hover:bg-[#F2F8F5]">
                    <p class="font-heading text-sm font-bold text-[#141B17]">Pengajuan Keberatan</p>
                    <p class="mt-1 text-xs text-slate-600">Sampaikan keberatan tertulis ke Atasan PPID.</p>
                </a>
                <a href="{{ route('information.dip') }}" class="rounded border border-slate-200 p-4 transition hover:border-[#0F5C3A] hover:bg-[#F2F8F5]">
                    <p class="font-heading text-sm font-bold text-[#141B17]">Daftar Informasi Publik</p>
                    <p class="mt-1 text-xs text-slate-600">Telusuri tabel DIP &amp; katalog dokumen resmi.</p>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ======= Profil Singkat & Maklumat Pelayanan (50/50 Split) ======= --}}
<section id="portfolio-details" class="day-section bg-white">
    <div class="day-container">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <div class="relative z-0 min-w-0 lg:col-span-6" data-aos="fade-up">
                <div class="border border-slate-200 bg-white p-2 shadow-sm">
                    <div id="profile-showcase-frame" class="overflow-hidden bg-[#141B17]">
                        <img id="profile-showcase-img" src="{{ $profilePhoto }}" alt="Aparatur dan Gedung Pengadilan Agama Tanjung Karang Kelas IA" class="h-auto max-h-[560px] w-full object-contain transition duration-300">
                    </div>
                </div>
                <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2" role="tablist" aria-label="Pilihan foto profil">
                    <button type="button" data-profile-image="{{ $profilePhoto }}" data-profile-alt="Aparatur dan Gedung Pengadilan Agama Tanjung Karang Kelas IA" class="profile-showcase-tab is-active border border-[#0F5C3A] bg-[#0F5C3A] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-[#167349] cursor-pointer" role="tab" aria-selected="true">Gedung &amp; Aparatur</button>
                    <button type="button" data-profile-image="{{ $heroImage }}" data-profile-alt="Gedung Kantor Pengadilan Agama Tanjung Karang" class="profile-showcase-tab border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#141B17] transition hover:border-[#0F5C3A] hover:bg-white hover:text-[#0F5C3A] cursor-pointer" role="tab" aria-selected="false">Gedung Kantor</button>
                    <button type="button" data-profile-image="{{ $maklumatPhoto }}" data-profile-alt="Maklumat Pelayanan Pengadilan Agama Tanjung Karang" class="profile-showcase-tab border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-[#141B17] transition hover:border-[#0F5C3A] hover:bg-white hover:text-[#0F5C3A] cursor-pointer" role="tab" aria-selected="false">Maklumat Pelayanan</button>
                </div>
            </div>

            <div class="relative z-10 min-w-0 lg:col-span-6" data-aos="fade-up" data-aos-delay="120">
                <div class="border-l-4 border-[#0F5C3A] pl-4">
                    <p class="text-xs font-bold tracking-widest text-[#0F5C3A] uppercase">Tentang Unit Pengelola</p>
                    <h2 class="mt-1 font-heading text-[26px] font-bold leading-snug text-[#141B17]">Profil Singkat PPID PA Tanjung Karang Kelas IA</h2>
                </div>
                <div class="mt-4 space-y-4 text-justify text-[15px] leading-relaxed text-[#444444]">
                    <p>
                        Pengadilan Agama Tanjung Karang Kelas IA berkomitmen untuk memberikan layanan kepada masyarakat guna memenuhi kebutuhan informasi publik secara transparan, akuntabel, dan mudah diakses melalui Loket Layanan Informasi pada PTSP maupun Portal PPID elektronik.
                    </p>
                    <p>
                        Penyelenggaraan keterbukaan informasi publik berpedoman pada Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik (UU KIP) serta Keputusan Ketua Mahkamah Agung Republik Indonesia Nomor 2-144/KMA/SK/VIII/2022 tentang Standar Pelayanan Informasi Publik di Pengadilan.
                    </p>
                    <p>
                        Di dalam pedoman tersebut diatur secara jelas mengenai klasifikasi informasi yang wajib diumumkan berkala, informasi serta-merta, informasi tersedia setiap saat, informasi yang dikecualikan, daftar informasi publik (DIP), biaya layanan, serta mekanisme permohonan dan pengajuan keberatan.
                        <a href="{{ route('profile.section', 'profil-ppid') }}" class="font-semibold text-[#0F5C3A] hover:underline">Selengkapnya... &raquo;</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======= Pusat Informasi Publik Terperinci ======= --}}
<section id="pusat-informasi" class="day-section border-y border-slate-200 bg-[#f7f9f8]">
    <div class="day-container">
        <div class="day-section-title" data-aos="fade-up">
            <span>Pusat Informasi</span>
            <h2>Pusat Informasi Publik</h2>
            <p>Akses langsung katalog dokumen, klasifikasi informasi publik, pengumuman resmi, serta standar waktu layanan</p>
        </div>

        {{-- Pencarian Cepat Dokumen --}}
        <form action="{{ route('search') }}" method="GET" class="mx-auto mt-2 max-w-3xl" data-aos="fade-up">
            <div class="flex flex-col gap-2 sm:flex-row">
                <input type="search" name="q" required placeholder="Cari judul dokumen, nomor SK, SOP, atau Daftar Informasi Publik..." class="form-control flex-1 bg-white">
                <button type="submit" class="btn-primary shrink-0 px-6">Cari Dokumen</button>
            </div>
        </form>

        {{-- 5 Klasifikasi Resmi UU KIP --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5" data-aos="fade-up">
            @php
                $infoCats = [
                    ['Informasi Berkala', 'Diumumkan rutin setiap 6 bulan (profil, DIPA, kinerja).', route('information.category', 'informasi-berkala'), $categoryCounts['informasi-berkala'] ?? 0, 'Dokumen'],
                    ['Informasi Serta Merta', 'Pengumuman darurat / perubahan jadwal layanan.', route('information.category', 'informasi-serta-merta'), $categoryCounts['informasi-serta-merta'] ?? 0, 'Dokumen'],
                    ['Tersedia Setiap Saat', 'Informasi yang wajib tersedia kapan saja.', route('information.category', 'informasi-tersedia-setiap-saat'), $categoryCounts['informasi-tersedia-setiap-saat'] ?? 0, 'Dokumen'],
                    ['Daftar Informasi (DIP)', 'Tabel indeks seluruh informasi publik satuan kerja.', route('information.dip'), $categoryCounts['daftar-informasi-publik'] ?? 0, 'Item DIP'],
                    ['Informasi Dikecualikan', 'Daftar klasifikasi hasil uji konsekuensi Pasal 17.', route('information.excluded'), $categoryCounts['informasi-dikecualikan'] ?? 0, 'Klasifikasi'],
                ];
            @endphp
            @foreach ($infoCats as [$catTitle, $catDesc, $catUrl, $catCount, $catUnit])
                <a href="{{ $catUrl }}" class="card-interactive flex flex-col justify-between p-5">
                    <div>
                        <p class="text-xs font-bold text-[#0F5C3A]">{{ $catCount }} {{ $catUnit }}</p>
                        <h3 class="mt-1.5 font-heading text-base font-bold text-[#141B17]">{{ $catTitle }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $catDesc }}</p>
                    </div>
                    <span class="mt-4 inline-block text-xs font-semibold text-[#0F5C3A]">Buka Daftar &rarr;</span>
                </a>
            @endforeach
        </div>

        {{-- Dokumen Terbaru, Pengumuman & Jadwal Layanan --}}
        <div class="mt-8 grid gap-6 lg:grid-cols-12" data-aos="fade-up">
            <div class="card-institutional p-6 lg:col-span-7">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h3 class="font-heading text-base font-bold text-[#141B17]">Dokumen &amp; Regulasi Terbaru</h3>
                    <a href="{{ route('regulations.index') }}" class="text-xs font-semibold text-[#0F5C3A] hover:underline">Lihat Semua</a>
                </div>
                <div class="mt-3 divide-y divide-slate-100">
                    @foreach ($latestDocuments->take(5) as $doc)
                        <div class="flex items-start justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <a href="{{ route('documents.show', $doc->slug) }}" class="text-sm font-semibold text-[#141B17] hover:text-[#0F5C3A]">{{ $doc->title }}</a>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $doc->category?->name }} &bull; Tahun {{ $doc->year }}</p>
                            </div>
                            <a href="{{ route('documents.show', $doc->slug) }}" class="shrink-0 text-xs font-semibold text-[#0F5C3A] hover:underline">Detail</a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-4 lg:col-span-5">
                <div class="card-institutional p-6">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <h3 class="font-heading text-base font-bold text-[#141B17]">Pengumuman Resmi</h3>
                        <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-[#0F5C3A] hover:underline">Semua</a>
                    </div>
                    <div class="mt-3 space-y-3">
                        @forelse ($latestAnnouncements->take(3) as $ann)
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="block border-l-2 border-[#0F5C3A] pl-3 hover:bg-slate-50">
                                <p class="text-[11px] text-slate-500">{{ $ann->published_at?->translatedFormat('d F Y') }}</p>
                                <p class="text-sm font-semibold text-[#141B17]">{{ $ann->title }}</p>
                            </a>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada pengumuman terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card-institutional p-6">
                    <h3 class="font-heading text-base font-bold text-[#141B17]">Jam &amp; Meja Layanan PTSP / PPID</h3>
                    <dl class="mt-3 space-y-2 text-xs text-slate-600">
                        <div><dt class="font-semibold text-[#141B17]">Waktu Pelayanan</dt><dd>{{ $siteSettings['service_hours'] ?? 'Senin–Kamis 08.00–16.30 WIB | Jumat 08.00–17.00 WIB' }}</dd></div>
                        <div><dt class="font-semibold text-[#141B17]">Biaya Layanan</dt><dd>Gratis (Rp 0) untuk akses dan salinan elektronik.</dd></div>
                        <div><dt class="font-semibold text-[#141B17]">Jangka Waktu Tanggapan</dt><dd>Maksimal 10 hari kerja (+7 hari kerja perpanjangan tertulis).</dd></div>
                    </dl>
                </div>
            </div>
        </div>
        {{-- Informasi & Kegiatan Terbaru (Terhubung dengan Multi-Foto dari Admin) --}}
        @if ($latestAnnouncements->isNotEmpty())
            <div class="mt-10" data-aos="fade-up">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="h-5 w-1 bg-[#0F5C3A]"></span>
                        <h3 class="font-heading text-base font-bold tracking-wide text-[#141B17] uppercase">Informasi &amp; Kegiatan Terbaru</h3>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-[#0F5C3A] hover:underline">Lihat Semua Informasi &rarr;</a>
                </div>
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestAnnouncements->take(3) as $ann)
                        <article class="card-interactive flex flex-col overflow-hidden">
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-[#141B17]">
                                @if ($ann->coverUrl())
                                    <img src="{{ $ann->coverUrl() }}" alt="{{ $ann->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105" loading="lazy">
                                @else
                                    <img src="{{ $heroImage }}" alt="{{ $ann->title }}" class="h-full w-full object-cover opacity-80" loading="lazy">
                                @endif
                                <span class="absolute top-3 left-3 rounded bg-[#0F5C3A] px-2.5 py-0.5 text-[11px] font-semibold text-white">{{ $ann->category ?? 'Informasi' }}</span>
                                @if ($ann->photos->count() > 1)
                                    <span class="absolute right-3 bottom-3 rounded bg-black/75 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $ann->photos->count() }} Foto</span>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <p class="text-[11px] text-slate-500">{{ $ann->published_at?->translatedFormat('d F Y') }}</p>
                                    <h4 class="mt-1 font-heading text-sm font-bold leading-snug text-[#141B17]">
                                        <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-[#0F5C3A]">{{ $ann->title }}</a>
                                    </h4>
                                    @if ($ann->summary)
                                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $ann->summary }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('announcements.show', $ann->slug) }}" class="mt-3 inline-block text-xs font-semibold text-[#0F5C3A] hover:underline">Baca Selengkapnya &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ======= 1:1 Services Section (Layanan PPID dengan 3D Offset Hover Hijau) ======= --}}
<section id="services" class="day-section bg-white">
    <div class="day-container">
        <div class="day-section-title" data-aos="fade-up">
            <span>Layanan PPID</span>
            <h2>Layanan PPID</h2>
            <p>Layanan PPID Pengadilan Agama Tanjung Karang Kelas IA</p>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div class="flex" data-aos="fade-up" data-aos-delay="0">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="clipboard-list" class="h-7 w-7" /></div>
                    <h4><a href="{{ route('services.request.create') }}">Formulir Permohonan</a></h4>
                    <div class="space-y-2 text-center">
                        <p><a href="{{ route('services.request.create') }}" class="underline decoration-dotted">Pengajuan Permohonan Informasi secara Online</a></p>
                        <p><a href="{{ route('services.forms') }}" class="underline decoration-dotted">Unduh Formulir Permohonan Non-Elektronik</a></p>
                    </div>
                </div>
            </div>

            <div class="flex" data-aos="fade-up" data-aos-delay="120">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="file-text" class="h-7 w-7" /></div>
                    <h4><a href="{{ route('services.objection.create') }}">Pengajuan Keberatan</a></h4>
                    <p>Pengajuan Keberatan Atas Pelayanan Informasi Publik kepada Atasan PPID sesuai Pasal 35 UU KIP.</p>
                </div>
            </div>

            <div class="flex" data-aos="fade-up" data-aos-delay="240">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="message-square" class="h-7 w-7" /></div>
                    <h4><a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer">WA Layanan Masyarakat</a></h4>
                    <p>Sampaikan kebutuhan, keluhan, kritik, dan saran Anda melalui WhatsApp Resmi PTSP ({{ $siteSettings['office_whatsapp'] ?? '0851-2666-0188' }}).</p>
                </div>
            </div>

            <div class="flex" data-aos="fade-up" data-aos-delay="360">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="globe" class="h-7 w-7" /></div>
                    <h4><a href="{{ route('information.dip') }}">Transparansi &amp; DIP</a></h4>
                    <p>Akses Daftar Informasi Publik ({{ $categoryCounts['daftar-informasi-publik'] ?? 0 }} item), Informasi Berkala, Serta Merta, Setiap Saat, dan Informasi Dikecualikan.</p>
                </div>
            </div>

            <div class="flex" data-aos="fade-up" data-aos-delay="480">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="bar-chart" class="h-7 w-7" /></div>
                    <h4><a href="{{ route('reports.index') }}">Laporan &amp; Statistik PPID</a></h4>
                    <p>Rekapitulasi Real-Time dari Basis Data: {{ $stats['total'] }} Permohonan, {{ $stats['completed'] }} Selesai, {{ $stats['rejected'] }} Ditolak.</p>
                </div>
            </div>

            <div class="flex" data-aos="fade-up" data-aos-delay="600">
                <div class="day-icon-box">
                    <div class="icon"><x-icon name="search" class="h-7 w-7" /></div>
                    <h4><a href="{{ route('services.track') }}">Lacak Permohonan</a></h4>
                    <p>Pantau perkembangan status permohonan informasi &amp; keberatan Anda secara aman menggunakan Nomor Registrasi dan Kode Akses.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======= Struktur Pimpinan & Pejabat Resmi PA Tanjung Karang Kelas IA (100% Simetris, Tanpa Foto Blur) ======= --}}
<section id="team" class="day-section border-t border-slate-200 bg-[#f7f9f8]">
    <div class="day-container">
        <div class="day-section-title" data-aos="fade-up">
            <span>Struktur Pengurus</span>
            <h2>Pimpinan &amp; Pejabat PPID</h2>
            <p>Susunan Pimpinan dan Pejabat Struktural Pengadilan Agama Tanjung Karang Kelas IA (sumber resmi: pa-tanjungkarang.go.id)</p>
        </div>

        @php
            $pimpinanUtama = $officials->take(4);
            $pejabatPelaksana = $officials->slice(4);
        @endphp

        {{-- Tier 1: 4 Pimpinan Utama (Grid 4 Kolom Simetris + Foto Studio HD) --}}
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pimpinanUtama as $person)
                <div class="flex" data-aos="fade-up" data-aos-delay="{{ $loop->index * 90 }}">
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
                </div>
            @endforeach
        </div>

        {{-- Tier 2: 6 Pejabat Struktural / PPID Pelaksana (Grid 3x2 Simetris, Tajam) --}}
        @if ($pejabatPelaksana->isNotEmpty())
            <div class="mt-10">
                <div class="mb-5 flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#0F5C3A]"></span>
                    <h3 class="font-heading text-base font-bold tracking-wide text-[#141B17] uppercase">PPID Pelaksana — Panitera Muda &amp; Kepala Sub Bagian</h3>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pejabatPelaksana as $person)
                        <div class="card-interactive flex items-center gap-4 p-5" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                            @if ($person->photo_path)
                                <img src="{{ asset('storage/' . $person->photo_path) }}" alt="{{ $person->name }}" class="h-14 w-14 shrink-0 rounded-full border-2 border-[#DFEFE7] object-cover object-top" loading="lazy">
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-2 border-[#C8A852]/50 bg-[#0F5C3A] font-heading text-base font-bold tracking-wider text-white">
                                    <x-icon name="users" class="h-6 w-6" />
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h4 class="font-heading text-sm font-bold leading-snug text-[#141B17]">{{ $person->name }}</h4>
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
