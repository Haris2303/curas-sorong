# SPEC: rincian teknis

Dibaca sesuai kebutuhan fase. Nomor bagian dipertahankan.

## 4. Skema basis data

Sesuai PRD. Engine InnoDB, utf8mb4.

```sql
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- password_hash(PASSWORD_DEFAULT)
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kelurahan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  distrik VARCHAR(100) NOT NULL,
  geojson_key VARCHAR(100) NULL,                -- properti pencocok pada GeoJSON
  geometry_json LONGTEXT NULL,                  -- Polygon/MultiPolygon, NULL = belum ada batas
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_nama_distrik (nama, distrik)
);

CREATE TABLE rekap_curas (                      -- data utama per kelurahan per tahun
  id INT AUTO_INCREMENT PRIMARY KEY,
  kelurahan_id INT NOT NULL,
  tahun SMALLINT NOT NULL,
  jumlah_kasus INT UNSIGNED NOT NULL,
  bulan_data TINYINT UNSIGNED NOT NULL DEFAULT 12,   -- 1..12, <12 untuk tahun berjalan
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_kel_tahun (kelurahan_id, tahun),
  FOREIGN KEY (kelurahan_id) REFERENCES kelurahan(id) ON DELETE CASCADE,
  CHECK (bulan_data BETWEEN 1 AND 12)
);

CREATE TABLE proses_clustering (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  k TINYINT NOT NULL,
  seed INT NOT NULL,
  silhouette DECIMAL(6,4) NULL,
  wcss DECIMAL(12,6) NULL,
  iterasi SMALLINT NULL,
  status ENUM('berjalan','berhasil','gagal') NOT NULL,
  langkah TINYINT NOT NULL DEFAULT 0,           -- langkah terakhir yang dicapai, 1 sampai 5
  pesan_error VARCHAR(255) NULL,
  elbow_json TEXT NULL,                         -- {"1":..,"2":..,...,"6":..}
  centroid_json TEXT NULL,                      -- centroid ternormalisasi + kategori
  silhouette_cluster_json TEXT NULL,
  is_aktif TINYINT(1) NOT NULL DEFAULT 0,       -- hanya 1 baris aktif dipakai peta publik
  mulai DATETIME NOT NULL,
  selesai DATETIME NULL,
  FOREIGN KEY (admin_id) REFERENCES admin(id)
);

CREATE TABLE hasil_clustering (
  id INT AUTO_INCREMENT PRIMARY KEY,
  proses_id INT NOT NULL,
  kelurahan_id INT NOT NULL,
  x1 DECIMAL(10,4), x2 DECIMAL(10,4), x3 DECIMAL(10,4), x4 DECIMAL(10,4),
  n1 DECIMAL(8,6), n2 DECIMAL(8,6), n3 DECIMAL(8,6), n4 DECIMAL(8,6),   -- ternormalisasi
  cluster TINYINT NOT NULL,                     -- indeks cluster 0..K-1
  kategori ENUM('Rendah','Sedang','Tinggi') NOT NULL,
  silhouette DECIMAL(6,4) NULL,
  UNIQUE KEY uq_proses_kel (proses_id, kelurahan_id),
  FOREIGN KEY (proses_id) REFERENCES proses_clustering(id) ON DELETE CASCADE,
  FOREIGN KEY (kelurahan_id) REFERENCES kelurahan(id) ON DELETE CASCADE
);
```



Seed:
- 1 admin (`admin` + sandi sementara yang dicetak di README, wajib diganti).
- 41 kelurahan dari CSV `database/kelurahan.csv` (kolom kode, nama, distrik). Nama asli diisi oleh mahasiswa dari data BPS. Sediakan versi placeholder "Kelurahan Contoh NN" agar sistem langsung jalan.
- `rekap_curas` contoh yang total per tahunnya cocok 40, 37, 31, 21 (2026 dengan `bulan_data` = 10).



## 5. Spesifikasi mesin K-Means (inti skripsi)

Implementasikan di `app/Services`. Semua deterministik dan bisa diuji.

1. **Ambil data**: untuk tiap kelurahan, `X1..X3` = jumlah kasus 2023 sampai 2025. Kelurahan tanpa baris dianggap data kosong dan proses gagal dengan pesan jelas (jangan diam-diam diisi 0).
2. **Annualisasi X4**: `X4 = kasus_2026 / bulan_data * 12`. Simpan 1 desimal di tampilan, nilai penuh untuk hitungan.
3. **Min-Max per variabel**: `x' = (x - min) / (max - min)`. Jika `max == min`, semua nilai jadi 0.
4. **K-Means++**: pusat pertama dipilih acak (RNG berbenih), pusat berikutnya dengan peluang proporsional terhadap kuadrat jarak ke pusat terdekat. Seed default 42 memakai `mt_srand(42)` (stabil di PHP >= 7.1).
5. **Jarak**: Euclidean pada 4 dimensi ternormalisasi.
6. **Iterasi**: tetapkan ke centroid terdekat, hitung centroid baru (rata-rata). Berhenti saat tidak ada perubahan keanggotaan atau iterasi maksimum 300. Tangani cluster kosong dengan memilih ulang titik terjauh dari centroid-nya.
7. **K = 3** untuk hasil final.
8. **Kategori**: urutkan centroid berdasarkan jumlah keempat komponen ternormalisasinya. Terkecil = Rendah, tengah = Sedang, terbesar = Tinggi.
9. **WCSS (SSE)** dan **Elbow**: jalankan K = 1..6 (seed sama), simpan WCSS tiap K.
10. **Silhouette**: `s(i) = (b - a) / max(a, b)`. `a` = rata-rata jarak ke anggota cluster sama, `b` = rata-rata jarak terkecil ke cluster lain. Hitung per objek, per cluster, dan keseluruhan. Cluster berisi satu objek punya `s = 0`.
11. **Penyimpanan**: seluruh proses dalam satu transaksi. Jika gagal, rollback dan tandai proses `gagal`; hasil aktif sebelumnya TIDAK berubah. Jika berhasil, set `is_aktif` baris lama = 0, baris baru = 1.
12. **Prasyarat sebelum jalan** (cek otomatis, tampil di halaman Proses):
    - 41 kelurahan semua punya baris tahun 2023 sampai 2026.
    - `bulan_data` 2026 valid (1..12).
    - Semua kelurahan punya geometri (peringatan, bukan penghalang. Kelurahan tanpa geometri tampil abu-abu di peta).
    - Tidak ada nilai negatif.

Uji unit wajib:
- Min-Max pada data sampel Tabel 3.3 dan 3.4 di proposal cocok.
- K-Means++ dengan seed 42 menghasilkan centroid awal sama pada dua kali jalan.
- Hasil identik untuk input dan seed yang sama.
- Silhouette dalam rentang [-1, 1], kasus K = 1 ditolak.
- Contoh perhitungan tangan di proposal (Tabel 3.5 sampai 3.8) direplikasi sebagai test.



## 6. Rute dan pemetaan ke desain

Setiap rute punya artboard acuan di `design/project/`.

### Publik (tanpa login)

| Rute | Artboard | Keterangan |
|---|---|---|
| `GET /` | `Main` | Peta choropleth, chip filter kategori, panel kelurahan terpilih (klik poligon), ringkasan 41 kelurahan |
| `GET /` + input pencarian | `Pencarian`, `TidakDitemukan` | Dropdown hasil (maks 8), keadaan "tidak ditemukan" |
| filter chip Tinggi/Sedang/Rendah | `FilterTinggi` | Poligon lain diredupkan (opacity 0.18), panel diganti daftar kelurahan kategori itu |
| tidak ada proses aktif | `BelumAdaHasil` | Peta abu-abu, kartu penjelas, chip nonaktif |
| `GET /tentang` | `Tentang` | Halaman statis |
| viewport < 640 px | `Mobile`, `MobilePencarian` | Layout ponsel, panel jadi bottom sheet |
| `GET /api/peta` | n/a | JSON GeoJSON + kategori + kasus per tahun dari proses aktif (hanya agregat) |
| `GET /api/cari?q=` | n/a | Pencarian nama kelurahan (LIKE, prepared statement) |

### Admin (wajib login)

| Rute | Artboard | Keterangan |
|---|---|---|
| `GET/POST /admin/login` | `Login`, `LoginGagal` | Galat tampil sebagai alert + border input merah. Kunci 15 menit setelah 5 kali gagal |
| `POST /admin/logout` | n/a | Dialog konfirmasi "Keluar" (lihat `Komponen`) |
| `GET /admin` | `Dashboard` | KPI, banner status proses terakhir, Elbow, bar tahunan, pratinjau peta, tabel ringkas |
| `GET /admin/kasus` (+ tambah, ubah, hapus) | `KelolaData`, `KelolaHapus` | CRUD `rekap_curas`, validasi inline, dialog hapus, toast hasil |
| `GET /admin/wilayah` (+ CRUD, impor) | `DataWilayah` | CRUD kelurahan, impor GeoJSON/Shapefile-hasil-konversi, badge status geometri, alert jumlah tanpa batas |
| `GET /admin/proses` | `ProsesSiap`, `ProsesKonfirmasi`, `ProsesBerjalan`, `ProsesBerhasil`, `ProsesGagal` | Prasyarat, parameter read-only, riwayat, dialog konfirmasi, progres, hasil/galat |
| `POST /admin/proses/jalankan` | n/a | Jalankan pipeline, balikan JSON progres |
| `GET /admin/proses/status` | n/a | Polling progres 5 langkah (validasi, normalisasi, iterasi, silhouette, simpan) |
| `GET /admin/hasil` | `Hasil` | KPI, Elbow, Silhouette per cluster, centroid, tabel per kelurahan dengan filter, peta kecil |

Komponen bersama (dialog, alert, toast, empty/loading state, tombol, badge) ada di artboard `Komponen`. Implementasikan sebagai partial PHP + kelas CSS yang dipakai ulang, bukan disalin.

Catatan implementasi progres: karena PHP sinkron, pipeline berjalan cepat (41 baris). Cukup jalankan di satu request, lalu tulis progres langkah ke tabel/sesi agar halaman `ProsesBerjalan` bisa menampilkannya lewat polling. Jangan menunda artifisial.



## 7. Keamanan dan validasi (bagian dari penilaian)

- Password: `password_hash` / `password_verify`. Regenerasi session id saat login. Cookie `HttpOnly`, `SameSite=Lax`.
- CSRF token pada semua POST, pengecekan di `Auth`.
- Semua query lewat PDO prepared statement. Semua output di-escape (`htmlspecialchars`).
- Rate limit login: kolom `failed_attempts` dan `locked_until`.
- Validasi server (selalu, bukan hanya klien): tahun 2023 sampai tahun berjalan, `jumlah_kasus` bilangan bulat >= 0, `bulan_data` 1 sampai 12, tahun penuh wajib 12.
- Unggah GeoJSON: batasi ukuran 10 MB, cek MIME dan JSON valid, hanya Polygon/MultiPolygon, cocokkan nama dengan data wilayah, tolak jika tidak cocok dengan pesan jelas.
- Rute `/api/*` publik hanya mengeluarkan agregat. Tidak ada endpoint yang menampilkan data admin.
- `.env` untuk kredensial DB, jangan di-commit.



## 9. Skenario Black Box (selaras Tabel 3.9 proposal)

| No | Fitur | Skenario | Jenis | Hasil diharapkan |
|---|---|---|---|---|
| 1 | Login admin | Akun benar | Positif | Masuk ke Dashboard |
| 2 | Login admin | Kata sandi salah | Negatif | Ditolak, alert galat tampil, tetap di halaman login |
| 3 | Pencarian wilayah | Nama kelurahan tersedia | Positif | Informasi kelurahan tampil, poligon disorot |
| 4 | Pencarian wilayah | Nama tidak tersedia | Negatif | Pesan "Kelurahan tidak ditemukan" |
| 5 | Data CURAS | Simpan data valid | Positif | Data tersimpan, toast sukses |
| 6 | Data CURAS | Jumlah kasus negatif | Negatif | Ditolak, pesan galat inline |
| 7 | K-Means | Jalankan dengan data lengkap | Positif | Proses berhasil, 41 kelurahan terkelompok |
| 8 | K-Means | Jalankan dengan data tidak lengkap | Negatif | Ditolak/gagal dengan pesan, hasil lama tetap aktif |
| 9 | Silhouette | Evaluasi hasil valid | Positif | Nilai Silhouette tampil di Hasil |
| 10 | Peta WebGIS | Buka peta setelah hasil ada | Positif | Warna kategori sesuai hasil tersimpan |

Tambahan (disarankan): hapus data dengan konfirmasi, batal hapus, impor GeoJSON tidak valid, akses `/admin` tanpa login (dialihkan), kunci akun setelah 5 gagal, peta saat belum ada hasil.



## 10. Definisi selesai (100%)

- [ ] Seluruh 21 artboard punya padanan halaman atau keadaan nyata dengan isi yang sama dan gaya sesuai `DESIGN.md`.
- [ ] Semua fungsi pada tabel rute bekerja dengan data nyata dari MySQL.
- [ ] Hasil K-Means dapat direproduksi (seed 42) dan cocok dengan perhitungan manual contoh.
- [ ] Peta publik hanya memakai hasil proses aktif; kegagalan proses tidak merusak peta.
- [ ] Tidak ada data identitas korban atau pelaku di mana pun.
- [ ] PHPUnit hijau, seluruh skenario Black Box Valid, README bisa dijalankan dari nol.
- [ ] Teks antarmuka mencantumkan bahwa peta adalah riwayat kasus, bukan prediksi.



## 11. Hal yang harus dilengkapi manusia (bukan Claude Code)

- Nama 41 kelurahan dan 10 distrik resmi, serta kode wilayah, dari BPS Kota Sorong.
- Berkas batas wilayah GeoJSON/Shapefile dari BPS (konversi Shapefile ke GeoJSON dengan QGIS atau mapshaper).
- Data rekap kasus per kelurahan per tahun dari Polresta Sorong Kota (tanpa identitas).
- Responden dan pelaksanaan SUS.
