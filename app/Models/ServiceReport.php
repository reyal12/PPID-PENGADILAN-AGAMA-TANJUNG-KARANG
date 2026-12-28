<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceReport extends Model
{
    protected $table = 'laporan_layanan';

    protected $fillable = [
        'title',
        'period_type',
        'year',
        'summary',
        'file_path',
        'published_date',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
