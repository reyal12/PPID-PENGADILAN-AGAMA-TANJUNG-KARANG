<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentCategory extends Model
{
    protected $table = 'kategori_dokumen';

    protected $fillable = ['name', 'slug', 'section', 'type', 'description', 'icon', 'sort_order'];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'category_id');
    }

    public function publicInformationLists(): HasMany
    {
        return $this->hasMany(PublicInformationList::class, 'category_id');
    }
}
