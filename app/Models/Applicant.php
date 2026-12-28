<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Applicant extends Model
{
    protected $table = 'pemohon';

    protected $fillable = [
        'identity_type',
        'identity_number_hash',
        'identity_number_masked',
        'name',
        'email',
        'phone',
        'address',
        'occupation',
        'type',
        'organization_name',
        'identity_card_path',
    ];

    public function requests(): HasMany
    {
        return $this->hasMany(InformationRequest::class);
    }
}
