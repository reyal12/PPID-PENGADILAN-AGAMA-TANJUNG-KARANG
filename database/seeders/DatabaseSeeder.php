<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\ExcludedInformation;
use App\Models\ObjectionReason;
use App\Models\OrganizationProfile;
use App\Models\OrganizationStructure;
use App\Models\Permission;
use App\Models\PublicInformationList;
use App\Models\Role;
use App\Models\ServiceReport;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Permissions
        $permissionsData = [
            ['name' => 'Kelola Permohonan Informasi', 'slug' => 'manage_requests', 'group' => 'layanan'],
            ['name' => 'Kelola Pengajuan Keberatan', 'slug' => 'manage_objections', 'group' => 'layanan'],
            ['name' => 'Kelola Dokumen & DIP', 'slug' => 'manage_documents', 'group' => 'informasi'],
            ['name' => 'Kelola Konten Website', 'slug' => 'manage_content', 'group' => 'konten'],
            ['name' => 'Kelola Laporan & Statistik', 'slug' => 'manage_reports', 'group' => 'laporan'],
            ['name' => 'Kelola Pengguna & Peran', 'slug' => 'manage_users', 'group' => 'sistem'],
            ['name' => 'Kelola Pengaturan Portal', 'slug' => 'manage_settings', 'group' => 'sistem'],
        ];

        $permissions = [];
        foreach ($permissionsData as $p) {
            $permissions[$p['slug']] = Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // 2. Roles
        $superAdmin = Role::firstOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Admin', 'description' => 'Akses penuh seluruh modul portal dan pengaturan sistem PPID.']
        );
        $atasanPpid = Role::firstOrCreate(
            ['slug' => 'atasan-ppid'],
            ['name' => 'Atasan PPID', 'description' => 'Memantau layanan informasi, menangani keberatan, dan memverifikasi laporan.']
        );
        $ppidRole = Role::firstOrCreate(
            ['slug' => 'ppid'],
            ['name' => 'PPID Pelaksana', 'description' => 'Mengelola permohonan informasi, dokumen publik, regulasi, dan konten.']
        );
        $petugasRole = Role::firstOrCreate(
            ['slug' => 'petugas-informasi'],
            ['name' => 'Petugas Informasi', 'description' => 'Melakukan verifikasi dan pemrosesan permohonan informasi serta keberatan.']
        );
        $editorRole = Role::firstOrCreate(
            ['slug' => 'editor-konten'],
            ['name' => 'Editor Konten', 'description' => 'Mengelola publikasi dokumen, pengumuman, dan profil kelembagaan.']
        );

        $superAdmin->permissions()->sync(collect($permissions)->pluck('id'));
        $atasanPpid->permissions()->sync([
            $permissions['manage_requests']->id,
            $permissions['manage_objections']->id,
            $permissions['manage_reports']->id,
            $permissions['manage_documents']->id,
        ]);
        $ppidRole->permissions()->sync([
            $permissions['manage_requests']->id,
            $permissions['manage_objections']->id,
            $permissions['manage_documents']->id,
            $permissions['manage_content']->id,
            $permissions['manage_reports']->id,
        ]);
        $petugasRole->permissions()->sync([
            $permissions['manage_requests']->id,
            $permissions['manage_objections']->id,
        ]);
        $editorRole->permissions()->sync([
            $permissions['manage_content']->id,
            $permissions['manage_documents']->id,
        ]);

        // 3. Default Users (development/staging credentials — rotate before production!)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@ppid-tanjungkarang.test'],
            [
                'name' => 'Administrator PPID',
                'password' => Hash::make('ChangeMe!123'),
                'role_id' => $superAdmin->id,
                'position' => 'Administrator Sistem PPID',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'petugas@ppid-tanjungkarang.test'],
            [
                'name' => 'Petugas Layanan Informasi',
                'password' => Hash::make('Petugas!123'),
                'role_id' => $petugasRole->id,
                'position' => 'Petugas Meja Informasi PPID',
                'is_active' => true,
            ]
        );

        // 4. Official Verified Settings (PA Tanjung Karang Kelas IA)
        $settings = [
            ['key' => 'site_name', 'group' => 'identitas', 'label' => 'Nama Portal', 'value' => 'Portal PPID Pengadilan Agama Tanjung Karang Kelas IA', 'type' => 'text'],
            ['key' => 'institution_name', 'group' => 'identitas', 'label' => 'Nama Satuan Kerja', 'value' => 'Pengadilan Agama Tanjung Karang Kelas IA', 'type' => 'text'],
            ['key' => 'parent_court', 'group' => 'identitas', 'label' => 'Pengadilan Tingkat Banding', 'value' => 'Pengadilan Tinggi Agama Bandar Lampung', 'type' => 'text'],
            ['key' => 'directorate', 'group' => 'identitas', 'label' => 'Direktorat Jenderal', 'value' => 'Direktorat Jenderal Badan Peradilan Agama', 'type' => 'text'],
            ['key' => 'supreme_court', 'group' => 'identitas', 'label' => 'Lembaga Induk', 'value' => 'Mahkamah Agung Republik Indonesia', 'type' => 'text'],
            ['key' => 'office_address', 'group' => 'kontak', 'label' => 'Alamat Kantor Resmi', 'value' => 'Jl. Untung Suropati No. 2, Kampung Baru, Kec. Kedaton, Kota Bandar Lampung, Provinsi Lampung 35148', 'type' => 'textarea'],
            ['key' => 'office_phone', 'group' => 'kontak', 'label' => 'Telepon Resmi', 'value' => '(0721) 708629', 'type' => 'text'],
            ['key' => 'office_fax', 'group' => 'kontak', 'label' => 'Faksimili', 'value' => '(0721) 787226', 'type' => 'text'],
            ['key' => 'office_whatsapp', 'group' => 'kontak', 'label' => 'WhatsApp Layanan Informasi', 'value' => '0851-2666-0188', 'type' => 'text'],
            ['key' => 'office_email', 'group' => 'kontak', 'label' => 'Email Resmi', 'value' => 'patanjungkarang@rocketmail.com', 'type' => 'text'],
            ['key' => 'doc_ppid_name', 'group' => 'dokumen_pdf', 'label' => 'Nama Unit PPID (Kop Surat)', 'value' => 'PEJABAT PENGELOLA INFORMASI DAN DOKUMENTASI (PPID)', 'type' => 'text'],
            ['key' => 'doc_website', 'group' => 'dokumen_pdf', 'label' => 'Website Resmi Instansi (Kop Surat)', 'value' => 'https://pa-tanjungkarang.go.id', 'type' => 'text'],
            ['key' => 'doc_letterhead_note', 'group' => 'dokumen_pdf', 'label' => 'Catatan Tambahan Kop Surat (Opsional)', 'value' => '', 'type' => 'text'],
            ['key' => 'doc_number_prefix', 'group' => 'dokumen_pdf', 'label' => 'Kode Awalan Nomor Surat Resmi', 'value' => 'W8-A1', 'type' => 'text'],
            ['key' => 'doc_registration_format', 'group' => 'dokumen_pdf', 'label' => 'Format Nomor Registrasi', 'value' => 'PPID-PATK-YYYYMMDD-NNNN', 'type' => 'text'],
            ['key' => 'doc_official_name', 'group' => 'dokumen_pdf', 'label' => 'Nama Pejabat Penandatangan Resmi', 'value' => 'Pejabat Pengelola Informasi dan Dokumentasi (PPID)', 'type' => 'text'],
            ['key' => 'doc_official_position', 'group' => 'dokumen_pdf', 'label' => 'Jabatan Pejabat Penandatangan', 'value' => 'PPID Pengadilan Agama Tanjung Karang Kelas IA', 'type' => 'text'],
            ['key' => 'doc_official_nip', 'group' => 'dokumen_pdf', 'label' => 'NIP Pejabat Penandatangan (Opsional)', 'value' => '', 'type' => 'text'],
            ['key' => 'doc_city_name', 'group' => 'dokumen_pdf', 'label' => 'Nama Kota Penerbitan Surat', 'value' => 'Bandar Lampung', 'type' => 'text'],
            ['key' => 'doc_date_format', 'group' => 'dokumen_pdf', 'label' => 'Format Tanggal Dokumen (PHP Date)', 'value' => 'd F Y', 'type' => 'text'],
            ['key' => 'doc_qr_enabled', 'group' => 'dokumen_pdf', 'label' => 'Aktifkan QR Code Verifikasi PDF (1 = Ya, 0 = Tidak)', 'value' => '1', 'type' => 'text'],
            ['key' => 'doc_footer_text', 'group' => 'dokumen_pdf', 'label' => 'Teks Footer Dokumen Resmi PDF', 'value' => 'Dokumen ini diterbitkan secara elektronik melalui Portal PPID Pengadilan Agama Tanjung Karang Kelas IA sesuai UU No. 14 Tahun 2008 dan SK KMA No. 2-144/KMA/SK/VIII/2022.', 'type' => 'textarea'],
            ['key' => 'office_website', 'group' => 'kontak', 'label' => 'Website Resmi Pengadilan', 'value' => 'https://www.pa-tanjungkarang.go.id', 'type' => 'text'],
            ['key' => 'service_hours', 'group' => 'layanan', 'label' => 'Jam Layanan PPID', 'value' => 'Senin – Kamis: 08.00 – 16.30 WIB | Jumat: 08.00 – 17.00 WIB (Istirahat 12.00 – 13.00 WIB)', 'type' => 'text'],
            ['key' => 'meta_description', 'group' => 'seo', 'label' => 'Meta Deskripsi Portal', 'value' => 'Portal resmi Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pengadilan Agama Tanjung Karang Kelas IA untuk layanan keterbukaan informasi publik.', 'type' => 'textarea'],
        ];

        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }

        // 5. Document Categories
        $categories = [
            ['name' => 'Informasi Berkala', 'slug' => 'informasi-berkala', 'section' => 'informasi_publik', 'type' => 'berkala', 'icon' => 'calendar-clock', 'sort_order' => 1, 'description' => 'Informasi publik yang wajib disediakan dan diumumkan secara rutin dan berkala sekurang-kurangnya setiap 6 (enam) bulan sekali sesuai SK KMA Nomor 2-144/KMA/SK/VIII/2022.'],
            ['name' => 'Informasi Serta Merta', 'slug' => 'informasi-serta-merta', 'section' => 'informasi_publik', 'type' => 'serta-merta', 'icon' => 'alert-triangle', 'sort_order' => 2, 'description' => 'Informasi publik yang wajib diumumkan secara serta-merta apabila dapat mengancam hajat hidup orang banyak, ketertiban umum, atau memengaruhi penyelenggaraan layanan peradilan.'],
            ['name' => 'Informasi Tersedia Setiap Saat', 'slug' => 'informasi-tersedia-setiap-saat', 'section' => 'informasi_publik', 'type' => 'setiap-saat', 'icon' => 'folder-check', 'sort_order' => 3, 'description' => 'Informasi publik yang wajib tersedia setiap saat dan dapat diakses oleh masyarakat sesuai ketentuan peraturan perundang-undangan.'],
            ['name' => 'Peraturan dan Pedoman', 'slug' => 'peraturan-dan-pedoman', 'section' => 'regulasi', 'type' => 'peraturan', 'icon' => 'scale', 'sort_order' => 1, 'description' => 'Undang-Undang, Peraturan Mahkamah Agung, dan pedoman pelaksanaan keterbukaan informasi publik di lingkungan peradilan.'],
            ['name' => 'SOP Layanan Informasi', 'slug' => 'sop-layanan-informasi', 'section' => 'regulasi', 'type' => 'sop', 'icon' => 'clipboard-list', 'sort_order' => 2, 'description' => 'Standar Operasional Prosedur (SOP) pelayanan permohonan informasi publik dan penanganan keberatan di Pengadilan Agama Tanjung Karang Kelas IA.'],
            ['name' => 'Surat Keputusan PPID', 'slug' => 'sk-ppid', 'section' => 'regulasi', 'type' => 'sk', 'icon' => 'file-badge', 'sort_order' => 3, 'description' => 'Surat Keputusan Ketua Pengadilan Agama Tanjung Karang Kelas IA tentang penunjukan dan struktur Pejabat Pengelola Informasi dan Dokumentasi (PPID).'],
            ['name' => 'Regulasi Keterbukaan Informasi Publik', 'slug' => 'regulasi-kip', 'section' => 'regulasi', 'type' => 'kip', 'icon' => 'book-open', 'sort_order' => 4, 'description' => 'Kumpulan regulasi nasional dan Peraturan Komisi Informasi (PERKI) terkait standar layanan informasi publik.'],
            ['name' => 'Formulir Non-Elektronik', 'slug' => 'formulir-non-elektronik', 'section' => 'formulir', 'type' => 'formulir', 'icon' => 'file-down', 'sort_order' => 1, 'description' => 'Formulir resmi yang dapat diunduh untuk pengajuan permohonan informasi dan keberatan secara langsung di meja layanan PPID.'],
        ];

        $catMap = [];
        foreach ($categories as $c) {
            $catMap[$c['slug']] = DocumentCategory::firstOrCreate(['slug' => $c['slug']], $c);
        }

        // 6. Objection Reasons (UU No. 14 Tahun 2008 Pasal 35 ayat (1))
        $reasons = [
            ['code' => 'KBR-01', 'sort_order' => 1, 'label' => 'Penolakan atas permohonan informasi berdasarkan alasan pengecualian sebagaimana dimaksud dalam Pasal 17 UU KIP'],
            ['code' => 'KBR-02', 'sort_order' => 2, 'label' => 'Tidak disediakannya informasi berkala sebagaimana dimaksud dalam Pasal 9 UU KIP'],
            ['code' => 'KBR-03', 'sort_order' => 3, 'label' => 'Tidak ditanggapinya permohonan informasi dalam jangka waktu yang ditentukan'],
            ['code' => 'KBR-04', 'sort_order' => 4, 'label' => 'Permohonan informasi ditanggapi tidak sebagaimana yang diminta oleh pemohon'],
            ['code' => 'KBR-05', 'sort_order' => 5, 'label' => 'Tidak dipenuhinya permohonan informasi publik'],
            ['code' => 'KBR-06', 'sort_order' => 6, 'label' => 'Pengenaan biaya yang tidak wajar dalam pelayanan informasi publik'],
            ['code' => 'KBR-07', 'sort_order' => 7, 'label' => 'Penyampaian informasi yang melebihi jangka waktu yang diatur dalam peraturan perundang-undangan'],
        ];

        foreach ($reasons as $r) {
            ObjectionReason::firstOrCreate(['code' => $r['code']], $r);
        }

        // 7. Organization Profiles (Normative + clearly editable via CMS)
        $profiles = [
            [
                'section_key' => 'profil-ppid',
                'title' => 'Profil PPID Pengadilan Agama Tanjung Karang Kelas IA',
                'subtitle' => 'Pejabat Pengelola Informasi dan Dokumentasi',
                'content' => "Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pengadilan Agama Tanjung Karang Kelas IA merupakan unit fungsional yang bertanggung jawab dalam penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi publik di lingkungan Pengadilan Agama Tanjung Karang Kelas IA.\n\nPenyelenggaraan layanan informasi publik berpedoman pada Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik serta Keputusan Ketua Mahkamah Agung Republik Indonesia Nomor 2-144/KMA/SK/VIII/2022 tentang Standar Pelayanan Informasi Publik di Pengadilan.\n\nPengadilan Agama Tanjung Karang Kelas IA berada di bawah wilayah hukum Pengadilan Tinggi Agama Bandar Lampung, Direktorat Jenderal Badan Peradilan Agama, Mahkamah Agung Republik Indonesia.",
            ],
            [
                'section_key' => 'tugas-dan-fungsi',
                'title' => 'Tugas dan Fungsi PPID',
                'subtitle' => 'Berdasarkan SK KMA Nomor 2-144/KMA/SK/VIII/2022',
                'content' => "Tugas Utama PPID:\n1. Mengoordinasikan penyimpanan dan pendokumentasian seluruh informasi publik yang berada di Pengadilan Agama Tanjung Karang Kelas IA.\n2. Menyusun dan memutakhirkan Daftar Informasi Publik (DIP) secara berkala.\n3. Mengoordinasikan pengumpulan bahan informasi dan dokumen dari unit kepaniteraan dan kesekretariatan.\n4. Melakukan verifikasi, pengujian konsekuensi atas informasi yang dikecualikan bersama Atasan PPID, serta memberikan pelayanan informasi kepada pemohon.\n5. Menyusun laporan tahunan pelaksanaan layanan informasi publik.\n\nFungsi PPID:\n- Pengelolaan dan pemeliharaan dokumentasi informasi publik.\n- Pelayanan permohonan informasi secara transparan, akuntabel, dan tepat waktu.\n- Koordinasi penanganan keberatan informasi dengan Atasan PPID.",
            ],
            [
                'section_key' => 'visi-dan-misi',
                'title' => 'Visi dan Misi',
                'subtitle' => 'Arah Pelayanan Keterbukaan Informasi Publik',
                'content' => "Visi Mahkamah Agung Republik Indonesia:\n\"Terwujudnya Badan Peradilan Indonesia yang Agung\"\n\nMisi Pelayanan Informasi Publik Pengadilan Agama Tanjung Karang Kelas IA:\n1. Meningkatkan transparansi dan akuntabilitas penyelenggaraan peradilan melalui keterbukaan informasi publik.\n2. Memberikan pelayanan informasi publik yang cepat, sederhana, tepat waktu, dan tanpa diskriminasi.\n3. Mengoptimalkan pemanfaatan teknologi informasi dalam pendokumentasian dan diseminasi informasi peradilan.\n4. Menjamin perlindungan terhadap informasi yang dikecualikan sesuai peraturan perundang-undangan.\n\n[Catatan Administrator: Silakan sesuaikan narasi visi-misi khusus satuan kerja apabila terdapat pembaruan resmi melalui Dashboard Admin > Konten Website.]",
            ],
            [
                'section_key' => 'maklumat-pelayanan',
                'title' => 'Maklumat Pelayanan Informasi Publik',
                'subtitle' => 'Komitmen Standar Pelayanan Pengadilan Agama Tanjung Karang Kelas IA',
                'content' => "Dengan ini, kami menyatakan sanggup menyelenggarakan pelayanan informasi publik sesuai standar pelayanan yang telah ditetapkan sesuai ketentuan peraturan perundang-undangan. Apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.",
            ],
            [
                'section_key' => 'prosedur-permohonan-informasi',
                'title' => 'Prosedur Permohonan Informasi Publik',
                'subtitle' => 'Tata Cara Pengajuan Secara Elektronik dan Langsung',
                'content' => "1. Pemohon mengajukan permohonan informasi secara elektronik melalui menu Layanan Informasi > Ajukan Permohonan, atau datang langsung ke Meja Layanan PPID (PTSP) Pengadilan Agama Tanjung Karang Kelas IA.\n2. Pemohon mengisi formulir permohonan dengan lengkap dan melampirkan fotokopi/pindaian identitas diri yang sah (KTP/SIM/Paspor atau akta pendirian bagi badan hukum).\n3. Petugas informasi mencatat permohonan pada register dan menerbitkan nomor registrasi beserta kode akses pelacakan.\n4. PPID memeriksa kelengkapan permohonan paling lambat 3 (tiga) hari kerja sejak permohonan diterima.\n5. PPID menyampaikan pemberitahuan tertulis paling lambat 10 (sepuluh) hari kerja sejak permohonan dinyatakan lengkap, dan dapat diperpanjang paling lama 7 (tujuh) hari kerja dengan pemberitahuan tertulis.\n6. Informasi diserahkan kepada pemohon sesuai format yang diminta (elektronik/tercetak).",
            ],
            [
                'section_key' => 'prosedur-pengajuan-keberatan',
                'title' => 'Prosedur Pengajuan Keberatan Informasi',
                'subtitle' => 'Mekanisme Penyelesaian Keberatan oleh Atasan PPID',
                'content' => "1. Pemohon berhak mengajukan keberatan secara tertulis kepada Atasan PPID paling lambat 30 (tiga puluh) hari kerja setelah ditemukannya alasan keberatan sesuai Pasal 35 UU Nomor 14 Tahun 2008.\n2. Pengajuan keberatan dapat dilakukan secara elektronik melalui menu Layanan Informasi > Pengajuan Keberatan atau langsung ke meja layanan PPID.\n3. Pemohon mencantumkan nomor registrasi permohonan sebelumnya, identitas pemohon/kuasa, alasan keberatan, serta posisi kasus.\n4. Atasan PPID wajib memberikan tanggapan tertulis atas keberatan paling lambat 30 (tiga puluh) hari kerja sejak diterimanya keberatan secara tertulis.\n5. Apabila pemohon tidak puas atas tanggapan Atasan PPID, pemohon berhak mengajukan permohonan penyelesaian sengketa informasi ke Komisi Informasi dalam waktu 14 (empat belas) hari kerja.",
            ],
            [
                'section_key' => 'jalur-dan-waktu-layanan',
                'title' => 'Jalur dan Waktu Layanan PPID',
                'subtitle' => 'Kanal Resmi dan Jadwal Operasional',
                'content' => "Jalur Layanan Informasi Publik:\n1. Layanan Elektronik (Online): Melalui Portal PPID Pengadilan Agama Tanjung Karang Kelas IA selama 24 jam (pemrosesan pada hari dan jam kerja).\n2. Layanan Langsung (Tatap Muka): Meja Informasi / PTSP Pengadilan Agama Tanjung Karang Kelas IA, Jl. Untung Suropati No. 2, Kampung Baru, Kec. Kedaton, Kota Bandar Lampung 35148.\n3. Layanan Komunikasi Resmi: Telepon (0721) 708629, WhatsApp Layanan 0851-2666-0188, dan Email patanjungkarang@rocketmail.com.\n\nJadwal Waktu Layanan:\n- Senin s.d. Kamis: 08.00 – 16.30 WIB (Istirahat 12.00 – 13.00 WIB)\n- Jumat: 08.00 – 17.00 WIB (Istirahat 11.30 – 13.00 WIB)\n- Sabtu, Minggu, dan Hari Libur Nasional: Tutup",
            ],
            [
                'section_key' => 'biaya-layanan',
                'title' => 'Biaya Layanan Informasi Publik',
                'subtitle' => 'Ketentuan Biaya Penggandaan dan Pengiriman',
                'content' => "1. Pelayanan dan akses informasi publik di Pengadilan Agama Tanjung Karang Kelas IA TIDAK DIPUNGUT BIAYA (GRATIS).\n2. Informasi publik dalam bentuk elektronik (softcopy) yang dikirim melalui email atau diunduh melalui portal tidak dikenakan biaya apa pun.\n3. Apabila pemohon memerlukan salinan tercetak (hardcopy), biaya penggandaan/fotokopi dan biaya pengiriman (jika dikirim via pos) ditanggung oleh pemohon sesuai biaya riil yang berlaku.\n4. Petugas layanan tidak diperkenankan memungut biaya di luar ketentuan resmi.",
            ],
            [
                'section_key' => 'hak-dan-kewajiban-pemohon',
                'title' => 'Hak dan Kewajiban Pemohon Informasi',
                'subtitle' => 'Sesuai Undang-Undang Nomor 14 Tahun 2008',
                'content' => "Hak Pemohon Informasi:\n1. Memperoleh informasi publik sesuai ketentuan peraturan perundang-undangan.\n2. Melihat, mengetahui, dan memperoleh salinan informasi publik yang bersifat terbuka.\n3. Mendapatkan bukti registrasi permohonan dan pemberitahuan tertulis atas status permohonan.\n4. Mengajukan keberatan kepada Atasan PPID apabila permohonan ditolak atau tidak ditanggapi sesuai ketentuan.\n\nKewajiban Pemohon Informasi:\n1. Mengisi formulir permohonan secara benar dan melampirkan identitas yang sah.\n2. Menggunakan informasi publik yang diperoleh secara bertanggung jawab sesuai ketentuan hukum.\n3. Mencantumkan sumber informasi apabila menggunakan atau memublikasikan informasi publik yang diperoleh.",
            ],
        ];

        foreach ($profiles as $p) {
            OrganizationProfile::firstOrCreate(['section_key' => $p['section_key']], $p + ['updated_by' => $adminUser->id]);
        }

        // 8. Official Verified Leadership & Structural Officials (sourced from pa-tanjungkarang.go.id)
        $structures = [
            ['position' => 'Ketua Pengadilan / Pembina PPID', 'division' => 'Pimpinan Pengadilan', 'name' => 'April Yadi, S.Ag., M.H.', 'photo_path' => 'officials/april-yadi.jpg', 'sort_order' => 1, 'is_placeholder' => false],
            ['position' => 'Wakil Ketua / Dewan Pertimbangan PPID', 'division' => 'Pimpinan Pengadilan', 'name' => 'Elmishbah Ase, S.H.I.', 'photo_path' => 'officials/elmishbah-ase.jpg', 'sort_order' => 2, 'is_placeholder' => false],
            ['position' => 'Panitera / Atasan PPID Bidang Kepaniteraan', 'division' => 'Kepaniteraan', 'name' => 'Sabrimen, S.Ag., M.H.', 'photo_path' => 'officials/sabrimen.jpg', 'sort_order' => 3, 'is_placeholder' => false],
            ['position' => 'Sekretaris / PPID Pengadilan Agama Tanjung Karang', 'division' => 'Kesekretariatan', 'name' => 'Medi Efendi, S.Pd., M.H.', 'photo_path' => 'officials/medi-efendi.jpg', 'sort_order' => 4, 'is_placeholder' => false],
            ['position' => 'Panitera Muda Hukum / PPID Pelaksana', 'division' => 'Kepaniteraan Hukum', 'name' => 'Syaiful Rohim, S.H.', 'photo_path' => 'officials/syaiful-rohim.jpg', 'sort_order' => 5, 'is_placeholder' => false],
            ['position' => 'Panitera Muda Gugatan / PPID Pelaksana', 'division' => 'Kepaniteraan Gugatan', 'name' => 'Erna Yuli Susanti, S.H.I.', 'photo_path' => 'officials/erna-yuli.jpg', 'sort_order' => 6, 'is_placeholder' => false],
            ['position' => 'Panitera Muda Permohonan / PPID Pelaksana', 'division' => 'Kepaniteraan Permohonan', 'name' => 'Ety Hasniyati, S.H.I.', 'photo_path' => 'officials/ety-hasniyati.jpg', 'sort_order' => 7, 'is_placeholder' => false],
            ['position' => 'Kasubag Umum dan Keuangan / PPID Pelaksana', 'division' => 'Sub Bagian Umum & Keuangan', 'name' => 'Erlin Faulina, S.T.', 'photo_path' => 'officials/erlin-faulina.jpg', 'sort_order' => 8, 'is_placeholder' => false],
            ['position' => 'Kasubag Kepegawaian dan Ortala / PPID Pelaksana', 'division' => 'Sub Bagian Kepegawaian & Ortala', 'name' => 'Osi Yunastari, Z., S.Kom., M.M.', 'photo_path' => 'officials/osi-yunastari.jpg', 'sort_order' => 9, 'is_placeholder' => false],
            ['position' => 'Kasubag Perencanaan, TI dan Pelaporan / PPID Pelaksana', 'division' => 'Sub Bagian PTIP', 'name' => 'Sri Agustiningsih, S.Si., M.M.', 'photo_path' => 'officials/sri-agustiningsih.jpg', 'sort_order' => 10, 'is_placeholder' => false],
        ];

        foreach ($structures as $s) {
            OrganizationStructure::updateOrCreate(['position' => $s['position']], $s + ['is_active' => true]);
        }

        // 9. Reference Legal Regulations & Standard Public Documents (verified real national regulations)
        $docs = [
            [
                'category_id' => $catMap['regulasi-kip']->id,
                'title' => 'Undang-Undang Republik Indonesia Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik',
                'slug' => 'uu-nomor-14-tahun-2008-keterbukaan-informasi-publik',
                'document_number' => 'UU No. 14 Tahun 2008',
                'summary' => 'Dasar hukum nasional mengenai hak setiap warga negara untuk memperoleh informasi publik serta kewajiban badan publik dalam menyediakan layanan informasi.',
                'year' => '2008',
                'published_date' => '2008-04-30',
                'responsible_unit' => 'PPID PA Tanjung Karang Kelas IA',
                'information_format' => 'Elektronik (PDF — unggah berkas resmi via Admin)',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['peraturan-dan-pedoman']->id,
                'title' => 'Keputusan Ketua Mahkamah Agung RI Nomor 2-144/KMA/SK/VIII/2022 tentang Standar Pelayanan Informasi Publik di Pengadilan',
                'slug' => 'sk-kma-2-144-kma-sk-viii-2022-standar-pelayanan-informasi-publik',
                'document_number' => 'SK KMA No. 2-144/KMA/SK/VIII/2022',
                'summary' => 'Pedoman teknis penyelenggaraan layanan informasi publik, klasifikasi informasi, daftar informasi publik, serta mekanisme keberatan di seluruh pengadilan di bawah Mahkamah Agung RI.',
                'year' => '2022',
                'published_date' => '2022-08-30',
                'responsible_unit' => 'Mahkamah Agung RI / PPID',
                'information_format' => 'Elektronik (PDF — unggah berkas resmi via Admin)',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['regulasi-kip']->id,
                'title' => 'Peraturan Komisi Informasi Nomor 1 Tahun 2021 tentang Standar Layanan Informasi Publik',
                'slug' => 'perki-nomor-1-tahun-2021-standar-layanan-informasi-publik',
                'document_number' => 'PERKI No. 1 Tahun 2021',
                'summary' => 'Standar teknis pengelolaan layanan informasi publik, uji konsekuensi informasi dikecualikan, dan penyusunan Daftar Informasi Publik (DIP).',
                'year' => '2021',
                'published_date' => '2021-06-30',
                'responsible_unit' => 'Komisi Informasi Pusat / PPID',
                'information_format' => 'Elektronik (PDF — unggah berkas resmi via Admin)',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['sop-layanan-informasi']->id,
                'title' => 'SOP Pelayanan Permohonan Informasi Publik dan Penanganan Keberatan',
                'slug' => 'sop-pelayanan-permohonan-informasi-publik',
                'document_number' => '[Lengkapi Nomor SOP Resmi via Admin]',
                'summary' => 'Standar Operasional Prosedur penerimaan, verifikasi, pemrosesan, penyampaian jawaban, dan penanganan keberatan layanan informasi publik.',
                'year' => '2026',
                'published_date' => '2026-01-02',
                'responsible_unit' => 'PPID PA Tanjung Karang Kelas IA',
                'information_format' => 'Elektronik (PDF — unggah berkas resmi via Admin)',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['sk-ppid']->id,
                'title' => 'Surat Keputusan Ketua PA Tanjung Karang Kelas IA tentang Penunjukan Tim PPID',
                'slug' => 'sk-ketua-pa-tanjung-karang-tim-ppid',
                'document_number' => '[Lengkapi Nomor SK Resmi via Admin]',
                'summary' => 'Dokumen penetapan struktur organisasi, Atasan PPID, PPID Pelaksana, dan Petugas Meja Informasi Pengadilan Agama Tanjung Karang Kelas IA.',
                'year' => '2026',
                'published_date' => '2026-01-02',
                'responsible_unit' => 'Kesekretariatan PA Tanjung Karang',
                'information_format' => 'Elektronik (PDF — unggah berkas resmi via Admin)',
                'retention_period' => '1 Tahun / Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['informasi-berkala']->id,
                'title' => 'Profil Singkat, Tugas, Fungsi, dan Struktur Organisasi Pengadilan Agama Tanjung Karang Kelas IA',
                'slug' => 'profil-tugas-fungsi-struktur-pa-tanjung-karang',
                'document_number' => 'INF-BKL-01',
                'summary' => 'Informasi berkala mengenai profil kelembagaan, wilayah yurisdiksi, tugas pokok dan fungsi, serta struktur organisasi satuan kerja.',
                'year' => '2026',
                'published_date' => '2026-01-15',
                'responsible_unit' => 'Kesekretariatan',
                'information_format' => 'Elektronik (PDF)',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['informasi-berkala']->id,
                'title' => 'Ringkasan Program Kerja, Rencana Strategis, dan Realisasi Anggaran (DIPA)',
                'slug' => 'ringkasan-program-kerja-dan-realisasi-anggaran',
                'document_number' => 'INF-BKL-02',
                'summary' => 'Informasi berkala terkait rencana strategis, rencana kerja tahunan, serta ringkasan realisasi anggaran sesuai ketentuan transparansi peradilan.',
                'year' => '2026',
                'published_date' => '2026-01-15',
                'responsible_unit' => 'Sub Bagian Perencanaan, TI, dan Pelaporan',
                'information_format' => 'Elektronik (PDF)',
                'retention_period' => '5 Tahun',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['informasi-tersedia-setiap-saat']->id,
                'title' => 'Daftar Informasi Publik (DIP) Pengadilan Agama Tanjung Karang Kelas IA',
                'slug' => 'daftar-informasi-publik-pa-tanjung-karang',
                'document_number' => 'INF-SS-01',
                'summary' => 'Daftar klasifikasi informasi publik yang berada di bawah penguasaan Pengadilan Agama Tanjung Karang Kelas IA.',
                'year' => '2026',
                'published_date' => '2026-01-15',
                'responsible_unit' => 'PPID PA Tanjung Karang Kelas IA',
                'information_format' => 'Tercetak dan Elektronik',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['informasi-serta-merta']->id,
                'title' => 'Pemberitahuan Perubahan Jadwal Layanan Persidangan / Keadaan Kahar (Force Majeure)',
                'slug' => 'pemberitahuan-layanan-informasi-serta-merta',
                'document_number' => 'INF-SM-01',
                'summary' => 'Kanal publikasi informasi serta-merta apabila terjadi kondisi darurat, gangguan sistem layanan, atau perubahan mendadak jadwal pelayanan pengadilan.',
                'year' => '2026',
                'published_date' => '2026-01-15',
                'responsible_unit' => 'PPID & PTSP PA Tanjung Karang',
                'information_format' => 'Elektronik (Pengumuman Resmi)',
                'retention_period' => 'Selama kondisi berlangsung',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['formulir-non-elektronik']->id,
                'title' => 'Formulir Permohonan Informasi Publik (Non-Elektronik)',
                'slug' => 'formulir-permohonan-informasi-non-elektronik',
                'document_number' => 'FORM-PPID-01',
                'summary' => 'Formulir permohonan informasi publik bagi masyarakat yang mengajukan secara langsung di meja layanan PPID (unggah berkas PDF resmi yang disahkan melalui Dashboard Admin).',
                'year' => '2026',
                'published_date' => '2026-01-02',
                'responsible_unit' => 'Meja Layanan PPID',
                'information_format' => 'Tercetak / PDF',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
            [
                'category_id' => $catMap['formulir-non-elektronik']->id,
                'title' => 'Formulir Pengajuan Keberatan Informasi Publik (Non-Elektronik)',
                'slug' => 'formulir-pengajuan-keberatan-non-elektronik',
                'document_number' => 'FORM-PPID-02',
                'summary' => 'Formulir pengajuan keberatan kepada Atasan PPID secara non-elektronik (unggah berkas PDF resmi yang disahkan melalui Dashboard Admin).',
                'year' => '2026',
                'published_date' => '2026-01-02',
                'responsible_unit' => 'Meja Layanan PPID',
                'information_format' => 'Tercetak / PDF',
                'retention_period' => 'Selama berlaku',
                'status' => 'published',
            ],
        ];

        foreach ($docs as $d) {
            Document::firstOrCreate(['slug' => $d['slug']], $d + ['created_by' => $adminUser->id]);
        }

        // 10. Structured Daftar Informasi Publik (DIP) based on SK KMA 2-144/2022
        $dipRows = [
            ['dip_number' => 'DIP-001', 'category_id' => $catMap['informasi-berkala']->id, 'information_type' => 'Profil dan Struktur Organisasi Satuan Kerja', 'summary' => 'Informasi kedudukan, alamat kantor, visi misi, tugas fungsi, dan struktur organisasi Pengadilan Agama Tanjung Karang Kelas IA.', 'responsible_unit' => 'Kesekretariatan', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Tercetak & Elektronik', 'retention_period' => 'Selama berlaku', 'year' => '2026'],
            ['dip_number' => 'DIP-002', 'category_id' => $catMap['informasi-berkala']->id, 'information_type' => 'Ringkasan Rencana Kerja dan Anggaran (DIPA)', 'summary' => 'Dokumen ringkasan daftar isian pelaksanaan anggaran, rencana kerja tahunan, dan laporan realisasi anggaran.', 'responsible_unit' => 'Sub Bagian PTIP & Umum Keuangan', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Elektronik (PDF)', 'retention_period' => '5 Tahun', 'year' => '2026'],
            ['dip_number' => 'DIP-003', 'category_id' => $catMap['informasi-berkala']->id, 'information_type' => 'Laporan Kinerja Instansi Pemerintah (LKjIP) & Laporan Tahunan', 'summary' => 'Ringkasan capaian kinerja pengadilan, penyelesaian perkara, dan akuntabilitas kinerja tahunan.', 'responsible_unit' => 'Sub Bagian PTIP', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Elektronik (PDF)', 'retention_period' => '5 Tahun', 'year' => '2026'],
            ['dip_number' => 'DIP-004', 'category_id' => $catMap['informasi-tersedia-setiap-saat']->id, 'information_type' => 'Standar Pelayanan dan Maklumat Pelayanan', 'summary' => 'Standar pelayanan perkara, standar pelayanan PTSP, alur layanan informasi, dan biaya panjar perkara.', 'responsible_unit' => 'Kepaniteraan & PTSP', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Tercetak & Elektronik', 'retention_period' => 'Selama berlaku', 'year' => '2026'],
            ['dip_number' => 'DIP-005', 'category_id' => $catMap['informasi-tersedia-setiap-saat']->id, 'information_type' => 'Daftar Putusan dan Jadwal Sidang', 'summary' => 'Akses informasi jadwal persidangan dan direktori putusan pengadilan yang telah dianonimisasi sesuai ketentuan.', 'responsible_unit' => 'Kepaniteraan Hukum', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Elektronik (SIPP / Direktori Putusan)', 'retention_period' => 'Permanen', 'year' => '2026'],
            ['dip_number' => 'DIP-006', 'category_id' => $catMap['informasi-serta-merta']->id, 'information_type' => 'Pengumuman Gangguan Layanan / Keadaan Darurat', 'summary' => 'Informasi resmi mengenai penghentian sementara layanan persidangan atau sistem elektronik akibat keadaan darurat.', 'responsible_unit' => 'PPID & Pimpinan Pengadilan', 'creation_time_place' => 'Bandar Lampung, 2026', 'format' => 'Elektronik', 'retention_period' => 'Selama kondisi berlangsung', 'year' => '2026'],
        ];

        foreach ($dipRows as $row) {
            PublicInformationList::firstOrCreate(['dip_number' => $row['dip_number']], $row + ['is_active' => true]);
        }

        // 11. Excluded Information (publicly announceable classification per Pasal 17 UU KIP & SK KMA 2-144/2022)
        $excludedRows = [
            [
                'code' => 'DIK-001',
                'title' => 'Catatan dan Risalah Musyawarah Majelis Hakim',
                'legal_basis' => 'Pasal 17 huruf a dan j UU No. 14 Tahun 2008; SK KMA No. 2-144/KMA/SK/VIII/2022',
                'consequence_if_opened' => 'Dapat mengganggu independensi hakim dan kerahasiaan proses pengambilan putusan pengadilan.',
                'public_interest_consideration' => 'Putusan akhir yang telah dibacakan terbuka untuk umum tetap dipublikasikan sesuai ketentuan anonimisasi.',
                'exclusion_period' => 'Permanen sesuai ketentuan peraturan perundang-undangan',
                'decision_number' => '[Lengkapi Nomor Penetapan Uji Konsekuensi via Admin]',
                'year' => '2026',
            ],
            [
                'code' => 'DIK-002',
                'title' => 'Identitas dan Data Pribadi Pihak Berperkara pada Perkara Tertentu (Perceraian, Anak, KDRT)',
                'legal_basis' => 'Pasal 17 huruf h UU No. 14 Tahun 2008; UU Perlindungan Data Pribadi; SK KMA No. 2-144/KMA/SK/VIII/2022',
                'consequence_if_opened' => 'Dapat mengungkap rahasia pribadi, kondisi keluarga, atau merugikan kepentingan terbaik bagi anak.',
                'public_interest_consideration' => 'Substansi pertimbangan hukum tetap dapat diakses melalui salinan putusan yang telah dikaburkan identitasnya (anonimisasi).',
                'exclusion_period' => 'Selama dilindungi ketentuan kerahasiaan data pribadi',
                'decision_number' => '[Lengkapi Nomor Penetapan Uji Konsekuensi via Admin]',
                'year' => '2026',
            ],
            [
                'code' => 'DIK-003',
                'title' => 'Dokumen dan Berkas Pemeriksaan Pengawasan Internal yang Belum Final',
                'legal_basis' => 'Pasal 17 huruf a dan i UU No. 14 Tahun 2008',
                'consequence_if_opened' => 'Dapat menghambat proses penegakan disiplin dan pemeriksaan internal aparatur.',
                'public_interest_consideration' => 'Hasil akhir penegakan disiplin yang bersifat publik diumumkan sesuai ketentuan Badan Pengawasan MA RI.',
                'exclusion_period' => 'Sampai proses pemeriksaan dinyatakan selesai dan berkekuatan tetap',
                'decision_number' => '[Lengkapi Nomor Penetapan Uji Konsekuensi via Admin]',
                'year' => '2026',
            ],
        ];

        foreach ($excludedRows as $ex) {
            ExcludedInformation::firstOrCreate(['code' => $ex['code']], $ex + ['is_active' => true]);
        }

        // 12. Initial Official Announcement
        Announcement::firstOrCreate(
            ['slug' => 'layanan-elektronik-ppid-pa-tanjung-karang'],
            [
                'title' => 'Pemanfaatan Portal Elektronik PPID Pengadilan Agama Tanjung Karang Kelas IA',
                'summary' => 'Masyarakat dapat mengakses daftar informasi publik, mengajukan permohonan informasi, melacak status layanan, serta mengajukan keberatan secara elektronik.',
                'content' => "Pengadilan Agama Tanjung Karang Kelas IA menyediakan Portal Pejabat Pengelola Informasi dan Dokumentasi (PPID) secara elektronik untuk mempermudah akses masyarakat terhadap informasi publik.\n\nMelalui portal ini, pemohon informasi dapat:\n1. Menelusuri katalog informasi berkala, informasi serta-merta, informasi tersedia setiap saat, dan Daftar Informasi Publik (DIP).\n2. Mengajukan permohonan informasi publik secara daring dan memperoleh bukti registrasi elektronik.\n3. Memantau perkembangan status permohonan secara aman menggunakan nomor registrasi dan kode akses.\n4. Mengajukan keberatan informasi apabila diperlukan sesuai prosedur UU Keterbukaan Informasi Publik.\n\nUntuk bantuan langsung, masyarakat tetap dapat mengunjungi Meja Layanan PPID (PTSP) di Jl. Untung Suropati No. 2, Kampung Baru, Kec. Kedaton, Kota Bandar Lampung pada hari dan jam kerja.",
                'published_at' => now()->toDateString(),
                'is_pinned' => true,
                'status' => 'published',
                'created_by' => $adminUser->id,
            ]
        );

        // 13. Initial Service Report placeholder entry (clearly marked for admin upload)
        ServiceReport::firstOrCreate(
            ['title' => 'Laporan Layanan Informasi Publik Tahun 2025 (Menunggu Unggahan Berkas Resmi)'],
            [
                'period_type' => 'tahunan',
                'year' => '2025',
                'summary' => 'Ringkasan pelaksanaan layanan informasi publik tahunan Pengadilan Agama Tanjung Karang Kelas IA. Administrator dapat mengunggah berkas PDF resmi melalui Dashboard Admin > Laporan.',
                'file_path' => null,
                'published_date' => '2026-01-15',
                'is_published' => true,
                'created_by' => $adminUser->id,
            ]
        );
    }
}
