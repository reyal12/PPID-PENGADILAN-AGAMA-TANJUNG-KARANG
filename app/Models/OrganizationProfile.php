<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationProfile extends Model
{
    protected $table = 'profil_organisasi';

    protected $fillable = ['section_key', 'title', 'subtitle', 'content', 'meta', 'updated_by'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
