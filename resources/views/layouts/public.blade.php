<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ $siteSettings['site_name'] ?? 'Portal PPID PA Tanjung Karang Kelas IA' }}</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['meta_description'] ?? 'Portal Resmi PPID Pengadilan Agama Tanjung Karang Kelas IA')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-white text-[#444444] antialiased">
    @php
        $logoUrl = !empty($siteSettings['institution_logo'])
            ? asset('storage/' . $siteSettings['institution_logo'])
            : asset('images/official/logo-resmi-patk-hijau.jpeg');
        $waClean = preg_replace('/[^0-9]/', '', $siteSettings['office_whatsapp'] ?? '085126660188');
        if (str_starts_with($waClean, '0')) {
            $waClean = '62' . substr($waClean, 1);
        }
    @endphp

    {{-- 1:1 Preloader --}}
    <div id="preloader" class="no-print" aria-hidden="true"></div>

    {{-- ======= Top Bar (Exact 40px, #191919) ======= --}}
    <section id="topbar" class="no-print">
        <div class="day-container flex items-center justify-between gap-3">
            <div class="contact-info flex flex-wrap items-center gap-x-5 gap-y-1 text-xs sm:text-sm">
                <a href="{{ $siteSettings['office_website'] ?? 'https://www.pa-tanjungkarang.go.id' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5">
                    <x-icon name="globe" class="contact-icon h-4 w-4" />
                    <span>pa-tanjungkarang.go.id</span>
                </a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['office_phone'] ?? '0721708629') }}" class="inline-flex items-center gap-1.5">
                    <x-icon name="phone" class="contact-icon h-3.5 w-3.5" />
                    <span>{{ $siteSettings['office_phone'] ?? '(0721) 708629' }}</span>
                </a>
            </div>
            <div class="social-links hidden items-center md:flex">
                <a href="{{ route('search') }}" title="Cari Informasi Publik"><x-icon name="search" class="h-4 w-4" /></a>
                <a href="https://www.instagram.com/patanjungkarang/" target="_blank" rel="noopener noreferrer" title="Instagram PA Tanjung Karang"><x-icon name="globe" class="h-4 w-4" /></a>
                <a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer" title="WhatsApp Resmi"><x-icon name="message-square" class="h-4 w-4" /></a>
                <a href="mailto:{{ $siteSettings['office_email'] ?? 'patanjungkarang@rocketmail.com' }}" title="Email Resmi"><x-icon name="mail" class="h-4 w-4" /></a>
            </div>
        </div>
    </section>

    {{-- ======= Header (Exact 70px, rgba(25,25,25,0.95) + Multi-Level Dropdowns) ======= --}}
    <header id="header" class="no-print">
        <div class="day-container flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="logo flex items-center gap-2.5" aria-label="Beranda PPID PA Tanjung Karang Kelas IA">
                <img src="{{ $logoUrl }}" alt="Logo Resmi Pengadilan Agama Tanjung Karang Kelas IA" style="height:48px;width:auto;">
                <div class="leading-tight">
                    <span class="block font-heading text-base font-extrabold tracking-[1.5px] text-[#C8A852]">PPID</span>
                    <span class="block text-[9.5px] font-semibold tracking-wider text-white/80 uppercase">PA Tanjung Karang Kelas IA</span>
                </div>
            </a>

            <nav id="navbar" class="day-navbar" aria-label="Navigasi Utama">
                <ul>
                    <li>
                        <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>

                    {{-- Dropdown 1: Profil --}}
                    <li class="dropdown">
                        <a href="{{ route('profile.section', 'profil-ppid') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <span>Profil</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                        <ul>
                            <li><a href="{{ route('profile.section', 'profil-ppid') }}">Profil Singkat PPID</a></li>
                            <li><a href="{{ route('profile.section', 'tugas-dan-fungsi') }}">Tugas dan Fungsi PPID</a></li>
                            <li><a href="{{ route('profile.structure') }}">Struktur PPID</a></li>
                            <li><a href="{{ route('profile.section', 'visi-dan-misi') }}">Visi &amp; Misi PPID</a></li>
                        </ul>
                    </li>

                    {{-- Dropdown 2: Regulasi (with Level-2 flyout) --}}
                    <li class="dropdown">
                        <a href="{{ route('regulations.index') }}" class="{{ request()->routeIs('regulations.*') ? 'active' : '' }}">
                            <span>Regulasi</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                        <ul>
                            <li><a href="{{ route('regulations.category', 'regulasi-kip') }}">Dasar Hukum</a></li>
                            <li><a href="{{ route('regulations.category', 'sk-ppid') }}">Surat Keputusan PPID</a></li>
                            <li class="dropdown">
                                <a href="{{ route('regulations.index') }}">
                                    <span>Pedoman &amp; SOP</span>
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                                </a>
                                <ul>
                                    <li><a href="{{ route('regulations.category', 'peraturan-dan-pedoman') }}">Peraturan &amp; Pedoman</a></li>
                                    <li><a href="{{ route('regulations.category', 'sop-layanan-informasi') }}">SOP Layanan Informasi</a></li>
                                    <li><a href="{{ route('regulations.index') }}">Semua Regulasi</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    {{-- Dropdown 3: Komitmen PPID (with 2 Level-2 flyouts) --}}
                    <li class="dropdown">
                        <a href="{{ route('standards.section', 'prosedur-permohonan-informasi') }}" class="{{ request()->routeIs('standards.*') || request()->routeIs('information.*') ? 'active' : '' }}">
                            <span>Komitmen PPID</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                        <ul>
                            <li><a href="{{ route('standards.section', 'jalur-dan-waktu-layanan') }}">Standar &amp; Waktu Layanan</a></li>
                            <li><a href="{{ route('profile.section', 'maklumat-pelayanan') }}">Maklumat Pelayanan</a></li>
                            <li><a href="{{ route('regulations.category', 'sop-layanan-informasi') }}">SOP</a></li>
                            <li class="dropdown">
                                <a href="{{ route('standards.section', 'prosedur-permohonan-informasi') }}">
                                    <span>Prosedur Layanan</span>
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                                </a>
                                <ul>
                                    <li><a href="{{ route('standards.section', 'prosedur-permohonan-informasi') }}">Permohonan Informasi</a></li>
                                    <li><a href="{{ route('standards.section', 'prosedur-pengajuan-keberatan') }}">Pengajuan Keberatan</a></li>
                                    <li><a href="{{ route('standards.section', 'hak-dan-kewajiban-pemohon') }}">Hak &amp; Kewajiban Pemohon</a></li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="{{ route('information.dip') }}">
                                    <span>Jenis Informasi Pengadilan</span>
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                                </a>
                                <ul>
                                    <li><a href="{{ route('information.category', 'informasi-berkala') }}">Wajib Diumumkan Berkala</a></li>
                                    <li><a href="{{ route('information.category', 'informasi-tersedia-setiap-saat') }}">Wajib Tersedia Setiap Saat</a></li>
                                    <li><a href="{{ route('information.excluded') }}">Informasi yang Dikecualikan</a></li>
                                    <li><a href="{{ route('information.category', 'informasi-serta-merta') }}">Informasi Serta Merta</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('information.dip') }}">Daftar Informasi Publik (DIP)</a></li>
                            <li><a href="{{ route('standards.section', 'biaya-layanan') }}">Biaya Memperoleh Informasi</a></li>
                        </ul>
                    </li>

                    {{-- Dropdown 4: Layanan PPID --}}
                    <li class="dropdown">
                        <a href="{{ route('services.request.create') }}" class="{{ request()->routeIs('services.*') || request()->routeIs('reports.*') ? 'active' : '' }}">
                            <span>Layanan PPID</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                        <ul>
                            <li class="dropdown">
                                <a href="{{ route('services.request.create') }}">
                                    <span>Formulir (Online)</span>
                                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                                </a>
                                <ul>
                                    <li><a href="{{ route('services.request.create') }}">Permohonan Informasi</a></li>
                                    <li><a href="{{ route('services.objection.create') }}">Pengajuan Keberatan</a></li>
                                    <li><a href="{{ route('services.track') }}">Lacak Status Layanan</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('services.forms') }}">Formulir (Manual / Unduh)</a></li>
                            <li><a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer">WA Layanan Masyarakat</a></li>
                            <li><a href="{{ route('information.dip') }}">Transparansi (DIP)</a></li>
                            <li><a href="{{ route('reports.index') }}">Laporan &amp; Statistik PPID</a></li>
                        </ul>
                    </li>

                    {{-- Dropdown 5: Layanan Informasi --}}
                    <li class="dropdown">
                        <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') || request()->routeIs('search') ? 'active' : '' }}">
                            <span>Layanan Informasi</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                        <ul>
                            <li><a href="{{ route('announcements.index') }}">Pengumuman &amp; Informasi</a></li>
                            <li><a href="{{ route('search') }}">Pencarian Dokumen</a></li>
                            <li><a href="{{ route('services.track') }}">Lacak Permohonan</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ route('home') }}#team">Tim PPID</a></li>
                    <li><a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Tentang Kami</a></li>
                </ul>

                <div class="flex items-center gap-2 xl:hidden">
                    <a href="{{ route('search') }}" aria-label="Cari informasi" class="mobile-nav-toggle">
                        <x-icon name="search" class="h-5 w-5" />
                    </a>
                    <button type="button" id="mobile-menu-toggle" class="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-menu-drawer" aria-label="Buka menu navigasi">
                        <x-icon name="menu" class="h-6 w-6" />
                    </button>
                </div>
            </nav>
        </div>
    </header>

    {{-- ======= Mobile Slide-In Drawer (Revised Thumb-Friendly Burger Menu) ======= --}}
    <div id="mobile-menu-drawer" class="mobile-drawer-backdrop no-print" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
        <div class="mobile-drawer-sheet">
            {{-- Drawer Header --}}
            <div class="flex items-center justify-between border-b border-slate-200 bg-[#141B17] px-4 py-3.5 text-white">
                <div class="flex items-center gap-2.5">
                    <img src="{{ $logoUrl }}" alt="Logo" class="h-9 w-9 object-contain">
                    <div class="leading-tight">
                        <span class="block font-heading text-sm font-extrabold tracking-wider text-[#C8A852]">PPID RESMI</span>
                        <span class="block text-[10px] text-white/80">PA Tanjung Karang Kelas IA</span>
                    </div>
                </div>
                <button type="button" id="mobile-menu-close" class="flex h-10 w-10 items-center justify-center rounded border border-white/20 text-white hover:bg-[#0F5C3A] cursor-pointer" aria-label="Tutup menu">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            {{-- Quick Search & Top 2 Actions --}}
            <div class="border-b border-slate-200 bg-[#f7f9f8] p-4">
                <form action="{{ route('search') }}" method="GET" class="flex gap-1.5">
                    <input type="search" name="q" required placeholder="Cari dokumen, DIP, SOP..." class="form-control bg-white py-2 text-sm">
                    <button type="submit" class="btn-primary shrink-0 px-3.5 py-2" aria-label="Cari">
                        <x-icon name="search" class="h-4 w-4" />
                    </button>
                </form>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('services.request.create') }}" class="btn-primary py-2.5 text-xs">Ajukan Info</a>
                    <a href="{{ route('services.track') }}" class="btn-outline py-2.5 text-xs">Lacak Status</a>
                </div>
            </div>

            {{-- Scrollable Touch-Friendly Accordion Links --}}
            <div class="flex-1 overflow-y-auto px-3 py-3">
                <a href="{{ route('home') }}" class="flex min-h-[46px] items-center rounded px-3 text-sm font-bold {{ request()->routeIs('home') ? 'bg-[#F2F8F5] text-[#0F5C3A]' : 'text-[#141B17]' }}">Beranda</a>
                @php
                    $mobMenus = [
                        'm-profil' => ['Profil PPID', [
                            ['Profil Singkat PPID', route('profile.section', 'profil-ppid')],
                            ['Tugas & Fungsi PPID', route('profile.section', 'tugas-dan-fungsi')],
                            ['Struktur & Pejabat PPID', route('profile.structure')],
                            ['Visi & Misi PPID', route('profile.section', 'visi-dan-misi')],
                        ]],
                        'm-regulasi' => ['Regulasi & SOP', [
                            ['Semua Regulasi', route('regulations.index')],
                            ['Dasar Hukum KIP', route('regulations.category', 'regulasi-kip')],
                            ['Peraturan & Pedoman', route('regulations.category', 'peraturan-dan-pedoman')],
                            ['SOP Layanan Informasi', route('regulations.category', 'sop-layanan-informasi')],
                            ['SK PPID', route('regulations.category', 'sk-ppid')],
                        ]],
                        'm-komitmen' => ['Komitmen & Informasi Publik', [
                            ['Maklumat Pelayanan', route('profile.section', 'maklumat-pelayanan')],
                            ['Prosedur Permohonan', route('standards.section', 'prosedur-permohonan-informasi')],
                            ['Prosedur Keberatan', route('standards.section', 'prosedur-pengajuan-keberatan')],
                            ['Informasi Berkala', route('information.category', 'informasi-berkala')],
                            ['Informasi Setiap Saat', route('information.category', 'informasi-tersedia-setiap-saat')],
                            ['Informasi Serta Merta', route('information.category', 'informasi-serta-merta')],
                            ['Daftar Informasi Publik (DIP)', route('information.dip')],
                            ['Informasi Dikecualikan', route('information.excluded')],
                            ['Biaya Layanan', route('standards.section', 'biaya-layanan')],
                        ]],
                        'm-layanan' => ['Layanan PPID', [
                            ['Ajukan Permohonan Online', route('services.request.create')],
                            ['Pengajuan Keberatan Online', route('services.objection.create')],
                            ['Lacak Status Permohonan', route('services.track')],
                            ['Formulir Manual / Unduh', route('services.forms')],
                            ['Laporan & Statistik PPID', route('reports.index')],
                        ]],
                    ];
                @endphp
                @foreach ($mobMenus as $id => [$title, $links])
                    <div class="mt-1 border-t border-slate-100 pt-1">
                        <button type="button" data-accordion-trigger="{{ $id }}" aria-expanded="false" class="flex min-h-[46px] w-full items-center justify-between rounded px-3 text-sm font-semibold text-[#141B17] hover:bg-slate-50 cursor-pointer">
                            <span>{{ $title }}</span>
                            <x-icon name="chevron-down" data-chevron class="h-4 w-4 text-slate-400 transition-transform" />
                        </button>
                        <div id="{{ $id }}" class="hidden space-y-0.5 rounded bg-[#f7f9f8] py-1.5 pl-4">
                            @foreach ($links as [$lbl, $url])
                                <a href="{{ $url }}" class="flex min-h-[40px] items-center px-3 text-xs font-medium text-slate-700 hover:text-[#0F5C3A]">{{ $lbl }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="mt-1 border-t border-slate-100 pt-1">
                    <a href="{{ route('announcements.index') }}" class="flex min-h-[46px] items-center rounded px-3 text-sm font-semibold text-[#141B17] hover:bg-slate-50">Pengumuman Resmi</a>
                    <a href="{{ route('contact') }}" class="flex min-h-[46px] items-center rounded px-3 text-sm font-semibold text-[#141B17] hover:bg-slate-50">Tentang Kami &amp; Kontak</a>
                </div>
            </div>

            {{-- Sticky Bottom Contact Bar in Drawer --}}
            <div class="grid grid-cols-2 gap-2 border-t border-slate-200 bg-[#f7f9f8] p-3">
                <a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer" class="flex min-h-[42px] items-center justify-center gap-1.5 rounded bg-[#0F5C3A] text-xs font-semibold text-white">
                    <x-icon name="message-square" class="h-4 w-4" />
                    <span>WhatsApp</span>
                </a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['office_phone'] ?? '0721708629') }}" class="flex min-h-[42px] items-center justify-center gap-1.5 rounded border border-slate-300 bg-white text-xs font-semibold text-[#141B17]">
                    <x-icon name="phone" class="h-4 w-4 text-[#0F5C3A]" />
                    <span>Telepon</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Global Flash Alerts --}}
    @if (session('success') || session('error'))
        <div class="day-container no-print mt-4">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main id="main" class="flex-1">
        @yield('content')
    </main>

    {{-- ======= 1:1 Floating Left "Website Ramah Disabilitas" Badge ======= --}}
    <button type="button" data-open-modal="a11y-modal" class="ramah-disabilitas-trigger no-print" aria-label="Buka menu aksesibilitas ramah disabilitas">
        <div class="flex items-center gap-2">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0F5C3A] text-white">
                <x-icon name="users" class="h-4 w-4" />
            </span>
            <div class="rd-text leading-tight">
                <p class="text-[9px] font-extrabold tracking-tight text-[#141B17] uppercase">Website Ini</p>
                <p class="text-[10px] font-extrabold text-[#0F5C3A] uppercase">Ramah Disabilitas</p>
                <p class="mt-0.5 text-[8px] text-slate-500">Klik untuk akses suara &amp; teks</p>
            </div>
        </div>
    </button>

    {{-- ======= Accessibility Pop-up Modal ======= --}}
    <div id="a11y-modal" data-modal class="no-print fixed inset-0 z-[9999] hidden items-center justify-center bg-black/70 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-label="Pengaturan Aksesibilitas">
        <div class="w-full max-w-md overflow-hidden rounded bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#141B17] px-5 py-4 text-white">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#C8A852]"></span>
                    <h3 class="font-heading text-base font-bold">Menu Ramah Disabilitas</h3>
                </div>
                <button type="button" data-close-modal class="text-white/70 hover:text-white cursor-pointer" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>
            <div class="space-y-4 p-5 text-sm">
                <p class="text-xs text-slate-600">Sesuaikan tampilan halaman atau aktifkan pembaca suara (Text-to-Speech Bahasa Indonesia).</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" id="a11y-font-inc" class="btn-outline py-2 text-xs">Perbesar Teks (A+)</button>
                    <button type="button" id="a11y-font-dec" class="btn-outline py-2 text-xs">Perkecil Teks (A-)</button>
                    <button type="button" id="a11y-contrast" class="btn-outline py-2 text-xs">Kontras Tinggi</button>
                    <button type="button" id="a11y-reset" class="btn-outline py-2 text-xs">Reset Tampilan</button>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#191919]">Pembaca Suara (Blok Teks)</span>
                        <button type="button" id="a11y-tts-toggle" class="btn-primary px-3 py-1.5 text-xs">Aktifkan / Matikan</button>
                    </div>
                    <p id="a11y-tts-status" class="mt-2 text-[11px] text-slate-500">Nonaktif</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ======= 1:1 Floating Live Chat / Help Pop-up Widget ======= --}}
    <div class="no-print fixed right-[14px] bottom-[120px] z-[995] md:right-[18px] md:bottom-[68px]">
        <div id="live-chat-popup" class="mb-3 hidden w-80 overflow-hidden rounded border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#0F5C3A] px-4 py-3 text-white">
                <div>
                    <p class="font-heading text-sm font-bold">Layanan Bantuan PPID</p>
                    <p class="text-[11px] text-white/85">PA Tanjung Karang Kelas IA</p>
                </div>
                <button type="button" id="live-chat-close" class="text-white/80 hover:text-white cursor-pointer" aria-label="Tutup bantuan">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
            <div class="space-y-2.5 p-4 text-xs">
                <p class="text-slate-600">Assalamu'alaikum. Silakan pilih layanan cepat PPID berikut:</p>
                <a href="{{ route('services.request.create') }}" class="flex items-center justify-between rounded border border-slate-200 px-3 py-2 font-semibold text-[#141B17] hover:border-[#0F5C3A] hover:text-[#0F5C3A]">
                    <span>Ajukan Permohonan Informasi</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
                <a href="{{ route('services.track') }}" class="flex items-center justify-between rounded border border-slate-200 px-3 py-2 font-semibold text-[#141B17] hover:border-[#0F5C3A] hover:text-[#0F5C3A]">
                    <span>Lacak Status Permohonan</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
                <a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 rounded bg-[#0F5C3A] px-3 py-2.5 font-semibold text-white hover:bg-[#167349]">
                    <x-icon name="message-square" class="h-4 w-4" />
                    <span>Chat WhatsApp ({{ $siteSettings['office_whatsapp'] ?? '0851-2666-0188' }})</span>
                </a>
            </div>
        </div>
        <button type="button" id="live-chat-toggle" aria-label="Buka Pusat Bantuan" class="flex h-11 w-11 items-center justify-center rounded-full bg-[#141B17] text-white shadow-lg ring-2 ring-[#0F5C3A] transition hover:bg-[#0F5C3A] cursor-pointer">
            <x-icon name="message-square" class="h-5 w-5" />
        </button>
    </div>

    {{-- ======= Mobile Bottom Thumb Bar (< 768px) ======= --}}
    <nav class="mobile-bottom-bar no-print" aria-label="Navigasi Cepat Mobile">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <x-icon name="building" class="h-5 w-5" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('information.dip') }}" class="{{ request()->routeIs('information.*') ? 'active' : '' }}">
            <x-icon name="table" class="h-5 w-5" />
            <span>Info DIP</span>
        </a>
        <a href="{{ route('services.request.create') }}" class="{{ request()->routeIs('services.request.*') ? 'active' : '' }}">
            <x-icon name="file-check" class="h-5 w-5" />
            <span>Ajukan</span>
        </a>
        <a href="{{ route('services.track') }}" class="{{ request()->routeIs('services.track*') ? 'active' : '' }}">
            <x-icon name="search" class="h-5 w-5" />
            <span>Lacak</span>
        </a>
    </nav>

    {{-- ======= 1:1 Back to Top Red Square Button ======= --}}
    <a href="#" id="back-to-top" class="back-to-top no-print" aria-label="Kembali ke atas">
        <x-icon name="chevron-down" class="h-5 w-5 rotate-180" />
    </a>

    {{-- ======= 1:1 Footer (#0c0c0c, 3-column with Google Map) ======= --}}
    <footer id="footer" class="no-print">
        <div class="footer-top">
            <div class="day-container">
                <div class="grid gap-8 md:grid-cols-12">
                    <div class="footer-contact md:col-span-3">
                        <h3>PA Tanjung Karang</h3>
                        <p>
                            {{ $siteSettings['office_address'] ?? 'Jl. Untung Suropati No. 2, Kampung Baru, Kec. Kedaton, Kota Bandar Lampung, Provinsi Lampung 35148' }}
                            <br><br>
                            <strong>Phone:</strong> {{ $siteSettings['office_phone'] ?? '(0721) 708629' }}<br>
                            <strong>WhatsApp:</strong> {{ $siteSettings['office_whatsapp'] ?? '0851-2666-0188' }}<br>
                            <strong>Email:</strong> {{ $siteSettings['office_email'] ?? 'patanjungkarang@rocketmail.com' }}
                        </p>
                    </div>

                    <div class="md:col-span-6">
                        <iframe
                            title="Peta Lokasi Pengadilan Agama Tanjung Karang Kelas IA"
                            src="https://maps.google.com/maps?q=Pengadilan%20Agama%20Tanjung%20Karang%20Jl.%20Untung%20Suropati%20No.%202%20Bandar%20Lampung&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            style="border:0; width: 100%; height: 220px;"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>

                    <div class="footer-contact md:col-span-3">
                        <h3>Media Sosial</h3>
                        <p>Mari ikuti dan dukung program/kegiatan Pengadilan Agama Tanjung Karang Kelas IA melalui saluran resmi berikut:</p>
                        <div class="social-links mt-4 flex items-center gap-2">
                            <a href="https://www.instagram.com/patanjungkarang/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Resmi PA Tanjung Karang"><x-icon name="globe" class="h-4 w-4" /></a>
                            <a href="https://www.facebook.com/patanjungkarang.patnk" target="_blank" rel="noopener noreferrer" aria-label="Facebook Resmi PA Tanjung Karang"><x-icon name="users" class="h-4 w-4" /></a>
                            <a href="https://api.whatsapp.com/send/?phone={{ $waClean }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Resmi"><x-icon name="message-square" class="h-4 w-4" /></a>
                            <a href="mailto:{{ $siteSettings['office_email'] ?? 'patanjungkarang@rocketmail.com' }}" aria-label="Email Resmi"><x-icon name="mail" class="h-4 w-4" /></a>
                        </div>
                        <div class="mt-4 text-xs text-white/50">
                            <a href="{{ route('sitemap') }}" class="hover:text-white">Peta Situs</a> &bull;
                            <a href="{{ route('profile.section', 'maklumat-pelayanan') }}" class="hover:text-white">Maklumat Pelayanan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-white/60">
            <div class="day-container">
                &copy; {{ now()->year }} <strong>PPID Pengadilan Agama Tanjung Karang Kelas IA</strong> — Mahkamah Agung Republik Indonesia.
            </div>
        </div>
    </footer>
</body>
</html>
