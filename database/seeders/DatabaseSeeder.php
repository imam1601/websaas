<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\Post;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User Superadmin
        User::factory()->create([
            'name' => 'Superadmin Majalengka',
            'email' => 'admin@majalengkakab.go.id',
            'password' => bcrypt('password'),
        ]);

        // Buat OPD Contoh
        $dkis = Opd::create([
            'nama_opd' => 'Dinas Komunikasi dan Informatika',
            'subdomain' => 'dkis',
            'warna_tema' => '#005aab',
            'alamat' => 'Jl. KH Abdul Halim No. 450, Majalengka.',
            'kontak' => '0233-281123',
        ]);

        $disdik = Opd::create([
            'nama_opd' => 'Dinas Pendidikan',
            'subdomain' => 'disdik',
            'warna_tema' => '#e62129',
            'alamat' => 'Jl.KH Abdul Halim No. 245, Majalengka.',
            'kontak' => '0233-281045',
        ]);

        // Seed Menus untuk DKIS
        Menu::create(['opd_id' => $dkis->id, 'label' => 'Beranda', 'url' => '/', 'urutan' => 1]);
        Menu::create(['opd_id' => $dkis->id, 'label' => 'Profil', 'url' => '/halaman/profil', 'urutan' => 2]);
        Menu::create(['opd_id' => $dkis->id, 'label' => 'Layanan', 'url' => '/#layanan', 'urutan' => 3]);

        // Seed Posts untuk DKIS
        Post::create([
            'opd_id' => $dkis->id,
            'judul' => 'Launching Portal Majalengka Terintegrasi',
            'slug' => 'launching-portal-majalengka-terintegrasi',
            'konten' => '<p>Hari ini Pemerintah Kabupaten Majalengka resmi meluncurkan portal berita terintegrasi yang memudahkan masyarakat mengakses informasi dari seluruh dinas secara satu pintu.</p>',
            'kategori' => 'Pengumuman',
            'is_global' => true,
            'is_headline' => true,
        ]);

        Post::create([
            'opd_id' => $dkis->id,
            'judul' => 'Pelatihan Literasi Digital di Desa',
            'slug' => 'pelatihan-literasi-digital-di-desa',
            'konten' => '<p>Dinas Kominfo melaksanakan kegiatan pelatihan literasi digital untuk meningkatkan kapasitas perangkat desa dalam mengelola informasi publik.</p>',
            'kategori' => 'Kegiatan',
            'is_global' => false,
        ]);

        // Seed Posts untuk Disdik
        Post::create([
            'opd_id' => $disdik->id,
            'judul' => 'Penerimaan Peserta Didik Baru (PPDB) 2026',
            'slug' => 'ppdb-2026-dimulai',
            'konten' => '<p>Persiapkan diri Anda, PPDB tahun ajaran 2026 akan segera dibuka. Pastikan persyaratan administrasi sudah lengkap.</p>',
            'kategori' => 'Layanan',
            'is_global' => true,
        ]);
    }
}
