# Pengujian Black Box

Skenario dari `docs/SPEC.md` bagian 9, dijalankan pada 2 Desember 2026 lewat browser (Chrome headless dikendalikan Puppeteer, karena ekstensi Chrome tidak tersambung). Peta dan pencarian (3, 4, 10) diuji pada lebar 1440 dan 390 px. Skenario 9 juga dicek di 390 px (nilai tampil, tanpa overflow).

Lingkungan: PHP 8.3 `php -S`, MySQL dengan database terpisah berisi data contoh (41 kelurahan ilustrasi, total kasus 129) dan batas wilayah contoh `database/contoh-kelurahan.geojson`. Hasil di bawah adalah apa yang teramati, nilai database dibaca langsung lewat kueri. Tangkapan layar ada di folder kerja pengujian, bukan di repositori.

## Skenario SPEC bagian 9

| No | Fitur | Skenario | Jenis | Input | Diharapkan | Aktual | Status |
|---|---|---|---|---|---|---|---|
| 1 | Login admin | Akun benar | Positif | admin / Sementara#2026 | Masuk ke Dashboard | URL /admin; judul "Dashboard Admin" | Valid |
| 2 | Login admin | Kata sandi salah | Negatif | admin / kata sandi salah | Ditolak, alert galat tampil, tetap di halaman login | URL /admin/login; alert: "Username atau kata sandi salah Periksa kembali data Anda. Setelah 5 kali gagal, akun dikunci selama 15 menit." | Valid |
| 3 | Pencarian wilayah | Nama kelurahan tersedia (1440px) | Positif | ketik "Contoh 19", pilih hasil | Informasi kelurahan tampil, poligon disorot | panel: "Kelurahan Contoh 19" kategori "Tinggi"; poligon tebal: true; panel kelas: panel-peta ada-pilihan terbuka | Valid |
| 3 | Pencarian wilayah | Nama kelurahan tersedia (390px) | Positif | ketik "Contoh 19", pilih hasil | Informasi kelurahan tampil, poligon disorot | panel: "Kelurahan Contoh 19" kategori "Tinggi"; poligon tebal: true; panel kelas: panel-peta ada-pilihan terbuka | Valid |
| 4 | Pencarian wilayah | Nama tidak tersedia (1440px) | Negatif | ketik "Kelurahan Xyz" | Pesan "Kelurahan tidak ditemukan" | Pesan "Kelurahan tidak ditemukan" tampil | Valid |
| 4 | Pencarian wilayah | Nama tidak tersedia (390px) | Negatif | ketik "Kelurahan Xyz" | Pesan "Kelurahan tidak ditemukan" | Pesan "Kelurahan tidak ditemukan" tampil | Valid |
| 5 | Data CURAS | Simpan data valid | Positif | ubah rekap kelurahan id 1 tahun 2026, jumlah kasus = 7 | Data tersimpan, toast sukses | toast: "Data berhasil disimpan Rekap Kelurahan Contoh 01 tahun 2026 telah diperbarui. ×"; nilai di DB: 7 | Valid |
| 6 | Data CURAS | Jumlah kasus negatif | Negatif | jumlah kasus = -2 pada ubah rekap | Ditolak, pesan galat inline | pesan: "Jumlah kasus tidak boleh negatif"; baris negatif di DB: 0 | Valid |
| 7 | K-Means | Jalankan dengan data lengkap | Positif | klik Jalankan K-Means, konfirmasi | Proses berhasil, 41 kelurahan terkelompok | status terakhir: berhasil; hasil aktif di DB: 41 kelurahan; halaman memuat "Selesai"/"Berhasil": true | Valid |
| 8 | K-Means | Jalankan dengan data tidak lengkap | Negatif | hapus satu rekap lewat UI, lalu jalankan K-Means | Ditolak/gagal dengan pesan, hasil lama tetap aktif | proses tercatat 2 -> 2; rekap tersisa 163 (toast hapus "Data kasus dihapus Kelurahan Contoh 01 · 2026 ×"); status proses terakhir: berhasil (""); proses aktif tetap #2 (semula #2); tombol jalankan tidak ada; halaman menampilkan "Data belum lengkap untuk 1 kelurahan: Kelurahan Contoh 01 (2026)", kartu "Belum dapat dijalankan", tombol Jalankan K-Means nonaktif | Valid |
| 9 | Silhouette | Evaluasi hasil valid | Positif | buka Hasil dan Evaluasi | Nilai Silhouette tampil di Hasil | Silhouette di DB 0.6027; halaman memuat "0,60": true; kata "Silhouette": true | Valid |
| 10 | Peta WebGIS | Buka peta setelah hasil ada (1440px) | Positif | buka / | Warna kategori sesuai hasil tersimpan | 41 poligon di API cocok dengan DB: true; jumlah poligon per warna cocok: true ({"rgb(91, 190, 138)":28,"rgb(246, 183, 60)":7,"rgb(200, 51, 58)":6}) | Valid |
| 10 | Peta WebGIS | Buka peta setelah hasil ada (390px) | Positif | buka / | Warna kategori sesuai hasil tersimpan | 41 poligon di API cocok dengan DB: true; jumlah poligon per warna cocok: true ({"rgb(91, 190, 138)":28,"rgb(246, 183, 60)":7,"rgb(200, 51, 58)":6}) | Valid |

## Skenario tambahan

| No | Fitur | Skenario | Jenis | Input | Diharapkan | Aktual | Status |
|---|---|---|---|---|---|---|---|
| T1 | Hapus data | Batal hapus | Negatif | buka dialog hapus, tekan Batal | Dialog menutup, data tidak berubah | dialog masih terbuka: false; rekap 164 -> 164 | Valid |
| T2 | Hapus data | Hapus dengan konfirmasi | Positif | dialog hapus, tekan Hapus data | Satu rekap terhapus, toast tampil | rekap 164 -> 163; toast: "Data kasus dihapus Kelurahan Contoh 01 · 2026 ×" | Valid |
| T3 | Impor GeoJSON | Berkas tidak valid | Negatif | unggah berkas "{bukan json" | Ditolak dengan pesan, geometri lama utuh | pesan: "Impor ditolak Berkas bukan JSON yang valid."; geometri 41 -> 41 | Valid |
| T4 | Akses /admin | Tanpa login | Negatif | buka /admin tanpa sesi | Dialihkan ke /admin/login | URL akhir /admin/login | Valid |
| T5 | Peta publik | Belum ada hasil | Positif | hapus riwayat proses, buka / | Peta abu-abu, kartu "Hasil pengelompokan belum tersedia" | kartu tampil: true | Valid |
| T6 | Kunci akun | Lima kali gagal | Negatif | 6 login salah, lalu login dengan sandi benar | Akun terkunci, sandi benar pun ditolak | percobaan gagal 0, locked_until 2026-12-02 20:00:33; pesan terakhir: "Username atau kata sandi salah Periksa kembali data Anda. Setelah 5 kali gagal, akun dikunci selama 15 menit."; login benar sesudahnya: /admin/login, alert "Username atau kata sandi salah Periksa kembali data Anda. Setelah 5 kali gagal, akun dikunci selama 15 menit." | Valid |

## Catatan jujur

- Hasil akhir: 19 dari 19 baris Valid, 0 gagal.
- Putaran pertama sempat menampilkan 6 baris GAGAL. Semuanya kesalahan skrip uji, bukan aplikasi: tab uji berbagi sesi login (T1, T3, T4, T6), pembanding nilai skenario 5 salah tipe, dan kriteria skenario 8 salah mengira proses lama sebagai proses baru. Skrip diperbaiki, lalu seluruh skenario dijalankan ulang dari database bersih. Kode aplikasi tidak diubah di antara dua putaran.
- Skenario 8: penolakan terjadi di prasyarat (tombol nonaktif), jadi keadaan "proses gagal di tengah jalan" tidak terpicu lewat browser. Jalur itu diuji oleh PHPUnit (`ApiPetaTest::testProsesGagalTidakMengubahPeta`) dan tampilan keadaannya ditinjau pada artboard ProsesGagal.
- Skenario T6: pesan untuk akun terkunci sama dengan pesan sandi salah (tidak membedakan, sehingga tidak membocorkan status kunci). Penghitung percobaan kembali 0 saat kunci dipasang. Kunci berlaku 15 menit.
- Skenario 9: nilai Silhouette yang tampil berupa dua desimal (mis. 0,60 untuk 0.6027) dan cocok dengan kolom `silhouette` proses aktif.
- Belum diuji: Safari/Firefox, perangkat ponsel fisik, dan data asli (batas BPS dan rekap Polresta masih menunggu dari manusia, SPEC bagian 11).
