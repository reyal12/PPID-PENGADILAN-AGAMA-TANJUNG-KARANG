<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    protected $table = 'pengumuman';

    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'attachment_path',
        'published_at',
        'is_pinned',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_pinned' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(AnnouncementPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverUrl(): ?string
    {
        $first = $this->photos->first();

        return $first ? asset('storage/' . $first->file_path) : null;
    }
}
