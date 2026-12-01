# CLAUDE.md: WebGIS Kerawanan Begal (CURAS) Kota Sorong

Skripsi: "Rancang Bangun WebGIS Pemetaan Tingkat Kerawanan Begal (CURAS) per Kelurahan di Kota Sorong Menggunakan Algoritma K-Means Clustering" (Marciano Sawael, UM Sorong).
Tujuan: aplikasi web dengan isi dan susunan mengikuti artboard (`design/project/*.dc.html`), gaya mengikuti `DESIGN.md` (Atlas Kaca, acuan `design/v2/atlas-kaca.html`), dan fungsi benar sesuai skripsi.

File lain (baca HANYA bagian yang dibutuhkan fase berjalan, jangan baca semuanya):
- `TODO.md`: todolist per fase dengan kriteria "Selesai bila". Sumber kebenaran progres.
- `docs/SPEC.md`: skema DB, spesifikasi K-Means, rute-ke-artboard, keamanan, Black Box, definisi selesai.
- `DESIGN.md`: token dan gaya visual. `design/v2/`: acuan gaya. `design/project/`: artboard acuan isi dan susunan (read-only).

## Alur kerja per fase (berlaku untuk setiap perintah "Kerjakan Fase N")
1. Buka `TODO.md`, ambil butir fase N yang belum dicentang. Baca bagian `docs/SPEC.md` dan artboard yang terkait saja (pakai grep/offset, jangan membaca file utuh).
2. Logika dan backend: tulis tes dulu (TDD), lalu implementasi. UI: pakai skill `frontend-design`, isi dan susunan mengikuti artboard terkait, gaya mengikuti `DESIGN.md`, pakai variabel CSS dari token.
3. Jalankan tes dan periksa kriteria "Selesai bila". Perbaiki sampai lulus.
4. Tulis catatan task (lihat "Catatan per task"), centang butir di `TODO.md`, lalu commit sesuai aturan bagian "Commit".
5. Berhenti. Laporkan maksimal 3 baris (selesai, tes, catatan). Jangan mulai fase berikutnya tanpa diminta.

Hemat token: jawaban singkat, jangan ulangi isi file, jangan jelaskan ulang rencana, jangan membaca ulang file yang baru ditulis. Jika menemukan ambiguitas yang mengubah hasil, tanya satu pertanyaan, selain itu ambil keputusan paling wajar dan catat di `docs/KEPUTUSAN.md` (satu baris).

## Gaya kode
Tulis kode sederhana dan lugas, seperti mahasiswa yang rapi dan paham yang ia tulis, sehingga mudah dijelaskan saat sidang. Kualitas dan performa tetap profesional.

Gaya:
- PHP biasa dan mudah dibaca: fungsi dan class kecil, satu tugas per fungsi. Tanpa pola desain berat, interface, DI container, atau lapisan abstraksi yang tidak dibutuhkan.
- Nama variabel dan fungsi pendek dan jelas, campuran Indonesia-Inggris yang konsisten (`$dataKelurahan`, `hitungJarak()`, `simpanHasil()`).
- Komentar minim. Hanya untuk rumus atau alasan yang tidak jelas dari kode, satu baris, bahasa Indonesia. Tanpa blok dokumentasi, tanpa banner, tanpa komentar yang mengulang isi kode, tanpa emoji.
- JS vanilla langsung: `fetch`, `querySelector`, `addEventListener`. Tanpa library tambahan.
- Jangan sengaja menulis kode buruk atau menyisakan TODO, `var_dump`, atau kode mati.

Kualitas yang tidak boleh turun:
- Semua query PDO prepared statement, output di-escape, validasi di server, CSRF (SPEC bagian 7).
- Tidak ada query di dalam loop (N+1). Ambil data sekali, olah di PHP. Beri indeks pada kolom yang dicari dan di-join.
- Operasi multi-tabel dalam transaksi. Respons peta di-cache dan dikompres.
- Tes lulus sebelum task dianggap selesai. Tidak ada kode duplikat yang sebenarnya bisa satu fungsi.

## Catatan per task
Setiap task selesai, buat `docs/catatan/<no-task>-<slug>.md` (contoh `5.2-kmeans.md`, nomor task sesuai Excel). Maksimal 15 baris, bahasa Indonesia:
- **Dikerjakan**: 1-2 kalimat.
- **File**: daftar file yang dibuat atau diubah.
- **Cara uji**: perintah atau langkah, dan hasilnya.
- **Keputusan**: hal yang dipilih dan alasannya, jika ada.
- **Untuk skripsi**: bagian Bab III atau IV yang bisa memakai catatan ini, jika relevan.
Jangan menyalin kode ke catatan. Catatan ini bahan Bab IV, jadi tulis apa adanya.

## Commit
Pakai Conventional Commits: `<tipe>(<lingkup>): <ringkasan>`.

- Tipe: `feat` (fitur baru), `fix` (perbaikan bug), `refactor` (ubah struktur tanpa ubah perilaku), `perf` (performa), `test` (tes), `docs` (dokumentasi dan catatan), `style` (CSS atau format tanpa ubah logika), `chore` (setup, konfigurasi, dependensi, aset), `build` (skrip build atau deploy).
- Lingkup: area singkat huruf kecil, misalnya `auth`, `wilayah`, `kasus`, `kmeans`, `proses`, `peta`, `ui`, `db`.
- Ringkasan: bahasa Indonesia, huruf kecil, kalimat perintah, maksimal 72 karakter, tanpa titik di akhir. Contoh: `feat(kmeans): tambah inisialisasi k-means++ dengan seed`.
- Satu commit satu perubahan yang utuh. Jangan menggabungkan fitur dan perbaikan yang tidak berhubungan. Boleh beberapa commit per task, tapi catatan task (`docs`) di commit tersendiri.
- Perubahan yang merusak kompatibilitas: tambahkan `!` setelah lingkup (`feat(db)!: ...`) dan jelaskan di badan commit.
- Badan commit hanya jika perlu (alasan, bukan isi kode), dipisah satu baris kosong.
- Jangan commit `.env`, kredensial, atau berkas hasil build. Jangan menambah baris "Co-Authored-By" kecuali diminta.

## 1. Aturan kerja

1. Bahasa antarmuka: Indonesia. Kode, nama tabel, dan komentar boleh Inggris atau Indonesia, tapi konsisten (pakai nama di bagian 4).
2. Jangan menambah fitur di luar dokumen ini. Fitur laporan publik sudah diputuskan TIDAK ada.
3. `DESIGN.md` dan `design/v2/atlas-kaca.html` adalah sumber kebenaran gaya (warna, font, radius, jarak, permukaan). Isi, teks, susunan, dan keadaan halaman mengikuti artboard di `design/project/*.dc.html`. Bila gayanya berbeda, `DESIGN.md` yang menang. Navbar dan sidebar menyatu dengan tepi layar, tidak melayang.
4. Semua angka di desain adalah data ilustrasi (nama "Kelurahan Contoh NN"). Aplikasi harus membaca data nyata dari basis data. Hanya total kasus per tahun yang nyata: 2023 = 40, 2024 = 37, 2025 = 31, 2026 berjalan = 21, total 129.
5. Setiap kali selesai satu fase, jalankan pengujian fase itu, centang todolist, dan commit dengan pesan jelas.
6. Jangan pernah menyimpan identitas korban atau pelaku. Data hanya agregat per kelurahan per tahun.

## 2. Teknologi (sesuai proposal)

| Lapisan | Pilihan |
|---|---|
| Server | PHP 8.1+ (tanpa framework, struktur MVC ringan sendiri), jalan di XAMPP/Apache |
| Basis data | MySQL/MariaDB, akses lewat PDO prepared statement |
| Peta | Leaflet.js 1.9 (lokal di `public/assets/vendor/`, jangan CDN agar bisa offline) |
| Frontend | HTML, CSS (variabel CSS dari DESIGN.md), JavaScript vanilla (ES modules), tanpa build step |
| Grafik | SVG buatan sendiri (Elbow, gauge Silhouette, bar tahunan) seperti di desain. Tidak perlu library grafik. |
| Font | Roboto dan Roboto Mono (simpan lokal di `assets/fonts/`) |
| Pengujian | PHPUnit untuk mesin K-Means, skenario Black Box manual di `docs/blackbox.md` |

Alasan tanpa framework: sesuai proposal (PHP + MySQL + Leaflet) dan mudah dijelaskan saat sidang.

## 3. Struktur proyek

```
curas-sorong/
├─ CLAUDE.md
├─ DESIGN.md
├─ design/project/            # artboard referensi (read-only)
├─ public/                    # document root
│  ├─ index.php               # front controller + router
│  ├─ assets/{css,js,fonts,vendor/leaflet}
│  └─ geojson/kelurahan.geojson   # hasil impor admin atau seed
├─ app/
│  ├─ config.php              # baca dari .env
│  ├─ Database.php            # PDO singleton
│  ├─ Auth.php                # session, CSRF, rate limit login
│  ├─ Router.php
│  ├─ Controllers/{Public,Auth,Dashboard,Kasus,Wilayah,Proses,Hasil}Controller.php
│  ├─ Models/{Kelurahan,Rekap,Proses,Hasil,Admin}.php
│  ├─ Services/
│  │   ├─ Annualizer.php      # X4
│  │   ├─ Normalizer.php      # Min-Max
│  │   ├─ KMeans.php          # K-Means++ + iterasi
│  │   ├─ Elbow.php           # WCSS K=1..6
│  │   ├─ Silhouette.php
│  │   └─ ClusteringPipeline.php
│  └─ Views/{layouts,public,admin,components}/
├─ database/{schema.sql,seed.sql}
├─ tests/                     # PHPUnit
└─ docs/{blackbox.md,sus-kuesioner.md}
```
