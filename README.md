# WebGIS Kerawanan Begal (CURAS) Kota Sorong

Pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong dengan algoritma K-Means Clustering. Dibuat dengan PHP tanpa framework, MySQL/MariaDB, dan Leaflet.

> Status: login admin dan halaman Data Wilayah (termasuk impor batas wilayah) sudah ada, begitu juga Data Kasus CURAS (tambah, ubah, hapus, dan impor CSV). Proses K-Means dan peta publik belum dibuat, sehingga halaman utama masih menampilkan 404. Progres ada di `TODO.md`.

## Kebutuhan

- PHP 8.1 atau lebih baru, dengan ekstensi `pdo_mysql` dan `mbstring`
- MySQL atau MariaDB
- XAMPP atau Laragon sudah mencakup keduanya
- Composer, hanya untuk menjalankan pengujian

## Persiapan

1. Salin file konfigurasi, lalu sesuaikan akses database di `.env`.

   ```
   copy .env.example .env
   ```

   Nilai bawaan cocok untuk XAMPP (user `root`, kata sandi kosong).

2. Jalankan MySQL (lewat XAMPP Control Panel, Laragon, atau layanan MySQL sendiri).

3. Buat database beserta data contoh:

   ```
   php database/reset.php
   ```

   Perintah ini **menghapus** database `DB_NAME` lalu membuatnya ulang, jadi jangan dijalankan setelah data asli dimasukkan. Hasilnya 1 admin, 41 kelurahan di 10 distrik, dan rekap contoh dengan total kasus 40 (2023), 37 (2024), 31 (2025), dan 21 (2026, 10 bulan). Nama kelurahan dan sebaran kasus adalah data ilustrasi.

## Akun admin

Masuk lewat <http://localhost:8000/admin/login>.

| Username | Kata sandi sementara |
|---|---|
| `admin` | `Sementara#2026` |

Kata sandi ini wajib diganti sebelum aplikasi dipakai. Buat hash baru:

```
php -r "echo password_hash('SandiBaru', PASSWORD_DEFAULT);"
```

Lalu simpan hasilnya lewat phpMyAdmin atau klien MySQL:

```sql
UPDATE admin SET password_hash = 'HASIL_HASH' WHERE username = 'admin';
```

Setelah 5 kali gagal login, akun dikunci 15 menit. Untuk membuka kunci lebih cepat:

```sql
UPDATE admin SET failed_attempts = 0, locked_until = NULL WHERE username = 'admin';
```

## Impor batas wilayah

Buka menu Data Wilayah, lalu seret atau pilih berkas pada panel "Impor batas wilayah".

- Berkas `.geojson` atau `.json` berisi `FeatureCollection`, maksimal 10 MB.
- Geometri hanya `Polygon` atau `MultiPolygon` dalam derajat (WGS 84). Satu fitur yang salah menolak seluruh berkas.
- Nama kelurahan dibaca dari properti `WADMKD`, `nmdesa`, `kelurahan`, `nama_kelurahan`, `desa`, `nama`, `name`, atau `NAMOBJ`, dan harus sama dengan data wilayah.
- Properti `distrik`, `WADMKC`, `nmkec`, atau `kecamatan` hanya dipakai bila ada nama kelurahan yang kembar.
- Pengaturan PHP `upload_max_filesize` dan `post_max_size` harus minimal 12M.
- Titik batas disederhanakan saat impor (toleransi sekitar 5,5 m, koordinat 5 desimal) agar peta ringan. Berkas yang diimpor sebelum fitur ini tetap utuh sampai diunggah ulang.

Untuk mencoba, unggah `database/contoh-kelurahan.geojson`. Isinya 41 poligon ilustrasi yang cocok dengan data contoh, **bukan** batas wilayah asli dari BPS.

## Impor CSV rekap

Buka menu Data Kasus CURAS, tekan "Impor CSV", unggah berkas, periksa pratinjau, lalu simpan.

- Baris pertama: `kode_kelurahan,tahun,jumlah_kasus,bulan_data`. Pemisah koma atau titik koma, maksimal 1 MB dan 2000 baris.
- Hanya baris valid yang disimpan. Data lama untuk kelurahan dan tahun yang sama diganti.
- Kolom lain diabaikan dan tidak disimpan. Jangan memasukkan identitas korban atau pelaku.
- Di Excel, atur kolom kode sebagai **Teks**. Kalau tidak, kode seperti `9171.10` berubah menjadi `9171.1` dan tidak dikenali.

Untuk mencoba, unggah `database/contoh-rekap.csv`: 4 baris valid (nilainya sama dengan data contoh) dan 4 baris sengaja salah.

## Pengujian

```
composer install
composer test
```

Tes database memakai database terpisah (`DB_NAME` ditambah `_test`) yang dihapus setelah tes selesai.

## Cara menjalankan

Document root adalah folder `public/`. Pilih salah satu cara.

### Opsi 1: server bawaan PHP

Dari folder proyek:

```
php -S localhost:8000 -t public
```

Buka <http://localhost:8000/health>. Jawaban `OK` berarti aplikasi terhubung ke database. Jawaban `Database tidak terhubung` berarti MySQL belum jalan atau isi `.env` salah.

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
       <IfModule mod_deflate.c>
           AddOutputFilterByType DEFLATE application/json application/geo+json application/javascript text/css
       </IfModule>
   </VirtualHost>
   ```

3. Jalankan (atau restart) Apache dan MySQL dari XAMPP Control Panel.
4. Buka <http://localhost:8080/health>, harus menjawab `OK`.

Jika proyek disimpan di folder lain, ganti kedua path di atas. `FallbackResource` meneruskan semua alamat seperti `/admin/login` ke `index.php`. Blok `mod_deflate` mengompres JSON, JavaScript, dan CSS. Respons `/api/peta` sudah dikompres aplikasi sendiri, jadi blok ini terutama untuk berkas statis.

## Halaman komponen (mode dev)

Isi `APP_ENV=dev` di `.env`, jalankan aplikasi, lalu buka <http://localhost:8000/_komponen> untuk melihat semua komponen antarmuka. Selain mode `dev` alamat ini menghasilkan 404.

## Tampilan

Gaya antarmuka (Atlas Kaca) dijelaskan di `DESIGN.md`; pratinjau acuannya ada di `design/v2/atlas-kaca.html`, dengan angka dan peta ilustrasi.

## Aset lokal

Aplikasi tidak memakai CDN sehingga tampilan tetap jalan tanpa internet.

| Aset | Lokasi | Lisensi |
|---|---|---|
| Leaflet 1.9.4 | `public/assets/vendor/leaflet/` | BSD 2-Clause (`LICENSE`) |
| Roboto 400, 500, 700 | `public/assets/fonts/` | SIL OFL 1.1 (`LICENSE-roboto.txt`) |
| Roboto Mono 400 | `public/assets/fonts/` | SIL OFL 1.1 (`LICENSE-roboto-mono.txt`) |

Semua warna, font, spasi, radius, dan bayangan didefinisikan di `public/assets/css/tokens.css`. File CSS lain hanya boleh memakai variabelnya untuk warna dan font; `composer test` menolak nilai yang ditulis langsung.

## Struktur folder

| Folder | Isi |
|---|---|
| `public/` | Document root: `index.php`, aset (CSS, JS, font, Leaflet), GeoJSON |
| `app/` | Controller, model, service (K-Means), dan view |
| `database/` | Skema, data awal, dan migrasi untuk database lama (`database/migrasi/`) |
| `storage/cache/` | Cache respons `/api/peta` (dibuat otomatis, tidak di-commit, harus bisa ditulis oleh server) |
| `tests/` | Pengujian PHPUnit |
| `docs/` | Spesifikasi, catatan task, keputusan |
| `design/` | Artboard acuan tampilan (hanya dibaca) |
