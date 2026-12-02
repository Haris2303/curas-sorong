# Perbaikan galat 500: kolom langkah

- **Dikerjakan**: Halaman `/admin`, `/admin/proses`, dan polling status mengembalikan 500 karena database dev dibuat sebelum kolom `proses_clustering.langkah` ditambahkan ke `schema.sql`. Kolom ditambahkan lewat migrasi tanpa menghapus data.
- **File**: `database/migrasi/2026-12-02-proses-langkah.sql`.
- **Cara uji**: log PHP menunjukkan `Unknown column 'langkah'` (20 kali). Skema dev dibandingkan dengan `schema.sql` (selisih hanya kolom itu). Setelah migrasi, `Proses::terakhir()` berjalan dan controller Dashboard, Hasil, dan Proses mengembalikan 200.
- **Keputusan**: Berkas migrasi terpisah, bukan reset database, agar data dev tetap. Database lain yang lebih lama tinggal menjalankan berkas SQL itu satu kali.
