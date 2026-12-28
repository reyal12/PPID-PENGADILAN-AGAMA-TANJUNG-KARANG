@extends('layouts.auth')
@section('title', 'Login Administrator PPID')

@section('content')
@php
    $logoUrl = !empty($siteSettings['institution_logo'])
        ? asset('storage/' . $siteSettings['institution_logo'])
        : asset('images/official/logo-resmi-patk-hijau.jpeg');
@endphp

<div class="grid min-h-screen lg:grid-cols-12">
    {{-- Institutional Side Panel --}}
    <div class="relative hidden flex-col justify-between overflow-hidden bg-navy-950 bg-institutional-pattern p-12 text-white lg:col-span-6 lg:flex">
        <div class="flex items-center gap-3">
            <img src="{{ $logoUrl }}" alt="Logo" class="h-12 w-12 object-contain">
            <div>
                <p class="text-xs font-bold tracking-widest text-gold-400 uppercase">Mahkamah Agung RI</p>
                <p class="font-heading text-base font-bold">PA Tanjung Karang Kelas IA</p>
            </div>
        </div>

        <div class="max-w-lg">
            <span class="inline-flex items-center gap-2 rounded-full border border-gold-500/40 bg-gold-500/10 px-3 py-1 text-xs font-semibold text-gold-400">
                <x-icon name="shield-check" class="h-3.5 w-3.5" />
                <span>Sistem Informasi PPID Terpadu</span>
            </span>
            <h1 class="mt-5 font-heading text-3xl font-bold leading-tight text-white">
                Panel Administrasi Pejabat Pengelola Informasi dan Dokumentasi
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-slate-300">
                Kelola permohonan informasi publik, pengajuan keberatan, katalog dokumen, Daftar Informasi Publik (DIP), regulasi, dan pelaporan layanan secara terpusat dan teraudit.
            </p>
        </div>

        <p class="text-xs text-slate-400">
            Akses terbatas khusus petugas resmi PPID Pengadilan Agama Tanjung Karang Kelas IA. Seluruh aktivitas dicatat dalam audit log.
        </p>
    </div>

    {{-- Login Form --}}
    <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:col-span-6 lg:px-20">
        <div class="mx-auto w-full max-w-md">
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <img src="{{ $logoUrl }}" alt="Logo" class="h-10 w-10 object-contain">
                <div>
                    <p class="text-[11px] font-bold tracking-wider text-gold-600 uppercase">PPID Resmi</p>
                    <p class="font-heading text-sm font-bold text-navy-900">PA Tanjung Karang Kelas IA</p>
                </div>
            </div>

            <div class="card-institutional p-7 sm:p-9">
                <div class="mb-6">
                    <h2 class="font-heading text-2xl font-bold text-navy-900">Masuk Dashboard</h2>
                    <p class="mt-1 text-sm text-slate-500">Masukkan kredensial petugas PPID yang terdaftar.</p>
                </div>

                @if (session('status'))
                    <div class="mb-5"><x-alert type="info">{{ session('status') }}</x-alert></div>
                @endif

                @if ($errors->any())
                    <div class="mb-5"><x-alert type="error">{{ $errors->first() }}</x-alert></div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="form-label">Email Petugas</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@pa-tanjungkarang.go.id" class="form-control">
                    </div>

                    <div>
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="form-control">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-navy-900 focus:ring-royal-600">
                            <span>Ingat sesi ini</span>
                        </label>
                        <a href="{{ route('home') }}" class="font-medium text-royal-600 hover:text-navy-900">Kembali ke Portal</a>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3">
                        <x-icon name="lock" class="h-4 w-4" />
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
