<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([TenantScope::class])]
class Menu extends Model
{
    protected $fillable = [
        'opd_id',
        'parent_id',
        'label',
        'url',
        'urutan',
    ];

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }
}
