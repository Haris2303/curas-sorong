# Keputusan

- 0.1: Opsi XAMPP memakai VirtualHost port 8080 dengan `FallbackResource`, supaya alamat sama dengan `php -S` tanpa file `.htaccess`.
- 0.2: 41 kelurahan ditulis langsung di `database/seed.sql` (bukan `kelurahan.csv` seperti SPEC bag. 4); nama asli diisi dengan mengubah berkas itu atau lewat halaman Data Wilayah.
- 0.2: Sebaran distrik contoh: A berisi 5 kelurahan, B sampai J masing-masing 4; kode `9171.01` sampai `9171.41` mengikuti format artboard.
- 0.3: Tidak ada artboard 404/500, jadi memakai header publik dan pola keadaan kosong dari artboard `Komponen`.
- 0.3: `tokens.css` baru berisi token yang dipakai halaman galat; sisanya dan font lokal dilengkapi di task 0.4.
- 0.3: Variabel lingkungan menimpa `.env`, dipakai tes untuk mengarahkan server uji ke database tes.
