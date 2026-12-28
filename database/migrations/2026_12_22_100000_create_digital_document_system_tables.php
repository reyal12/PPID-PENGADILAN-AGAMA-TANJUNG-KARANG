<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generated_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_type', 80)->index();
            $table->string('document_number', 120)->unique();
            $table->string('registration_number', 60)->nullable()->index();
            $table->nullableMorphs('documentable');
            $table->unsignedInteger('version')->default(1);
            $table->string('template_version', 20)->default('1.0');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_hash', 64)->index();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('verification_code', 64)->unique();
            $table->enum('status', ['issued', 'cancelled', 'superseded'])->default('issued')->index();
            $table->json('snapshot_data');
            $table->foreignId('issued_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('issuer_name', 160);
            $table->string('issuer_role', 100)->nullable();
            $table->timestamp('issued_at');
            $table->foreignId('cancelled_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('superseded_by_id')->nullable()->constrained('generated_documents')->nullOnDelete();
            $table->timestamps();
            $table->index(['document_type', 'status']);
        });

        Schema::create('setting_histories', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 120)->index();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::table('information_requests', function (Blueprint $table) {
            $table->string('obtain_method', 50)->default('mendapat_salinan')->after('purpose');
            $table->string('proxy_letter_number', 120)->nullable()->after('proxy_address');
            $table->string('decision_type', 50)->nullable()->after('status');
            $table->unsignedInteger('copying_cost')->default(0)->after('decision_type');
            $table->unsignedInteger('delivery_cost')->default(0)->after('copying_cost');
            $table->text('missing_requirements')->nullable()->after('delivery_cost');
            $table->date('completeness_deadline')->nullable()->after('missing_requirements');
            $table->date('response_deadline')->nullable()->after('completeness_deadline');
            $table->date('extension_deadline')->nullable()->after('response_deadline');
            $table->date('pickup_deadline')->nullable()->after('extension_deadline');
            $table->text('rejection_legal_basis')->nullable()->after('rejection_reason');
            $table->string('consequence_test_number', 150)->nullable()->after('rejection_legal_basis');
            $table->string('exclusion_period', 150)->nullable()->after('consequence_test_number');
            $table->timestamp('delivered_at')->nullable()->after('completed_at');
            $table->string('delivered_to', 160)->nullable()->after('delivered_at');
            $table->text('delivery_notes')->nullable()->after('delivered_to');
        });

        Schema::table('objections', function (Blueprint $table) {
            $table->text('applicant_demand')->nullable()->after('chronology');
            $table->text('examination_result')->nullable()->after('response_summary');
            $table->string('decision_type', 50)->nullable()->after('examination_result');
            $table->text('legal_basis')->nullable()->after('decision_type');
            $table->text('follow_up_action')->nullable()->after('legal_basis');
            $table->date('response_deadline')->nullable()->after('follow_up_action');
        });

        Schema::table('excluded_information', function (Blueprint $table) {
            $table->string('responsible_unit', 160)->nullable()->after('title');
            $table->text('benefit_if_closed')->nullable()->after('consequence_if_opened');
            $table->string('test_result', 80)->nullable()->after('public_interest_consideration');
            $table->string('exclusion_status', 40)->default('penuh')->after('test_result');
            $table->string('examiner_name', 160)->nullable()->after('exclusion_status');
            $table->string('examiner_position', 160)->nullable()->after('examiner_name');
            $table->date('tested_at')->nullable()->after('examiner_position');
            $table->string('approved_by_name', 160)->nullable()->after('tested_at');
            $table->string('approved_by_position', 160)->nullable()->after('approved_by_name');
            $table->string('previous_classification', 160)->nullable()->after('decision_number');
            $table->string('new_classification', 160)->nullable()->after('previous_classification');
            $table->text('classification_change_reason')->nullable()->after('new_classification');
            $table->string('previous_decision_number', 150)->nullable()->after('classification_change_reason');
            $table->date('classification_changed_at')->nullable()->after('previous_decision_number');
            $table->unsignedInteger('version')->default(1)->after('classification_changed_at');
        });
    }

    public function down(): void
    {
        Schema::table('excluded_information', function (Blueprint $table) {
            $table->dropColumn([
                'responsible_unit',
                'benefit_if_closed',
                'test_result',
                'exclusion_status',
                'examiner_name',
                'examiner_position',
                'tested_at',
                'approved_by_name',
                'approved_by_position',
                'previous_classification',
                'new_classification',
                'classification_change_reason',
                'previous_decision_number',
                'classification_changed_at',
                'version',
            ]);
        });

        Schema::table('objections', function (Blueprint $table) {
            $table->dropColumn([
                'applicant_demand',
                'examination_result',
                'decision_type',
                'legal_basis',
                'follow_up_action',
                'response_deadline',
            ]);
        });

        Schema::table('information_requests', function (Blueprint $table) {
            $table->dropColumn([
                'obtain_method',
                'proxy_letter_number',
                'decision_type',
                'copying_cost',
                'delivery_cost',
                'missing_requirements',
                'completeness_deadline',
                'response_deadline',
                'extension_deadline',
                'pickup_deadline',
                'rejection_legal_basis',
                'consequence_test_number',
                'exclusion_period',
                'delivered_at',
                'delivered_to',
                'delivery_notes',
            ]);
        });

        Schema::dropIfExists('setting_histories');
        Schema::dropIfExists('generated_documents');
    }
};
