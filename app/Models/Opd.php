<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    protected $fillable = [
        'nama_opd',
        'subdomain',
        'logo',
        'warna_tema',
        'alamat',
        'kontak',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }

    public function layananPubliks()
    {
        return $this->hasMany(LayananPublik::class);
    }
}
