<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationStructure extends Model
{
    protected $table = 'struktur_organisasi';

    protected $fillable = [
        'name',
        'position',
        'division',
        'nip',
        'photo_path',
        'parent_id',
        'sort_order',
        'is_active',
        'is_placeholder',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_placeholder' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }
}
