<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObjectionStatusHistory extends Model
{
    protected $table = 'riwayat_status_keberatan';

    protected $fillable = [
        'objection_id',
        'from_status',
        'to_status',
        'note',
        'changed_by',
    ];

    public function objection(): BelongsTo
    {
        return $this->belongsTo(Objection::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
