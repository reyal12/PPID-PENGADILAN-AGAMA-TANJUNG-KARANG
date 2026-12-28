<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    protected $table = 'dokumen';

    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'document_number',
        'summary',
        'file_path',
        'file_size',
        'mime_type',
        'year',
        'published_date',
        'responsible_unit',
        'information_format',
        'retention_period',
        'is_excluded',
        'exclusion_legal_basis',
        'download_count',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_excluded' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function formattedSize(): string
    {
        if (! $this->file_size) {
            return '-';
        }

        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2) . ' MB';
        }

        return number_format($this->file_size / 1024, 1) . ' KB';
    }
}
