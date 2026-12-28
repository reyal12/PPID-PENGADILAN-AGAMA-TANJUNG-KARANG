<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    protected $table = 'halaman';

    use SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'category',
        'content',
        'meta_description',
        'is_published',
        'sort_order',
        'updated_by',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
