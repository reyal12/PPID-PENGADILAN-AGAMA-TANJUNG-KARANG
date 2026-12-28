<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentManagementController;
use App\Http\Controllers\Admin\GeneratedDocumentController;
use App\Http\Controllers\Admin\ObjectionManagementController;
use App\Http\Controllers\Admin\ReportManagementController;
use App\Http\Controllers\Admin\RequestManagementController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DocumentVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformationRequestController;
use App\Http\Controllers\ObjectionController;
use App\Http\Controllers\ProfilePageController;
use App\Http\Controllers\PublicInformationController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari', [PublicInformationController::class, 'search'])->name('search');
Route::get('/sitemap.xml', [ProfilePageController::class, 'sitemap'])->name('sitemap');
Route::get('/verifikasi-dokumen/{verification_code}', [DocumentVerificationController::class, 'verify'])->name('documents.verify');
Route::get('/bukti-dokumen/{verification_code}/unduh', [DocumentVerificationController::class, 'downloadPublicReceipt'])->name('documents.public.download');
Route::get('/bukti-dokumen/{verification_code}/pratinjau', [DocumentVerificationController::class, 'previewPublicReceipt'])->name('documents.public.preview');

// Profil PPID & Standar Layanan
Route::prefix('profil')->group(function () {
    Route::get('/struktur-organisasi', [ProfilePageController::class, 'structure'])->name('profile.structure');
    Route::get('/{section}', [ProfilePageController::class, 'profileSection'])->name('profile.section');
});

Route::prefix('standar-layanan')->group(function () {
    Route::get('/{section}', [ProfilePageController::class, 'profileSection'])->name('standards.section');
});

// Informasi Publik
Route::prefix('informasi-publik')->group(function () {
    Route::get('/daftar-informasi-publik', [PublicInformationController::class, 'dip'])->name('information.dip');
    Route::get('/informasi-dikecualikan', [PublicInformationController::class, 'excluded'])->name('information.excluded');
    Route::get('/{slug}', [PublicInformationController::class, 'category'])->name('information.category');
});

// Regulasi
Route::get('/regulasi', [PublicInformationController::class, 'regulations'])->name('regulations.index');
Route::get('/regulasi/{slug}', [PublicInformationController::class, 'regulations'])->name('regulations.category');

// Dokumen Detail & Unduh
Route::get('/dokumen/{slug}', [PublicInformationController::class, 'showDocument'])->name('documents.show');
Route::get('/dokumen/{slug}/unduh', [PublicInformationController::class, 'downloadDocument'])->name('documents.download');

// Laporan & Pengumuman & Kontak
Route::get('/laporan', [ProfilePageController::class, 'reports'])->name('reports.index');
Route::get('/laporan/{report}/unduh', [ProfilePageController::class, 'downloadReport'])->name('reports.download');
Route::get('/pengumuman', [ProfilePageController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [ProfilePageController::class, 'showAnnouncement'])->name('announcements.show');
Route::get('/kontak', [ProfilePageController::class, 'contact'])->name('contact');

// Layanan Informasi (Permohonan, Pelacakan, Keberatan, Formulir Non-Elektronik)
Route::prefix('layanan')->group(function () {
    Route::get('/ajukan-permohonan', [InformationRequestController::class, 'create'])->name('services.request.create');
    Route::post('/ajukan-permohonan', [InformationRequestController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('services.request.store');
    Route::get('/bukti-permohonan', [InformationRequestController::class, 'receipt'])->name('services.request.receipt');

    Route::get('/lacak-permohonan', [InformationRequestController::class, 'trackForm'])->name('services.track');
    Route::post('/lacak-permohonan', [InformationRequestController::class, 'trackSubmit'])
        ->middleware('throttle:15,1')
        ->name('services.track.submit');

    Route::get('/pengajuan-keberatan', [ObjectionController::class, 'create'])->name('services.objection.create');
    Route::post('/pengajuan-keberatan', [ObjectionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('services.objection.store');
    Route::get('/bukti-keberatan', [ObjectionController::class, 'receipt'])->name('services.objection.receipt');

    Route::get('/formulir-non-elektronik', [InformationRequestController::class, 'nonElectronic'])->name('services.forms');
});

// Backward-compatible GET-only redirects from legacy /page/* URLs
Route::prefix('page')->name('legacy.')->group(function () {
    Route::get('/ajukan-permohonan', fn () => redirect()->route('services.request.create', [], 301))->name('request');
    Route::get('/pengajuan-keberatan', fn () => redirect()->route('services.objection.create', [], 301))->name('objection');
    Route::get('/formulir-nonelektronik', fn () => redirect()->route('services.forms', [], 301))->name('forms');
    Route::get('/profile-ppid', fn () => redirect()->route('profile.section', 'profil-ppid', 301))->name('profile');
    Route::get('/struktur-organisasi', fn () => redirect()->route('profile.structure', [], 301))->name('structure');
    Route::get('/informasi-berkala', fn () => redirect()->route('information.category', 'informasi-berkala', 301))->name('berkala');
    Route::get('/informasi-serta-merta', fn () => redirect()->route('information.category', 'informasi-serta-merta', 301))->name('serta-merta');
    Route::get('/informasi-tersedia-setiap-saat', fn () => redirect()->route('information.category', 'informasi-tersedia-setiap-saat', 301))->name('setiap-saat');
    Route::get('/daftar-informasi-publik', fn () => redirect()->route('information.dip', [], 301))->name('dip');
    Route::get('/informasi-yang-dikecualikan', fn () => redirect()->route('information.excluded', [], 301))->name('excluded');
    Route::get('/laporan-pelayanan-informasi', fn () => redirect()->route('reports.index', [], 301))->name('reports');
});

// Admin Authentication & Dashboard
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

    Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Permohonan Informasi
        Route::middleware('permission:manage_requests')->prefix('permohonan')->name('requests.')->group(function () {
            Route::get('/', [RequestManagementController::class, 'index'])->name('index');
            Route::get('/{informationRequest}', [RequestManagementController::class, 'show'])->name('show');
            Route::patch('/{informationRequest}/status', [RequestManagementController::class, 'updateStatus'])->name('status');
            Route::get('/{informationRequest}/identitas', [RequestManagementController::class, 'downloadIdentity'])->name('identity');
            Route::get('/{informationRequest}/surat-kuasa', [RequestManagementController::class, 'downloadPowerOfAttorney'])->name('power-of-attorney');
            Route::get('/{informationRequest}/lampiran/{attachment}', [RequestManagementController::class, 'downloadAttachment'])->name('attachment');
            Route::get('/{informationRequest}/jawaban', [RequestManagementController::class, 'downloadResponse'])->name('response');
        });

        // Keberatan Informasi
        Route::middleware('permission:manage_objections')->prefix('keberatan')->name('objections.')->group(function () {
            Route::get('/', [ObjectionManagementController::class, 'index'])->name('index');
            Route::get('/{objection}', [ObjectionManagementController::class, 'show'])->name('show');
            Route::patch('/{objection}/status', [ObjectionManagementController::class, 'updateStatus'])->name('status');
            Route::get('/{objection}/lampiran/{attachment}', [ObjectionManagementController::class, 'downloadAttachment'])->name('attachment');
            Route::get('/{objection}/jawaban', [ObjectionManagementController::class, 'downloadResponse'])->name('response');
        });

        // Dokumen, DIP, Informasi Dikecualikan
        Route::middleware('permission:manage_documents')->prefix('dokumen')->name('documents.')->group(function () {
            Route::get('/', [DocumentManagementController::class, 'index'])->name('index');
            Route::get('/tambah', [DocumentManagementController::class, 'create'])->name('create');
            Route::post('/', [DocumentManagementController::class, 'store'])->name('store');
            Route::get('/{document}/edit', [DocumentManagementController::class, 'edit'])->name('edit');
            Route::put('/{document}', [DocumentManagementController::class, 'update'])->name('update');
            Route::delete('/{document}', [DocumentManagementController::class, 'destroy'])->name('destroy');
        });

        Route::middleware('permission:manage_documents')->group(function () {
            Route::get('/dip', [DocumentManagementController::class, 'dipIndex'])->name('dip.index');
            Route::post('/dip', [DocumentManagementController::class, 'dipStore'])->name('dip.store');
            Route::delete('/dip/{dip}', [DocumentManagementController::class, 'dipDestroy'])->name('dip.destroy');

            Route::get('/dikecualikan', [DocumentManagementController::class, 'excludedIndex'])->name('excluded.index');
            Route::post('/dikecualikan', [DocumentManagementController::class, 'excludedStore'])->name('excluded.store');
            Route::put('/dikecualikan/{excluded}', [DocumentManagementController::class, 'excludedUpdate'])->name('excluded.update');
            Route::delete('/dikecualikan/{excluded}', [DocumentManagementController::class, 'excludedDestroy'])->name('excluded.destroy');
        });

        // Generator PDF & Arsip Dokumen Resmi
        Route::prefix('arsip-pdf')->name('generated-documents.')->group(function () {
            Route::get('/', [GeneratedDocumentController::class, 'index'])->name('index');
            Route::post('/permohonan/{informationRequest}/{type}', [GeneratedDocumentController::class, 'generateForRequest'])->name('request.generate');
            Route::post('/keberatan/{objection}/{type}', [GeneratedDocumentController::class, 'generateForObjection'])->name('objection.generate');
            Route::post('/dikecualikan/{excluded}/{type}', [GeneratedDocumentController::class, 'generateForExcluded'])->name('excluded.generate');
            Route::post('/laporan/{type}', [GeneratedDocumentController::class, 'generateReport'])->name('report.generate');
            Route::get('/{generatedDocument}/preview', [GeneratedDocumentController::class, 'preview'])->name('preview');
            Route::get('/{generatedDocument}/download', [GeneratedDocumentController::class, 'download'])->name('download');
            Route::get('/{generatedDocument}/print', [GeneratedDocumentController::class, 'printView'])->name('print');
            Route::post('/{generatedDocument}/cancel', [GeneratedDocumentController::class, 'cancel'])->name('cancel');
        });

        // Konten Website
        Route::middleware('permission:manage_content')->prefix('konten')->name('content.')->group(function () {
            Route::get('/profil', [ContentManagementController::class, 'profiles'])->name('profiles');
            Route::put('/profil/{profile}', [ContentManagementController::class, 'updateProfile'])->name('profiles.update');

            Route::get('/struktur', [ContentManagementController::class, 'structures'])->name('structures');
            Route::post('/struktur', [ContentManagementController::class, 'storeStructure'])->name('structures.store');
            Route::put('/struktur/{structure}', [ContentManagementController::class, 'updateStructure'])->name('structures.update');
            Route::delete('/struktur/{structure}', [ContentManagementController::class, 'destroyStructure'])->name('structures.destroy');

            Route::get('/pengumuman', [ContentManagementController::class, 'announcements'])->name('announcements');
            Route::post('/pengumuman', [ContentManagementController::class, 'storeAnnouncement'])->name('announcements.store');
            Route::put('/pengumuman/{announcement}', [ContentManagementController::class, 'updateAnnouncement'])->name('announcements.update');
            Route::delete('/pengumuman/{announcement}/foto/{photo}', [ContentManagementController::class, 'destroyAnnouncementPhoto'])->name('announcements.photos.destroy');
            Route::delete('/pengumuman/{announcement}', [ContentManagementController::class, 'destroyAnnouncement'])->name('announcements.destroy');

            Route::get('/dokumentasi', [ContentManagementController::class, 'galleries'])->name('galleries');
            Route::post('/dokumentasi', [ContentManagementController::class, 'storeGallery'])->name('galleries.store');
            Route::delete('/dokumentasi/{gallery}', [ContentManagementController::class, 'destroyGallery'])->name('galleries.destroy');
        });

        // Laporan
        Route::middleware('permission:manage_reports')->prefix('laporan')->name('reports.')->group(function () {
            Route::get('/', [ReportManagementController::class, 'index'])->name('index');
            Route::post('/', [ReportManagementController::class, 'store'])->name('store');
            Route::delete('/{report}', [ReportManagementController::class, 'destroy'])->name('destroy');
            Route::get('/export-csv', [ReportManagementController::class, 'exportCsv'])->name('export-csv');
        });

        // Pengguna & RBAC
        Route::middleware('permission:manage_users')->prefix('pengguna')->name('users.')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::post('/', [UserManagementController::class, 'store'])->name('store');
            Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
            Route::patch('/{user}/toggle', [UserManagementController::class, 'toggleActive'])->name('toggle');
            Route::put('/roles/{role}/permissions', [UserManagementController::class, 'updateRolePermissions'])->name('roles.permissions');
        });

        // Pengaturan
        Route::middleware('permission:manage_settings')->prefix('pengaturan')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::post('/', [SettingController::class, 'update'])->name('update');
            Route::delete('/gambar/{key}', [SettingController::class, 'resetImage'])->name('reset-image');
            Route::post('/hari-libur', [SettingController::class, 'storeHoliday'])->name('holidays.store');
            Route::delete('/hari-libur/{holiday}', [SettingController::class, 'destroyHoliday'])->name('holidays.destroy');
        });
    });
});
