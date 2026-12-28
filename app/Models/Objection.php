<?php

namespace App\Models;

use App\Enums\ObjectionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Objection extends Model
{
    protected $table = 'keberatan';

    use SoftDeletes;

    protected $fillable = [
        'registration_number',
        'access_token_hash',
        'information_request_id',
        'related_registration_number',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'applicant_address',
        'has_proxy',
        'proxy_name',
        'proxy_phone',
        'objection_reason_id',
        'case_position',
        'chronology',
        'applicant_demand',
        'status',
        'response_summary',
        'examination_result',
        'decision_type',
        'legal_basis',
        'follow_up_action',
        'response_deadline',
        'response_file_path',
        'handled_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ObjectionStatus::class,
            'has_proxy' => 'boolean',
            'response_deadline' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function generatedDocuments(): MorphMany
    {
        return $this->morphMany(GeneratedDocument::class, 'documentable')->latest('issued_at');
    }

    public function informationRequest(): BelongsTo
    {
        return $this->belongsTo(InformationRequest::class);
    }

    public function reason(): BelongsTo
    {
        return $this->belongsTo(ObjectionReason::class, 'objection_reason_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ObjectionAttachment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ObjectionStatusHistory::class)->latest();
    }
}
