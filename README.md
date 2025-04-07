# Sistem Pendataan Akreditasi Program Studi

<p align="center">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

## Tentang Proyek

Sistem Pendataan Akreditasi Program Studi adalah aplikasi web yang dibangun menggunakan Laravel Framework untuk membantu dalam proses pengumpulan dan pengelolaan data akreditasi program studi. Aplikasi ini menyediakan fitur-fitur untuk:

- Pengelolaan data program studi
- Pengumpulan dokumen akreditasi
- Pembuatan laporan dalam format PDF dan Excel
- Manajemen pengguna dan hak akses

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (MySQL/PostgreSQL/SQLite)

## Instalasi

1. Clone repositori
```bash
git clone https://github.com/Burzess/akreditasi_pendataan_prodi.git
```

2. Install dependensi PHP
```bash
composer install
```

3. Install dependensi Node.js
```bash
npm install
```

4. Salin file .env
```bash
cp .env.example .env
```

5. Generate key aplikasi
```bash
php artisan key:generate
```

6. Konfigurasi database di file .env

7. Jalankan migrasi database
```bash
php artisan migrate
```

8. Jalankan seeder (opsional)
```bash
php artisan db:seed
```

9. Compile assets
```bash
npm run dev
```

10. Jalankan server development
```bash
php artisan serve
```

## Fitur Utama

- Manajemen data program studi
- Pengelolaan dokumen akreditasi
- Ekspor data ke format Excel (menggunakan PhpSpreadsheet)
- Sistem autentikasi dan otorisasi
- Antarmuka responsif

## Teknologi yang Digunakan

- Laravel Framework
- PHP 8.2+
- MySQL/PostgreSQL/SQLite
- PhpSpreadsheet untuk manipulasi Excel
- [Tailwind](https://tailwindcss.com/) CSS untuk frontend
- [Flowbite](https://flowbite.com/docs/getting-started/quickstart/) untuk komponen UI

## Kontribusi

Terima kasih kepada semua yang telah berkontribusi dalam proyek ini:

### Tim Pengembang

<div style="display: flex; flex-direction: row; gap: 20px;">
  <div style="text-align: center;">
    <a href="https://github.com/Burzess">
      <img src="https://avatars.githubusercontent.com/u/103539851?v=4" width="100px;" alt="Halim" style="border-radius: 50%;"/>
      <br />
      <sub><b>Halim</b></sub>
    </a>
    <br />
    <a href="https://github.com/Burzess" title="GitHub">@Burzess</a>
  </div>
  <div style="text-align: center;">
    <a href="https://github.com/Shiro03kuuhaku">
      <img src="https://avatars.githubusercontent.com/u/122724528?s=64&v=4" width="100px;" alt="Putri" style="border-radius: 50%;"/>
      <br />
      <sub><b>Putri</b></sub>
    </a>
    <br />
    <a href="https://github.com/Shiro03kuuhaku" title="GitHub">@Shiro03kuuhaku</a>
  </div>
  <div style="text-align: center;">
    <a href="https://github.com/Aissy17">
      <img src="https://avatars.githubusercontent.com/u/191825850?s=64&v=4" width="100px;" alt="Aissy" style="border-radius: 50%;"/>
      <br />
      <sub><b>Aissy</b></sub>
    </a>
    <br />
    <a href="https://github.com/Aissy17" title="GitHub">@Aissy17</a>
  </div>
</div>

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
