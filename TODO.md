# TODO: menuju 100%

Centang `[x]` hanya jika kriteria "Selesai bila" terpenuhi. Detail teknis: `docs/SPEC.md`. Alur kerja: `CLAUDE.md`.



### Fase 0. Fondasi
- [x] Inisialisasi repo, struktur folder bagian 3, `.env.example`, `.gitignore`, README cara menjalankan di XAMPP.
- [x] `schema.sql` dan `seed.sql`, skrip `database/reset.php`. **Selesai bila**: satu perintah membuat DB berisi 41 kelurahan dan rekap contoh dengan total 40/37/31/21.
- [x] `Router`, `Database`, layout dasar, error page 404/500 bergaya desain.
- [x] Aset: Leaflet lokal, font lokal, `tokens.css` dari `DESIGN.md`. **Selesai bila**: semua warna dan font hanya lewat variabel CSS.

### Fase 1. Komponen UI
- [x] CSS komponen: tombol (primer, sekunder, bahaya, nonaktif), chip, badge kategori dan status, input + keadaan galat, kartu, tabel, pager.
- [x] Partial: `alert`, `dialog`, `toast`, `empty-state`, `skeleton`. Dialog punya fokus terjebak, tutup dengan Esc, `role="dialog"` dan `aria-modal`.
- [x] Shell admin (sidebar aktif, header halaman) dan header publik.
- [x] **Selesai bila**: halaman `/_komponen` (hanya mode dev) terlihat sama dengan artboard `Komponen`.

### Fase 2. Autentikasi admin
- [x] Login, logout, guard rute `/admin/*`, CSRF, kunci akun.
- [x] Halaman `Login` dan `LoginGagal` persis desain; dialog konfirmasi Keluar; dialog "Sesi berakhir" setelah 30 menit tidak aktif.
- [x] **Selesai bila**: skenario Black Box 1 dan 2 (bagian 9) lulus.

### Fase 3. Data wilayah
- [x] Daftar kelurahan, tambah/ubah/hapus, pencarian, pager.
- [x] Impor GeoJSON dengan validasi bagian 7, pencocokan nama, laporan "n berhasil, m tidak cocok".
- [x] Badge status geometri dan alert jumlah tanpa batas.
- [ ] **Selesai bila**: setelah impor, 41 kelurahan berstatus Lengkap dan poligon tampil di peta.

### Fase 4. Data kasus CURAS
- [x] Tabel rekap dengan pencarian, filter tahun, pager.
- [x] Panel tambah/ubah dengan validasi inline (nilai negatif ditolak seperti desain), perkiraan X4 langsung terlihat.
- [x] Hapus dengan dialog konfirmasi dan toast sukses.
- [x] Impor CSV rekap (kolom kode_kelurahan, tahun, jumlah_kasus, bulan_data) dengan pratinjau galat per baris.
- [ ] **Selesai bila**: skenario Black Box 5 dan 6 lulus dan total per tahun di dashboard sama dengan data.

### Fase 5. Mesin K-Means
- [x] `Annualizer`, `Normalizer`, `KMeans` (K-Means++), `Elbow`, `Silhouette`, `ClusteringPipeline` sesuai bagian 5.
- [x] PHPUnit: semua uji unit bagian 5 hijau.
- [x] Skrip CLI `php bin/cluster.php --k=3 --seed=42` untuk memeriksa hasil tanpa UI.
- [ ] **Selesai bila**: angka hasil CLI cocok dengan perhitungan manual contoh di proposal, dan dua kali jalan menghasilkan keluaran identik.

### Fase 6. Halaman Proses
- [x] Cek prasyarat otomatis, daftar riwayat, parameter read-only.
- [x] Dialog konfirmasi, jalankan pipeline, halaman berjalan (polling 5 langkah), halaman berhasil (toast, KPI, centroid), halaman gagal (alert, hasil lama tetap aktif).
- [ ] Transaksi dan rollback. **Selesai bila**: sengaja mengosongkan satu data menghasilkan `ProsesGagal` dan peta publik tidak berubah.

### Fase 7. Hasil dan Dashboard admin
- [x] Halaman `Hasil`: KPI, Elbow SVG dari `elbow_json`, Silhouette per cluster, centroid, tabel per kelurahan dengan filter kategori, peta kecil.
- [x] `Dashboard`: KPI, banner proses terakhir, bar tahunan, pratinjau peta, tabel ringkas, tombol Jalankan K-Means.
- [x] **Selesai bila**: semua angka berasal dari basis data dan berubah saat proses dijalankan ulang.

### Fase 8. Peta publik
- [x] Leaflet choropleth dari `/api/peta`, warna kategori sesuai token, garis putih antar poligon, legenda dengan jumlah, kontrol zoom, label kelurahan terpilih.
- [x] Klik poligon membuka panel (nama, distrik, kategori, bar kasus per tahun dengan catatan 2026 annualisasi).
- [x] Pencarian dengan dropdown, keadaan tidak ditemukan; navigasi keyboard (panah, Enter, Esc).
- [x] Filter chip dengan peredupan dan daftar kategori. Keadaan `BelumAdaHasil`.
- [x] Halaman Tentang.
- [x] Responsif ponsel (bottom sheet, chip bisa digulir) sesuai `Mobile`/`MobilePencarian`.
- [ ] **Selesai bila**: skenario Black Box 3, 4, 9, 10 lulus pada Chrome desktop dan ponsel (lebar 390 px).

### Fase 9. Kualitas, aksesibilitas, performa
- [x] Kontras teks >= 4,5:1, fokus terlihat, tombol dan tautan asli (bukan div), `aria-label` pada kontrol ikon, peta punya alternatif teks (daftar kelurahan).
- [x] Peta publik termuat < 3 detik di koneksi biasa (sederhanakan geometri jika perlu, gzip GeoJSON).
- [ ] Tinjau ulang setiap halaman pada lebar 1440 dan 390: isi dan susunan sesuai artboard, gaya sesuai `DESIGN.md`, perbaiki selisih.
- [ ] **Selesai bila**: tidak ada selisih visual berarti dan audit Lighthouse aksesibilitas >= 90.

### Fase 10. Pengujian skripsi
- [ ] Jalankan seluruh skenario Black Box (bagian 9) dan isi hasil di `docs/blackbox.md` (tabel: skenario, input, hasil diharapkan, hasil aktual, status).
- [ ] Siapkan kuesioner SUS 10 butir dan lembar hitung skor (rumus di proposal bagian 2.4.11) di `docs/sus-kuesioner.md`.
- [ ] Tangkapan layar tiap halaman untuk Bab IV.
- [ ] README final: instalasi, akun admin, urutan pemakaian.
- [ ] **Selesai bila**: seluruh skenario Black Box berstatus Valid dan aplikasi bisa dipasang dari nol mengikuti README.


