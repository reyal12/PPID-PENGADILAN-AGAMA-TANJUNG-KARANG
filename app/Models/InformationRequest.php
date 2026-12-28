<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InformationRequest extends Model
{
    protected $table = 'permohonan_informasi';

    use SoftDeletes;

    protected $fillable = [
        'registration_number',
        'access_token_hash',
        'applicant_id',
        'request_subject',
        'details',
        'purpose',
        'obtain_method',
        'delivery_method',
        'copy_format',
        'has_proxy',
        'proxy_name',
        'proxy_phone',
        'proxy_address',
        'proxy_letter_number',
        'power_of_attorney_path',
        'statement_agreed',
        'status',
        'decision_type',
        'copying_cost',
        'delivery_cost',
        'missing_requirements',
        'completeness_deadline',
        'response_deadline',
        'extension_deadline',
        'extension_reason',
        'pickup_deadline',
        'rejection_reason',
        'rejection_legal_basis',
        'consequence_test_number',
        'exclusion_period',
        'response_summary',
        'information_granted',
        'information_denied',
        'response_file_path',
        'handled_by',
        'completed_at',
        'delivered_at',
        'delivered_to',
        'delivery_notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
            'has_proxy' => 'boolean',
            'statement_agreed' => 'boolean',
            'copying_cost' => 'integer',
            'delivery_cost' => 'integer',
            'completeness_deadline' => 'date',
            'response_deadline' => 'date',
            'extension_deadline' => 'date',
            'pickup_deadline' => 'date',
            'completed_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function generatedDocuments(): MorphMany
    {
        return $this->morphMany(GeneratedDocument::class, 'documentable')->latest('issued_at');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(RequestAttachment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class)->latest();
    }

    public function objections(): HasMany
    {
        return $this->hasMany(Objection::class);
    }
}
