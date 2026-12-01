# Sorong Safety Atlas: Atlas Kaca

## Overview
Sistem desain berorientasi peta untuk WebGIS pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong. Peta adalah identitas visual: daratan berwarna kategori di atas laut dengan garis kedalaman. Antarmuka melayang di atasnya sebagai panel kaca (glassmorphism) yang terang dan tetap mudah dibaca. Satu warna biru dipakai untuk aksi dan identitas, sedangkan hijau, kuning, dan merah dicadangkan untuk kategori kerawanan.

Acuan tampilan: `design/v2/atlas-kaca.html` (Login, Peta publik, Dashboard). Artboard `design/project/*.dc.html` tetap menjadi acuan isi, teks, susunan, dan keadaan halaman. Bila gaya keduanya berbeda, dokumen ini dan pratinjau yang menang. Semua nilai ada di `public/assets/css/tokens.css`.

## Colors
- **Primary** (#1747B8): aksi utama, menu aktif, fokus, tautan
- **Primary Hover** (#0F3694)
- **Secondary** (#0B7285): garis grafik Elbow dan titik K terpilih
- **Background** (#FFFFFF)
- **Text Primary** (#0C1726)
- **Text Secondary** (#46536A)
- **Latar aplikasi**: dasar #EAF0F4 dengan dua semburat lembut #C3DCE8 (kiri atas) dan #CBD8F4 (kanan bawah)
- **Laut**: gradien #14405C, #0B2236, #081725; garis kedalaman #4FA3B8, #6CC0CF, #A8E0E6; teks di atas laut #C5D8E5 dan #A9C1D2
- **Map No Data** (#D9DEE7), **Map Outline** (#FFFFFF)
- **Grafik batang pendukung** (#8FA9E6)
- **Success** (#187A4B), **Warning** (#9A6700), **Error** (#C62828). Latar, garis, dan teks pesan: #E8F5EE #BFE3CF #0F5132, #FFF4DB #F2DA9B #5A3A00, #FDECEC #F5C2C2 #7A1A1A #B3261E, info #E8EEFB #C9D6F5 #0F2A6B

### Kategori kerawanan (dicadangkan untuk peta, legenda, dan badge)
- **Rendah** (#5BBE8A), teks badge #0B3D26
- **Sedang** (#F6B73C), teks badge #5A3A00
- **Tinggi** (#C8333A), teks badge #8C1C22
- Badge: latar tint warna kategori, titik kotak 9px berwarna penuh, dan nama kategori. Warna tidak pernah menjadi satu-satunya penanda.

## Glass
- Panel: putih 72%, blur 22px dengan saturasi 1,5, garis putih 75%, bayangan lembut ke bawah.
- Kartu login dan toast: putih 86%. Dialog dan menu geser ponsel: putih 92%.
- Efek kaca hanya untuk panel di atas latar atau peta; tidak ditumpuk berlapis.
- Bila pengguna meminta tanpa transparansi atau browser tidak mendukung blur, panel menjadi putih pejal.
- Kontras teks minimal 4,5:1 diperiksa otomatis oleh `tests/KontrasTest.php`.

## Typography
Roboto untuk seluruh antarmuka, Roboto Mono untuk kode dan parameter. Angka memakai tabular numerals. Judul besar memakai jarak huruf -0,02em.

- **Hero (login)**: 48px/56px, 700
- **Page Title**: 28px/34px, 700
- **Heading**: 24px/32px, 700
- **Panel Title**: 21px/28px, 700
- **KPI Number**: 36px/42px, 700
- **Body**: 14px/20px, 400. **Body Large**: 16px/26px
- **Button dan Label Input**: 14px/20px, 500
- **Table Cell**: 13px/20px. **Metadata dan Label**: 12px/16px

## Shape and Elevation
- Radius: panel 18px, alert dan toast 14px, tombol dan input 11px, badge dan chip 9px, titik kategori 3px.
- Tinggi kontrol: tombol 40px, chip 36px, input dan tombol lebar 46px, baris tabel 54px.
- Bayangan: panel (lembut ke bawah), terangkat (menu aktif), primer (biru di bawah tombol utama), dialog.

## Layout
- Publik: navbar kaca menyatu di tepi atas selebar layar (tidak melayang); peta mengisi sisa layar; filter, legenda, dan panel detail melayang di atas peta.
- Login: layar penuh berlatar laut, peta ilustrasi, judul dan angka ringkasan di kiri, kartu kaca di kanan.
- Admin: sidebar kaca 236px menyatu di tepi kiri setinggi layar dan menempel saat digulir; konten di kanan.
- Breakpoint: ponsel < 640px (sidebar jadi menu geser, panel detail jadi bottom sheet), tablet 640 sampai 959px (login satu kolom).

## Do's and Don'ts
- Do jadikan peta elemen yang dominan.
- Do selalu tampilkan nama kategori bersama warnanya dengan urutan hijau, kuning, merah.
- Do tampilkan hanya data agregat per kelurahan pada halaman publik.
- Do sertakan catatan di legenda bahwa peta berdasarkan riwayat kasus dan bukan prediksi.
- Do tampilkan status proses clustering yang jelas: belum pernah dijalankan, berjalan, berhasil, atau gagal.
- Don't pakai merah, kuning, atau hijau untuk tombol, tautan, atau dekorasi selain kategori dan pesan sistem.
- Don't pakai gradien ungu, hiasan bulatan bercahaya, emoji, atau deretan kartu berikon yang seragam.
- Don't gunakan bahasa yang menakutkan atau menyebut wilayah "berbahaya".
- Don't menampilkan identitas korban, alamat rinci, atau detail kejadian di halaman publik.
- Don't gunakan scrollbar kustom.
