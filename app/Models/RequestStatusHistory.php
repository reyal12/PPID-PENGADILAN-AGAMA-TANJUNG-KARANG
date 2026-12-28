<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestStatusHistory extends Model
{
    protected $table = 'riwayat_status_permohonan';

    protected $fillable = [
        'information_request_id',
        'from_status',
        'to_status',
        'note',
        'changed_by',
    ];

    public function informationRequest(): BelongsTo
    {
        return $this->belongsTo(InformationRequest::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
