<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementPhoto extends Model
{
    protected $table = 'foto_pengumuman';

    protected $fillable = ['announcement_id', 'file_path', 'caption', 'sort_order'];

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}
