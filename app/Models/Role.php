<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'peran';

    protected $fillable = ['name', 'slug', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'peran_hak_akses', 'role_id', 'permission_id');
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->slug === 'super-admin') {
            return true;
        }

        return $this->permissions->contains('slug', $slug);
    }
}
