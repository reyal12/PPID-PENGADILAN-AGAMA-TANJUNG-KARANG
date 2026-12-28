<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Holidays table for Indonesian working-day calculations
        if (! Schema::hasTable('holidays')) {
            Schema::create('holidays', function (Blueprint $table) {
                $table->id();
                $table->date('holiday_date')->unique();
                $table->string('name', 160);
                $table->enum('type', ['nasional', 'cuti_bersama', 'khusus'])->default('nasional');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Add missing fields on information_requests for power of attorney & extension reason
        Schema::table('information_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('information_requests', 'power_of_attorney_path')) {
                $table->string('power_of_attorney_path')->nullable()->after('proxy_letter_number');
            }
            if (! Schema::hasColumn('information_requests', 'extension_reason')) {
                $table->text('extension_reason')->nullable()->after('extension_deadline');
            }
            if (! Schema::hasColumn('information_requests', 'information_granted')) {
                $table->text('information_granted')->nullable()->after('response_summary');
            }
            if (! Schema::hasColumn('information_requests', 'information_denied')) {
                $table->text('information_denied')->nullable()->after('information_granted');
            }
        });

        // 3. Rebuild generated_documents.status check constraint on SQLite so 'draft' is allowed
        if (Schema::hasTable('generated_documents')) {
            $driver = DB::getDriverName();
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF;');
                Schema::create('generated_documents_new', function (Blueprint $table) {
                    $table->id();
                    $table->string('document_type', 80)->index();
                    $table->string('document_number', 120)->unique();
                    $table->string('registration_number', 60)->nullable()->index();
                    $table->nullableMorphs('documentable');
                    $table->unsignedInteger('version')->default(1);
                    $table->string('template_version', 20)->default('1.0');
                    $table->string('file_path')->nullable();
                    $table->string('file_name');
                    $table->string('file_hash', 64)->nullable()->index();
                    $table->unsignedBigInteger('file_size')->nullable();
                    $table->string('verification_code', 64)->unique();
                    $table->string('status', 20)->default('issued')->index();
                    $table->json('snapshot_data');
                    $table->foreignId('issued_by')->nullable()->constrained('pengguna')->nullOnDelete();
                    $table->string('issuer_name', 160);
                    $table->string('issuer_role', 100)->nullable();
                    $table->timestamp('issued_at')->nullable();
                    $table->foreignId('cancelled_by')->nullable()->constrained('pengguna')->nullOnDelete();
                    $table->timestamp('cancelled_at')->nullable();
                    $table->text('cancellation_reason')->nullable();
                    $table->foreignId('superseded_by_id')->nullable()->constrained('generated_documents_new')->nullOnDelete();
                    $table->timestamps();
                    $table->index(['document_type', 'status']);
                });

                DB::statement('
                    INSERT INTO generated_documents_new (
                        id, document_type, document_number, registration_number,
                        documentable_type, documentable_id, version, template_version,
                        file_path, file_name, file_hash, file_size, verification_code,
                        status, snapshot_data, issued_by, issuer_name, issuer_role,
                        issued_at, cancelled_by, cancelled_at, cancellation_reason,
                        superseded_by_id, created_at, updated_at
                    )
                    SELECT
                        id, document_type, document_number, registration_number,
                        documentable_type, documentable_id, version, template_version,
                        file_path, file_name, file_hash, file_size, verification_code,
                        status, snapshot_data, issued_by, issuer_name, issuer_role,
                        issued_at, cancelled_by, cancelled_at, cancellation_reason,
                        superseded_by_id, created_at, updated_at
                    FROM generated_documents
                ');

                Schema::drop('generated_documents');
                Schema::rename('generated_documents_new', 'generated_documents');
                DB::statement('PRAGMA foreign_keys = ON;');
            } else {
                DB::statement("ALTER TABLE generated_documents MODIFY status ENUM('draft','issued','cancelled','superseded') NOT NULL DEFAULT 'issued'");
                Schema::table('generated_documents', function (Blueprint $table) {
                    $table->string('file_path')->nullable()->change();
                    $table->string('file_hash', 64)->nullable()->change();
                    $table->timestamp('issued_at')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('information_requests', function (Blueprint $table) {
            foreach (['power_of_attorney_path', 'extension_reason', 'information_granted', 'information_denied'] as $col) {
                if (Schema::hasColumn('information_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('holidays');
    }
};
