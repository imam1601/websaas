# WebSAAS - Platform CMS Multi-Tenant

WebSAAS adalah platform CMS berbasis Laravel yang mendukung arsitektur multi-tenant untuk pengelolaan konten Satuan Kerja Perangkat Daerah (SKPD) dan pelayanan publik.

## Fitur Utama

- **Multi-Tenancy**: Dukungan untuk banyak instansi (OPD) dalam satu instalasi.
- **Manajemen Konten**: Pengelolaan berita, halaman statis, dan menu navigasi.
- **Layanan Publik**: Portal terintegrasi untuk akses layanan di tingkat daerah.
- **Admin Panel**: Dashboard administratif untuk pengelolaan data global dan spesifik OPD.

## Teknologi

- **Framework**: Laravel 11.x
- **Styling**: Tailwind CSS
- **Database**: MySQL / PostgreSQL
- **Asset Bundling**: Vite

## Instalasi

1. Clone repositori ini.
2. Jalankan `composer install` dan `npm install`.
3. Salin `.env.example` ke `.env` dan sesuaikan konvigurasi database.
4. Jalankan `php artisan migrate --seed`.
5. Jalankan `npm run dev` untuk development.

## Lisensi

[MIT license](https://opensource.org/licenses/MIT).
