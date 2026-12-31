@extends('layouts.public')
@section('title', 'Kontak & Pusat Bantuan PPID')

@section('content')
<x-page-header
    eyebrow="Layanan Informasi"
    title="Kontak &amp; Pusat Bantuan PPID"
    subtitle="Saluran komunikasi resmi Meja Layanan Informasi (PTSP) Pengadilan Agama Tanjung Karang Kelas IA."
    :breadcrumbs="[['label' => 'Layanan'], ['label' => 'Kontak PPID']]"
/>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="space-y-4 lg:col-span-5">
            <div class="card-institutional p-6">
                <h2 class="font-heading text-lg font-bold text-navy-900">Informasi Kantor Resmi</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" />
                        <div>
                            <dt class="text-xs font-semibold text-slate-500">Alamat Kantor</dt>
                            <dd class="mt-0.5 font-medium text-navy-900">{{ $siteSettings['office_address'] ?? 'Jl. Untung Suropati No. 2, Kampung Baru, Kec. Kedaton, Kota Bandar Lampung 35148' }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" />
                        <div>
                            <dt class="text-xs font-semibold text-slate-500">Telepon / Faksimili</dt>
                            <dd class="mt-0.5 font-medium text-navy-900">{{ $siteSettings['office_phone'] ?? '(0721) 708629' }} / {{ $siteSettings['office_fax'] ?? '(0721) 787226' }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="message-square" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                        <div>
                            <dt class="text-xs font-semibold text-slate-500">WhatsApp Layanan Informasi</dt>
                            <dd class="mt-0.5 font-medium text-navy-900">{{ $siteSettings['office_whatsapp'] ?? '0851-2666-0188' }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="mail" class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" />
                        <div>
                            <dt class="text-xs font-semibold text-slate-500">Email Resmi</dt>
                            <dd class="mt-0.5 font-medium text-navy-900">{{ $siteSettings['office_email'] ?? 'patanjungkarang@rocketmail.com' }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-gold-600" />
                        <div>
                            <dt class="text-xs font-semibold text-slate-500">Jam Pelayanan</dt>
                            <dd class="mt-0.5 text-slate-700">{{ $siteSettings['service_hours'] ?? 'Senin–Kamis 08.00–16.30 WIB | Jumat 08.00–17.00 WIB' }}</dd>
                        </div>
                    </div>
                </dl>
            </div>

            <div class="card-institutional bg-navy-900 p-6 text-white">
                <h3 class="font-heading text-base font-bold">Butuh Informasi Tertentu?</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-300">Gunakan formulir daring untuk mengajukan permohonan informasi secara resmi dan mendapatkan nomor registrasi elektronik.</p>
                <div class="mt-4 flex flex-wrap gap-2.5">
                    <a href="{{ route('services.request.create') }}" class="btn-gold text-xs">Ajukan Permohonan</a>
                    <a href="{{ route('services.track') }}" class="btn-outline-light text-xs">Lacak Status</a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card-institutional h-full overflow-hidden p-2">
                <iframe
                    title="Lokasi Pengadilan Agama Tanjung Karang Kelas IA"
                    src="https://maps.google.com/maps?q=Pengadilan%20Agama%20Tanjung%20Karang%20Jl.%20Untung%20Suropati%20No.%202%20Bandar%20Lampung&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    class="h-full min-h-[420px] w-full rounded-lg border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </div>
</section>
@endsection
