<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([TenantScope::class])]
class Page extends Model
{
    protected $fillable = [
        'opd_id',
        'judul',
        'slug',
        'konten',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}
