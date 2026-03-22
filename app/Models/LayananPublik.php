<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([TenantScope::class])]
class LayananPublik extends Model
{
    protected $fillable = [
        'opd_id',
        'nama_layanan',
        'link_eksternal',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}
