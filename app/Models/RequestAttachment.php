<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestAttachment extends Model
{
    protected $table = 'lampiran_permohonan';

    protected $fillable = [
        'information_request_id',
        'label',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    public function informationRequest(): BelongsTo
    {
        return $this->belongsTo(InformationRequest::class);
    }
}
