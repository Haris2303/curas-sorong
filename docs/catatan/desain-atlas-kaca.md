# Penyegaran desain: Atlas Kaca

- **Dikerjakan**: Mengganti gaya antarmuka menjadi panel kaca di atas latar bertema peta pada token, komponen, shell admin, header publik, dan halaman login. Navbar dan sidebar menyatu dengan tepi layar.
- **File**: `public/assets/css/`, `app/Views/` (login, layout, peta ilustrasi, galat, komponen), `app/Models/Rekap.php`, `app/Controllers/AuthController.php`, `tests/`, `DESIGN.md`, `CLAUDE.md`, `design/v2/atlas-kaca.html`.
- **Cara uji**: `composer test` hasilnya 154 tes, 508 asersi, lulus, termasuk 19 pasangan warna teks berkontras minimal 4,5:1.
- **Uji browser**: Chrome headless di 1440 dan 390 tanpa gulir samping; alur login 16, menu admin 15, dialog dan toast 26 pemeriksaan lulus.
- **Belum**: peta publik dan isi Dashboard mengikuti gaya ini saat dikerjakan. Perbandingan piksel dengan artboard pada catatan lama tidak berlaku lagi.
- **Belum diuji**: browser selain Chrome, perangkat lemah, dan kontras pada gambar latar sebenarnya selain pasangan warna yang dihitung.
- **Untuk skripsi**: Bab III rancangan antarmuka perlu memakai tampilan baru.
