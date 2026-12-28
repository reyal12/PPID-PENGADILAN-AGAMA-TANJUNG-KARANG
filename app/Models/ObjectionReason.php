<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObjectionReason extends Model
{
    protected $table = 'alasan_keberatan';

    protected $fillable = ['code', 'label', 'description', 'sort_order'];

    public function objections(): HasMany
    {
        return $this->hasMany(Objection::class);
    }
}
