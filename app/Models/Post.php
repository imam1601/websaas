<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([TenantScope::class])]
class Post extends Model
{
    protected $fillable = [
        'opd_id',
        'judul',
        'slug',
        'konten',
        'kategori',
        'thumbnail',
        'is_global',
        'is_headline',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}
