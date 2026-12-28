<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. RBAC: Roles & Permissions
        Schema::create('peran', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('hak_akses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('peran_hak_akses', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained('hak_akses')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('peran')->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained('peran')->nullOnDelete();
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('position')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('position');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        // 2. Organization & Content Management
        Schema::create('profil_organisasi', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->longText('content');
            $table->json('meta')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('struktur_organisasi', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('division')->nullable();
            $table->string('nip', 30)->nullable();
            $table->string('photo_path')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('struktur_organisasi')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_placeholder')->default(false);
            $table->timestamps();
        });

        Schema::create('halaman', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('category')->default('umum');
            $table->longText('content');
            $table->string('meta_description', 320)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('attachment_path')->nullable();
            $table->date('published_at')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'published_at']);
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['photo', 'video', 'award'])->default('photo');
            $table->text('description')->nullable();
            $table->string('media_path')->nullable();
            $table->string('external_url')->nullable();
            $table->date('event_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Public Information & Regulations
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('section', ['informasi_publik', 'regulasi', 'formulir', 'laporan'])->default('informasi_publik');
            $table->string('type')->index();
            $table->text('description')->nullable();
            $table->string('icon', 50)->default('file-text');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('document_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('document_number', 100)->nullable();
            $table->text('summary')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('year', 4)->index();
            $table->date('published_date')->nullable()->index();
            $table->string('responsible_unit')->nullable();
            $table->string('information_format', 100)->default('Elektronik (PDF)');
            $table->string('retention_period', 100)->nullable();
            $table->boolean('is_excluded')->default(false);
            $table->text('exclusion_legal_basis')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['category_id', 'status', 'year']);
        });

        Schema::create('public_information_lists', function (Blueprint $table) {
            $table->id();
            $table->string('dip_number', 50);
            $table->foreignId('category_id')->nullable()->constrained('document_categories')->nullOnDelete();
            $table->string('information_type');
            $table->text('summary');
            $table->string('responsible_unit');
            $table->string('creation_time_place');
            $table->string('format', 120)->default('Tercetak dan Elektronik');
            $table->string('retention_period', 120)->default('Selama berlaku');
            $table->foreignId('document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->string('year', 4)->index();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('excluded_information', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('title');
            $table->text('legal_basis');
            $table->text('consequence_if_opened');
            $table->text('public_interest_consideration')->nullable();
            $table->string('exclusion_period', 150);
            $table->string('decision_number', 150)->nullable();
            $table->string('year', 4)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Information Requests (Permohonan)
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('identity_type', 40)->default('KTP');
            $table->string('identity_number_hash', 64)->nullable()->index();
            $table->string('identity_number_masked', 40)->nullable();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 30);
            $table->text('address');
            $table->string('occupation', 120)->nullable();
            $table->enum('type', ['perorangan', 'lembaga', 'kelompok'])->default('perorangan');
            $table->string('organization_name')->nullable();
            $table->string('identity_card_path')->nullable();
            $table->timestamps();
        });

        Schema::create('information_requests', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 50)->unique();
            $table->string('access_token_hash', 64);
            $table->foreignId('applicant_id')->constrained('applicants')->cascadeOnDelete();
            $table->string('request_subject');
            $table->text('details');
            $table->text('purpose');
            $table->enum('delivery_method', ['online', 'email', 'ambil_langsung', 'pos'])->default('email');
            $table->enum('copy_format', ['softcopy', 'hardcopy'])->default('softcopy');
            $table->boolean('has_proxy')->default(false);
            $table->string('proxy_name')->nullable();
            $table->string('proxy_phone', 30)->nullable();
            $table->text('proxy_address')->nullable();
            $table->boolean('statement_agreed')->default(true);
            $table->enum('status', [
                'diterima',
                'verifikasi',
                'diproses',
                'menunggu_kelengkapan',
                'selesai',
                'ditolak',
            ])->default('diterima')->index();
            $table->text('rejection_reason')->nullable();
            $table->text('response_summary')->nullable();
            $table->string('response_file_path')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('request_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('information_request_id')->constrained('information_requests')->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });

        Schema::create('request_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('information_request_id')->constrained('information_requests')->cascadeOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        // 5. Objections (Keberatan)
        Schema::create('objection_reasons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('label');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('objections', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 50)->unique();
            $table->string('access_token_hash', 64);
            $table->foreignId('information_request_id')->nullable()->constrained('information_requests')->nullOnDelete();
            $table->string('related_registration_number', 50);
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('applicant_phone', 30);
            $table->text('applicant_address');
            $table->boolean('has_proxy')->default(false);
            $table->string('proxy_name')->nullable();
            $table->string('proxy_phone', 30)->nullable();
            $table->foreignId('objection_reason_id')->constrained('objection_reasons');
            $table->text('case_position');
            $table->text('chronology');
            $table->enum('status', [
                'diterima',
                'verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('diterima')->index();
            $table->text('response_summary')->nullable();
            $table->string('response_file_path')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('objection_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objection_id')->constrained('objections')->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });

        Schema::create('objection_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objection_id')->constrained('objections')->cascadeOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        // 6. Reports, Settings & Audit Logs
        Schema::create('service_reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('period_type', ['tahunan', 'semester', 'triwulan', 'bulanan'])->default('tahunan');
            $table->string('year', 4)->index();
            $table->text('summary')->nullable();
            $table->string('file_path')->nullable();
            $table->date('published_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group')->default('general');
            $table->string('label')->nullable();
            $table->text('value')->nullable();
            $table->string('type', 30)->default('text');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('action', 80)->index();
            $table->string('model', 120)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index(['model', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('service_reports');
        Schema::dropIfExists('objection_status_histories');
        Schema::dropIfExists('objection_attachments');
        Schema::dropIfExists('objections');
        Schema::dropIfExists('objection_reasons');
        Schema::dropIfExists('request_status_histories');
        Schema::dropIfExists('request_attachments');
        Schema::dropIfExists('information_requests');
        Schema::dropIfExists('applicants');
        Schema::dropIfExists('excluded_information');
        Schema::dropIfExists('public_information_lists');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_categories');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('halaman');
        Schema::dropIfExists('struktur_organisasi');
        Schema::dropIfExists('profil_organisasi');

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['phone', 'position', 'is_active', 'last_login_at']);
        });

        Schema::dropIfExists('peran_hak_akses');
        Schema::dropIfExists('hak_akses');
        Schema::dropIfExists('peran');
    }
};
