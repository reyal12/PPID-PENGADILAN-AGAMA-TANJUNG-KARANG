@extends('layouts.public')
@section('title', 'Ajukan Permohonan Informasi Publik')

@section('content')
<x-page-header
    eyebrow="Layanan Informasi Elektronik"
    title="Formulir Permohonan Informasi Publik"
    subtitle="Isi seluruh bagian formulir dengan data yang benar. Setelah terkirim, sistem akan menerbitkan Nomor Registrasi dan Kode Akses untuk pelacakan status."
    :breadcrumbs="[['label' => 'Layanan'], ['label' => 'Ajukan Permohonan']]"
/>

<section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    @if ($errors->any())
        <div class="mb-6">
            <x-alert type="error" title="Mohon periksa kembali isian formulir Anda">
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        </div>
    @endif

    <form method="POST" action="{{ route('services.request.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="hidden" aria-hidden="true">
            <label for="website_url_trap">Jangan isi kolom ini</label>
            <input id="website_url_trap" name="website_url_trap" type="text" tabindex="-1" autocomplete="off">
        </div>

        {{-- Section 1: Identitas Pemohon --}}
        <div class="card-institutional p-6 sm:p-8">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="text-xs font-semibold text-slate-500">1.</span>
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Identitas Pemohon</h2>
                    <p class="text-xs text-slate-500">Data identitas dilindungi dan hanya digunakan untuk verifikasi layanan PPID.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="type" class="form-label">Kategori Pemohon <span class="text-[#0F5C3A]">*</span></label>
                    <select id="type" name="type" data-toggle-target="org-name-wrapper" data-toggle-value="lembaga,kelompok" class="form-control" required>
                        <option value="perorangan" @selected(old('type', 'perorangan') === 'perorangan')>Perorangan</option>
                        <option value="lembaga" @selected(old('type') === 'lembaga')>Badan Hukum / Lembaga</option>
                        <option value="kelompok" @selected(old('type') === 'kelompok')>Kelompok Orang</option>
                    </select>
                </div>

                <div>
                    <label for="name" class="form-label">Nama Lengkap Pemohon <span class="text-[#0F5C3A]">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Sesuai kartu identitas" class="form-control">
                </div>

                <div id="org-name-wrapper" class="hidden sm:col-span-2">
                    <label for="organization_name" class="form-label">Nama Lembaga / Instansi / Kelompok</label>
                    <input id="organization_name" name="organization_name" type="text" value="{{ old('organization_name') }}" placeholder="Nama resmi badan hukum atau organisasi" class="form-control">
                </div>

                <div>
                    <label for="identity_type" class="form-label">Jenis Identitas <span class="text-[#0F5C3A]">*</span></label>
                    <select id="identity_type" name="identity_type" class="form-control" required>
                        @foreach (['KTP', 'SIM', 'Paspor', 'Akta Lembaga'] as $idType)
                            <option value="{{ $idType }}" @selected(old('identity_type', 'KTP') === $idType)>{{ $idType }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="identity_number" class="form-label">Nomor Identitas (NIK / Nomor Resmi) <span class="text-[#0F5C3A]">*</span></label>
                    <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number') }}" required minlength="6" maxlength="30" placeholder="Masukkan 16 digit NIK untuk KTP" class="form-control">
                    <p class="form-help">Untuk KTP, nomor identitas wajib terdiri dari 16 digit angka.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="occupation" class="form-label">Pekerjaan (Opsional)</label>
                    <input id="occupation" name="occupation" type="text" value="{{ old('occupation') }}" placeholder="Contoh: Mahasiswa, Peneliti, Advokat, Wiraswasta" class="form-control">
                </div>
            </div>
        </div>

        {{-- Section 2: Informasi Kontak --}}
        <div class="card-institutional p-6 sm:p-8">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="text-xs font-semibold text-slate-500">2.</span>
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Informasi Kontak</h2>
                    <p class="text-xs text-slate-500">Digunakan untuk pengiriman pemberitahuan tertulis dan tanggapan permohonan.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="form-label">Alamat Email Aktif <span class="text-[#0F5C3A]">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@contoh.com" class="form-control">
                </div>
                <div>
                    <label for="phone" class="form-label">Nomor Telepon / WhatsApp <span class="text-[#0F5C3A]">*</span></label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="form-control">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="form-label">Alamat Lengkap <span class="text-[#0F5C3A]">*</span></label>
                    <textarea id="address" name="address" rows="3" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Provinsi" class="form-control">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section 3: Rincian Informasi yang Diminta --}}
        <div class="card-institutional p-6 sm:p-8">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="text-xs font-semibold text-slate-500">3.</span>
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Rincian &amp; Tujuan Penggunaan Informasi</h2>
                    <p class="text-xs text-slate-500">Jelaskan secara spesifik informasi yang Anda butuhkan agar petugas dapat memproses dengan tepat.</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="request_subject" class="form-label">Judul / Subjek Informasi <span class="text-[#0F5C3A]">*</span></label>
                    <input id="request_subject" name="request_subject" type="text" value="{{ old('request_subject') }}" required placeholder="Contoh: Salinan Laporan Kinerja Instansi Tahun 2025" class="form-control">
                </div>

                <div>
                    <label for="details" class="form-label">Rincian Informasi yang Dibutuhkan <span class="text-[#0F5C3A]">*</span></label>
                    <textarea id="details" name="details" rows="4" required minlength="15" placeholder="Uraikan secara rinci jenis data, periode tahun, atau dokumen yang dimohonkan..." class="form-control">{{ old('details') }}</textarea>
                </div>

                <div>
                    <label for="purpose" class="form-label">Tujuan Penggunaan Informasi <span class="text-[#0F5C3A]">*</span></label>
                    <textarea id="purpose" name="purpose" rows="3" required minlength="10" placeholder="Jelaskan tujuan penggunaan informasi (misal: penelitian akademik, referensi publik, dll.)" class="form-control">{{ old('purpose') }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="obtain_method" class="form-label">Cara Memperoleh Informasi <span class="text-[#0F5C3A]">*</span></label>
                        <select id="obtain_method" name="obtain_method" class="form-control" required>
                            <option value="mendapat_salinan" @selected(old('obtain_method', 'mendapat_salinan') === 'mendapat_salinan')>Mendapat Salinan</option>
                            <option value="melihat_membaca" @selected(old('obtain_method') === 'melihat_membaca')>Melihat / Membaca</option>
                        </select>
                    </div>
                    <div>
                        <label for="copy_format" class="form-label">Bentuk Salinan <span class="text-[#0F5C3A]">*</span></label>
                        <select id="copy_format" name="copy_format" class="form-control" required>
                            <option value="softcopy" @selected(old('copy_format', 'softcopy') === 'softcopy')>Softcopy / Elektronik (Gratis)</option>
                            <option value="hardcopy" @selected(old('copy_format') === 'hardcopy')>Hardcopy / Tercetak</option>
                        </select>
                    </div>
                    <div>
                        <label for="delivery_method" class="form-label">Cara Pengiriman <span class="text-[#0F5C3A]">*</span></label>
                        <select id="delivery_method" name="delivery_method" class="form-control" required>
                            <option value="email" @selected(old('delivery_method', 'email') === 'email')>Dikirim via Email</option>
                            <option value="online" @selected(old('delivery_method') === 'online')>Unduh Elektronik / Online</option>
                            <option value="ambil_langsung" @selected(old('delivery_method') === 'ambil_langsung')>Ambil Langsung di Meja PPID</option>
                            <option value="pos" @selected(old('delivery_method') === 'pos')>Pengiriman Pos / Kurir</option>
                        </select>
                        <p class="form-help">Hardcopy wajib Ambil Langsung atau Pos/Kurir.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Kuasa Pemohon (Opsional) --}}
        <div class="card-institutional p-6 sm:p-8">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold text-slate-500">4.</span>
                    <div>
                        <h2 class="font-heading text-base font-bold text-navy-900">Informasi Kuasa Pemohon (Opsional)</h2>
                        <p class="text-xs text-slate-500">Centang apabila permohonan diajukan melalui kuasa pemohon.</p>
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-navy-900 cursor-pointer">
                    <input type="checkbox" name="has_proxy" value="1" data-toggle-target="proxy-fields" @checked(old('has_proxy')) class="h-4 w-4 rounded border-slate-300 text-navy-900">
                    <span>Menggunakan Kuasa</span>
                </label>
            </div>

            <div id="proxy-fields" class="mt-5 hidden grid gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2">
                <div>
                    <label for="proxy_name" class="form-label">Nama Kuasa Pemohon <span class="text-[#0F5C3A]">*</span></label>
                    <input id="proxy_name" name="proxy_name" type="text" value="{{ old('proxy_name') }}" class="form-control">
                </div>
                <div>
                    <label for="proxy_phone" class="form-label">Nomor Telepon Kuasa <span class="text-[#0F5C3A]">*</span></label>
                    <input id="proxy_phone" name="proxy_phone" type="tel" value="{{ old('proxy_phone') }}" class="form-control">
                </div>
                <div>
                    <label for="proxy_letter_number" class="form-label">Nomor Surat Kuasa <span class="text-[#0F5C3A]">*</span></label>
                    <input id="proxy_letter_number" name="proxy_letter_number" type="text" value="{{ old('proxy_letter_number') }}" placeholder="Contoh: 01/SK-KUS/XII/2026" class="form-control">
                </div>
                <div>
                    <label for="power_of_attorney" class="form-label">Unggah Surat Kuasa <span class="text-[#0F5C3A]">*</span></label>
                    <input id="power_of_attorney" name="power_of_attorney" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
                    <p class="form-help">Wajib jika menggunakan kuasa (PDF/JPG/PNG, maks 3 MB).</p>
                </div>
                <div class="sm:col-span-2">
                    <label for="proxy_address" class="form-label">Alamat Kuasa <span class="text-[#0F5C3A]">*</span></label>
                    <textarea id="proxy_address" name="proxy_address" rows="2" class="form-control">{{ old('proxy_address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Section 5: Lampiran Persyaratan --}}
        <div class="card-institutional p-6 sm:p-8">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="text-xs font-semibold text-slate-500">5.</span>
                <div>
                    <h2 class="font-heading text-base font-bold text-navy-900">Lampiran Persyaratan</h2>
                    <p class="text-xs text-slate-500">Berkas identitas disimpan di penyimpanan privat terenkripsi dan tidak dapat diakses publik.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="identity_card" class="form-label">Pindaian Kartu Identitas (KTP/SIM/Paspor/Akta) <span class="text-[#0F5C3A]">*</span></label>
                    <input id="identity_card" name="identity_card" type="file" required accept=".pdf,.jpg,.jpeg,.png" data-file-preview="identity-preview" class="form-control">
                    <p class="form-help">Wajib. Disimpan di penyimpanan privat, tidak tampil di PDF publik. Format: PDF, JPG, PNG, maks 2 MB.</p>
                    <p id="identity-preview" class="mt-1 text-xs font-semibold text-royal-600"></p>
                </div>

                <div>
                    <label for="attachments" class="form-label">Lampiran Pendukung Lainnya (Opsional)</label>
                    <input id="attachments" name="attachments[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" data-file-preview="attachments-preview" class="form-control">
                    <p class="form-help">Maksimal 3 file (PDF, JPG, PNG, DOC/DOCX), @ 3 MB.</p>
                    <p id="attachments-preview" class="mt-1 text-xs font-semibold text-royal-600"></p>
                </div>
            </div>
        </div>

        {{-- Section 6: Pernyataan & Pengiriman --}}
        <div class="card-institutional p-6 sm:p-8">
            <label class="flex items-start gap-3 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" name="statement_agreed" value="1" required class="mt-1 h-4 w-4 rounded border-slate-300 text-navy-900 focus:ring-royal-600">
                <span>Saya menyatakan bahwa seluruh data dan informasi yang diisikan pada formulir ini adalah benar dan dapat dipertanggungjawabkan sesuai ketentuan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</span>
            </label>

            <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('home') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-primary px-7 py-3">
                    <x-icon name="file-check" class="h-4 w-4" />
                    <span>Kirim Permohonan Informasi</span>
                </button>
            </div>
        </div>
    </form>
</section>
@endsection
