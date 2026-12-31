<!doctype html>
<html lang="id" class="h-full bg-surface-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin PPID PA Tanjung Karang Kelas IA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-surface-50 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $logoUrl = !empty($siteSettings['institution_logo'])
            ? asset('storage/' . $siteSettings['institution_logo'])
            : asset('images/official/logo-resmi-patk-hijau.jpeg');
    @endphp

    <div class="flex min-h-full">
        {{-- Mobile Sidebar Overlay --}}
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-navy-950/60 backdrop-blur-xs lg:hidden"></div>

        {{-- Structured Sidebar --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-navy-950 text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex items-center gap-3 border-b border-navy-800 px-5 py-4">
                <img src="{{ $logoUrl }}" alt="Logo" class="h-9 w-9 shrink-0 object-contain">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold tracking-widest text-gold-400 uppercase">Panel Administrasi</p>
                    <p class="truncate font-heading text-sm font-bold text-white">PPID PA Tanjung Karang</p>
                </div>
            </div>

            <nav aria-label="Menu Dashboard Admin" class="flex-1 space-y-6 overflow-y-auto px-3 py-5 text-sm">
                <div>
                    <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Overview</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-royal-600 text-white shadow-xs' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                        <x-icon name="layout-dashboard" class="h-4 w-4" />
                        <span>Dashboard Overview</span>
                    </a>
                </div>

                @if ($user->hasPermission('manage_requests') || $user->hasPermission('manage_objections'))
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Layanan Publik</p>
                        <div class="space-y-1">
                            @if ($user->hasPermission('manage_requests'))
                                <a href="{{ route('admin.requests.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.requests.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                    <x-icon name="inbox" class="h-4 w-4" />
                                    <span>Permohonan Informasi</span>
                                </a>
                            @endif
                            @if ($user->hasPermission('manage_objections'))
                                <a href="{{ route('admin.objections.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.objections.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                    <x-icon name="shield-alert" class="h-4 w-4" />
                                    <span>Pengajuan Keberatan</span>
                                </a>
                            @endif
                            <a href="{{ route('admin.generated-documents.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.generated-documents.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="printer" class="h-4 w-4" />
                                <span>Arsip PDF Resmi</span>
                            </a>
                        </div>
                    </div>
                @endif

                @if ($user->hasPermission('manage_documents'))
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Informasi & Regulasi</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.documents.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.documents.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="file-text" class="h-4 w-4" />
                                <span>Dokumen & Regulasi</span>
                            </a>
                            <a href="{{ route('admin.dip.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.dip.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="table" class="h-4 w-4" />
                                <span>Daftar Informasi Publik</span>
                            </a>
                            <a href="{{ route('admin.excluded.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.excluded.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="lock" class="h-4 w-4" />
                                <span>Informasi Dikecualikan</span>
                            </a>
                        </div>
                    </div>
                @endif

                @if ($user->hasPermission('manage_content'))
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Konten Website</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.content.profiles') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.content.profiles*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="book-open" class="h-4 w-4" />
                                <span>Profil & Standar Layanan</span>
                            </a>
                            <a href="{{ route('admin.content.structures') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.content.structures*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="building" class="h-4 w-4" />
                                <span>Struktur & Pejabat</span>
                            </a>
                            <a href="{{ route('admin.content.announcements') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.content.announcements*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="megaphone" class="h-4 w-4" />
                                <span>Informasi Terbaru</span>
                            </a>
                            <a href="{{ route('admin.content.galleries') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.content.galleries*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                <x-icon name="image" class="h-4 w-4" />
                                <span>Dokumentasi & Penghargaan</span>
                            </a>
                        </div>
                    </div>
                @endif

                @if ($user->hasPermission('manage_reports') || $user->hasPermission('manage_users') || $user->hasPermission('manage_settings'))
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Laporan & Sistem</p>
                        <div class="space-y-1">
                            @if ($user->hasPermission('manage_reports'))
                                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                    <x-icon name="bar-chart" class="h-4 w-4" />
                                    <span>Laporan & Rekapitulasi</span>
                                </a>
                            @endif
                            @if ($user->hasPermission('manage_users'))
                                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                    <x-icon name="users" class="h-4 w-4" />
                                    <span>Pengguna, Role & Audit</span>
                                </a>
                            @endif
                            @if ($user->hasPermission('manage_settings'))
                                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-royal-600 text-white' : 'text-slate-300 hover:bg-navy-800 hover:text-white' }}">
                                    <x-icon name="settings" class="h-4 w-4" />
                                    <span>Pengaturan Portal</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </nav>

            <div class="border-t border-navy-800 p-4">
                <a href="{{ route('home') }}" target="_blank" class="mb-3 flex items-center justify-center gap-2 rounded-lg border border-navy-700 bg-navy-900 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-navy-800">
                    <x-icon name="external-link" class="h-3.5 w-3.5 text-gold-400" />
                    <span>Lihat Website Publik</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-rose-600/90 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-600 cursor-pointer">
                        <x-icon name="log-out" class="h-3.5 w-3.5" />
                        <span>Keluar Sesi</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Workspace --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-3.5 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" id="admin-sidebar-toggle" aria-label="Buka sidebar" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden cursor-pointer">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div>
                        <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase">@yield('breadcrumb', 'Admin PPID')</p>
                        <h1 class="font-heading text-lg font-bold text-navy-900 sm:text-xl">@yield('title', 'Dashboard Overview')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @yield('header-actions')
                    <div class="hidden items-center gap-2.5 rounded-full border border-slate-200 bg-surface-50 py-1 pr-3.5 pl-1.5 sm:flex">
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-navy-900 text-xs font-bold text-gold-400">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="text-left leading-tight">
                            <p class="text-xs font-semibold text-navy-900">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $user->role?->name ?? 'Petugas' }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6"><x-alert type="success">{{ session('success') }}</x-alert></div>
                @endif
                @if (session('error'))
                    <div class="mb-6"><x-alert type="error">{{ session('error') }}</x-alert></div>
                @endif
                @if ($errors->any())
                    <div class="mb-6">
                        <x-alert type="error" title="Terdapat kesalahan input">
                            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
