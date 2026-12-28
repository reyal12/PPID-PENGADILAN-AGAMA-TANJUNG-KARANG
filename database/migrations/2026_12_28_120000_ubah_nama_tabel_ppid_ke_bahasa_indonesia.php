<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename domain tables without changing their data or columns.
     */
    public function up(): void
    {
        $renames = [
            'pengguna' => 'pengguna',
            'peran' => 'peran',
            'hak_akses' => 'hak_akses',
            'peran_hak_akses' => 'peran_hak_akses',
            'profil_organisasi' => 'profil_organisasi',
            'struktur_organisasi' => 'struktur_organisasi',
            'halaman' => 'halaman',
            'announcements' => 'pengumuman',
            'galleries' => 'galeri',
            'document_categories' => 'kategori_dokumen',
            'documents' => 'dokumen',
            'public_information_lists' => 'daftar_informasi_publik',
            'excluded_information' => 'informasi_dikecualikan',
            'applicants' => 'pemohon',
            'information_requests' => 'permohonan_informasi',
            'request_attachments' => 'lampiran_permohonan',
            'request_status_histories' => 'riwayat_status_permohonan',
            'objection_reasons' => 'alasan_keberatan',
            'objections' => 'keberatan',
            'objection_attachments' => 'lampiran_keberatan',
            'objection_status_histories' => 'riwayat_status_keberatan',
            'service_reports' => 'laporan_layanan',
            'settings' => 'pengaturan',
            'audit_logs' => 'log_audit',
            'announcement_photos' => 'foto_pengumuman',
            'generated_documents' => 'dokumen_terbit',
            'setting_histories' => 'riwayat_pengaturan',
            'holidays' => 'hari_libur',
        ];

        foreach ($renames as $from => $to) {
            if (Schema::hasTable($from) && ! Schema::hasTable($to)) {
                Schema::rename($from, $to);
            }
        }
    }

    public function down(): void
    {
        $renames = [
            'pengguna' => 'pengguna',
            'peran' => 'peran',
            'hak_akses' => 'hak_akses',
            'peran_hak_akses' => 'peran_hak_akses',
            'profil_organisasi' => 'profil_organisasi',
            'struktur_organisasi' => 'struktur_organisasi',
            'halaman' => 'halaman',
            'pengumuman' => 'announcements',
            'galeri' => 'galleries',
            'kategori_dokumen' => 'document_categories',
            'dokumen' => 'documents',
            'daftar_informasi_publik' => 'public_information_lists',
            'informasi_dikecualikan' => 'excluded_information',
            'pemohon' => 'applicants',
            'permohonan_informasi' => 'information_requests',
            'lampiran_permohonan' => 'request_attachments',
            'riwayat_status_permohonan' => 'request_status_histories',
            'alasan_keberatan' => 'objection_reasons',
            'keberatan' => 'objections',
            'lampiran_keberatan' => 'objection_attachments',
            'riwayat_status_keberatan' => 'objection_status_histories',
            'laporan_layanan' => 'service_reports',
            'pengaturan' => 'settings',
            'log_audit' => 'audit_logs',
            'foto_pengumuman' => 'announcement_photos',
            'dokumen_terbit' => 'generated_documents',
            'riwayat_pengaturan' => 'setting_histories',
            'hari_libur' => 'holidays',
        ];

        foreach ($renames as $from => $to) {
            if (Schema::hasTable($from) && ! Schema::hasTable($to)) {
                Schema::rename($from, $to);
            }
        }
    }
};
