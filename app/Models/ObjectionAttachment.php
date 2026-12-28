<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectionAttachment extends Model
{
    protected $table = 'lampiran_keberatan';

    protected $fillable = [
        'objection_id',
        'label',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    public function objection(): BelongsTo
    {
        return $this->belongsTo(Objection::class);
    }
}
