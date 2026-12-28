<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class GeneratedDocument extends Model
{
    protected $table = 'dokumen_terbit';

    protected $fillable = [
        'document_type',
        'document_number',
        'registration_number',
        'documentable_type',
        'documentable_id',
        'version',
        'template_version',
        'file_path',
        'file_name',
        'file_hash',
        'file_size',
        'verification_code',
        'status',
        'snapshot_data',
        'issued_by',
        'issuer_name',
        'issuer_role',
        'issued_at',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
        'superseded_by_id',
    ];

    protected function casts(): array
    {
        return [
            'document_type' => DocumentType::class,
            'snapshot_data' => 'array',
            'issued_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function supersededBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'superseded_by_id');
    }

    public function isValid(): bool
    {
        return $this->status === 'issued';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isFinal(): bool
    {
        return in_array($this->status, ['issued', 'superseded', 'cancelled'], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'issued' => 'Sah / Final',
            'cancelled' => 'Dibatalkan',
            'superseded' => 'Digantikan Versi Baru',
            default => ucfirst((string) $this->status),
        };
    }

    public function maskedRegistrationNumber(): ?string
    {
        $reg = $this->registration_number;
        if (! $reg) {
            return null;
        }
        $len = strlen($reg);
        if ($len <= 8) {
            return substr($reg, 0, 2) . str_repeat('*', max(0, $len - 4)) . substr($reg, -2);
        }

        return substr($reg, 0, 5) . str_repeat('*', max(0, $len - 9)) . substr($reg, -4);
    }
}
