<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicInformationList extends Model
{
    protected $table = 'daftar_informasi_publik';

    protected $fillable = [
        'dip_number',
        'category_id',
        'information_type',
        'summary',
        'responsible_unit',
        'creation_time_place',
        'format',
        'retention_period',
        'document_id',
        'year',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
