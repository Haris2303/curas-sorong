# WebGIS Kerawanan Begal (CURAS) Kota Sorong

Pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong dengan algoritma K-Means Clustering. Dibuat dengan PHP tanpa framework, MySQL/MariaDB, dan Leaflet.

> Status: tahap fondasi (Fase 0). Struktur folder sudah ada, halaman aplikasi dan database belum. Progres ada di `TODO.md`.

## Kebutuhan

- PHP 8.1 atau lebih baru, dengan ekstensi `pdo_mysql` dan `mbstring`
- MySQL atau MariaDB
- XAMPP sudah mencakup keduanya

## Persiapan

1. Salin file konfigurasi, lalu sesuaikan akses database di `.env`.

   ```
   copy .env.example .env
   ```

   Nilai bawaan cocok untuk XAMPP (user `root`, kata sandi kosong).

2. Jalankan MySQL (lewat XAMPP Control Panel atau layanan MySQL sendiri).

Skrip pembuatan database (`database/reset.php`) dan akun admin ditambahkan pada task 0.2.

## Cara menjalankan

Document root adalah folder `public/`. Pilih salah satu cara.

### Opsi 1: server bawaan PHP

Dari folder proyek:

```
php -S localhost:8000 -t public
```

Buka <http://localhost:8000>. Halaman baru tampil setelah `public/index.php` dibuat (task 0.3).

Jika perintah `php` tidak dikenal, pakai `C:\xampp\php\php.exe` atau tambahkan `C:\xampp\php` ke PATH.

### Opsi 2: Apache XAMPP

1. Letakkan proyek di `C:\xampp\htdocs\curas-sorong`.
2. Tambahkan blok berikut di akhir `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

   ```apache
   Listen 8080
   <VirtualHost *:8080>
       DocumentRoot "C:/xampp/htdocs/curas-sorong/public"
       <Directory "C:/xampp/htdocs/curas-sorong/public">
           Require all granted
           FallbackResource /index.php
       </Directory>
   </VirtualHost>
   ```

3. Jalankan (atau restart) Apache dan MySQL dari XAMPP Control Panel.
4. Buka <http://localhost:8080>.

Jika proyek disimpan di folder lain, ganti kedua path di atas. `FallbackResource` meneruskan semua alamat seperti `/admin/login` ke `index.php`.

## Struktur folder

| Folder | Isi |
|---|---|
| `public/` | Document root: `index.php`, aset (CSS, JS, font, Leaflet), GeoJSON |
| `app/` | Controller, model, service (K-Means), dan view |
| `database/` | Skema dan data awal |
| `tests/` | Pengujian PHPUnit |
| `docs/` | Spesifikasi, catatan task, keputusan |
| `design/` | Artboard acuan tampilan (hanya dibaca) |
