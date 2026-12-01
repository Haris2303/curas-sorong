# Sorong Safety Atlas

## Overview
Sistem desain berorientasi peta untuk WebGIS pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong. Peta choropleth adalah elemen visual yang dominan; antarmuka di sekelilingnya datar, tenang, dan efisien agar mata pembaca tertuju pada warna kategori kerawanan. Satu warna primer biru yang tegas dipakai untuk aksi dan identitas, sedangkan warna hijau, kuning, dan merah dicadangkan khusus untuk kategori kerawanan (rendah, sedang, tinggi) sehingga maknanya tidak pernah bercampur dengan warna tombol atau tautan. Gaya mengikuti pendekatan content-first dan grid-driven dari Red Broadcast: permukaan putih bersih, tanpa bayangan berlebihan, tipografi kompak, komponen berbentuk pil, dan spasi berbasis 8px.

## Colors
- **Primary** (#1747B8): Tombol aksi utama (Jalankan K-Means, Masuk, Simpan), tab aktif, fokus input, tautan penting — Harbor Blue
- **Primary Hover** (#0F3694): Hover dan pressed pada elemen primer
- **Primary Tint** (#E8EEFB): Latar item aktif di sidebar, chip terpilih ringan, highlight baris tabel
- **Secondary** (#0B7285): Aksen data pendukung seperti garis grafik Elbow dan titik K terpilih — Teal Signal
- **Neutral** (#5B6475): Teks sekunder, metadata, ikon — Slate 600
- **Background** (#FFFFFF): Latar utama mode terang
- **Surface** (#F3F5F9): Latar sidebar, chip bar, kartu ringkasan, input — Slate 50
- **Text Primary** (#101828): Judul, nama kelurahan, isi utama — Near Black
- **Text Secondary** (#5B6475): Keterangan, tanggal, satuan
- **Border** (#E3E7EE): Pemisah, kontur kartu, garis tabel — Slate 200
- **Map No Data** (#D9DEE7): Poligon tanpa hasil clustering atau belum diproses
- **Map Outline** (#FFFFFF): Garis batas antar kelurahan pada peta (1px)
- **Success** (#187A4B): Proses berhasil, login berhasil
- **Warning** (#9A6700): Data belum memenuhi syarat, peringatan sebelum menjalankan clustering
- **Error** (#C62828): Gagal login, nilai tidak valid, proses clustering gagal

### Kategori kerawanan (dicadangkan untuk peta, legenda, dan badge)
- **Rendah** (#5BBE8A): Fill peta dan badge. Teks pada badge #0B3D26
- **Sedang** (#F6B73C): Fill peta dan badge. Teks pada badge #5A3A00
- **Tinggi** (#C8333A): Fill peta dan badge. Teks pada badge #FFFFFF
- Urutan kecerahan sengaja turun dari hijau (terang) ke merah (gelap) agar tetap terbaca oleh pengguna dengan buta warna merah-hijau. Warna tidak pernah menjadi satu-satunya penanda: selalu sertakan teks "Rendah", "Sedang", atau "Tinggi".

## Typography
- **Display Font**: Roboto — Google Fonts
- **Body Font**: Roboto — Google Fonts
- **Code Font**: Roboto Mono — Google Fonts

Roboto dipakai di seluruh antarmuka karena netral, terbaca jelas pada ukuran kecil, dan mendukung bahasa Indonesia dengan baik. Angka pada tabel dan kartu memakai tabular numerals agar sejajar. Teks UI kompak (12–14px) agar ruang terbesar diberikan untuk peta.

- **Page Title**: Roboto 24px/32px, weight 700
- **Section Title**: Roboto 18px/26px, weight 500
- **KPI Number**: Roboto 28px/36px, weight 700, tabular-nums
- **Panel Title (nama kelurahan)**: Roboto 20px/28px, weight 700
- **Body**: Roboto 14px/20px, weight 400
- **Body Small**: Roboto 12px/18px, weight 400
- **Metadata**: Roboto 12px/16px, weight 400, warna Text Secondary
- **Label**: Roboto 12px/16px, weight 500, tracking 0.02em
- **Button Text**: Roboto 14px/20px, weight 500
- **Table Cell**: Roboto 13px/20px, weight 400, tabular-nums
- **Code / Parameter**: Roboto Mono 13px/20px, weight 400 (seed, K, nilai Silhouette)

## Elevation
Datar secara default. Level 0: tanpa bayangan, dipisahkan oleh border 1px (kartu, tabel, panel). Level 1: 0 1px 2px rgba(16,24,40,0.08) — header saat scroll, kontrol zoom peta. Level 2: 0 4px 24px rgba(16,24,40,0.12) — dropdown pencarian, popup kelurahan, menu. Level 3: 0 8px 40px rgba(16,24,40,0.2) — dialog konfirmasi (misalnya konfirmasi hapus data atau jalankan ulang clustering). Peta sendiri tidak diberi bayangan; ia mengisi area konten secara penuh.

## Components
- **Buttons**: Primary berisi #1747B8, teks putih, tinggi 40px, padding horizontal 20px, radius 9999px, Roboto 14px weight 500, hover #0F3694. Secondary: border 1px #E3E7EE, teks #101828, radius 9999px. Tombol destruktif (hapus) berisi #C62828 hanya di dalam dialog konfirmasi. Tombol ikon: lingkaran 40px, transparan, hover #F3F5F9. Tombol "Jalankan K-Means" memakai ikon putar/play dan menampilkan status berjalan, berhasil, atau gagal.
- **Top Navigation (publik)**: Tinggi 64px, putih, garis bawah 1px #E3E7EE. Kiri: logo dan nama sistem. Tengah: kolom pencarian kelurahan. Kanan: tautan "Tentang" dan tombol "Masuk Admin" (secondary).
- **Search**: Tinggi 44px, latar #F3F5F9, radius 9999px, ikon kaca pembesar di kiri, fokus: border 1px #1747B8. Dropdown saran (Level 2) memuat nama kelurahan beserta badge kategorinya. Bila tidak ada hasil: "Wilayah tidak ditemukan".
- **Chips (filter kategori)**: Pil 9999px, latar #F3F5F9, teks #101828, Roboto 14px weight 500, padding 8px/12px. Pilihan: Semua, Tinggi, Sedang, Rendah. Terpilih: latar #101828, teks putih. Chip kategori memuat titik warna 8px di kiri.
- **Map (choropleth)**: Poligon 41 kelurahan diisi warna kategori, garis batas 1px putih. Hover: garis batas #101828 2px dan sorot ringan. Terpilih: garis batas #1747B8 2.5px. Poligon tanpa data memakai #D9DEE7. Kontrol zoom di kanan atas (Level 1). Basemap netral dan terang agar warna kategori menonjol.
- **Legend**: Kartu putih di pojok kiri bawah peta, border 1px, radius 12px, padding 12px. Tiga baris: kotak warna 14px, nama kategori, jumlah kelurahan. Di bawahnya satu baris catatan kecil: "Berdasarkan riwayat kasus, bukan prediksi kejadian."
- **Detail Panel (kelurahan)**: Panel kanan 360px (bottom sheet di ponsel). Isi: nama kelurahan, badge kategori, distrik, rekap kasus per tahun (2023, 2024, 2025, 2026 hasil annualisasi) dalam grafik batang kecil, dan jumlah total. Tidak memuat identitas korban atau rincian kejadian.
- **Category Badge**: Pil tinggi 24px, padding 4px/10px, Roboto 12px weight 500, dengan warna latar dan teks sesuai kategori kerawanan di atas.
- **KPI Card**: Latar #F3F5F9, tanpa border, radius 12px, padding 16px. Label kecil di atas, angka besar, keterangan metadata di bawah. Contoh: Jumlah kelurahan, Kasus tercatat, Nilai Silhouette, Proses terakhir.
- **Charts (dashboard)**: Grafik Elbow berupa garis #0B7285 dengan titik; titik K=3 ditandai lingkaran #1747B8 beserta label. Grafik batang kasus per tahun memakai #1747B8. Sumbu dan grid #E3E7EE. Tanpa bayangan dan gradien.
- **Sidebar (admin)**: Lebar 240px, latar putih, border kanan 1px #E3E7EE, dapat dilipat ke 72px. Item 40px dengan ikon. Item aktif: latar #E8EEFB, teks #1747B8, weight 700. Menu: Dashboard, Data Kasus CURAS, Data Wilayah, Proses K-Means, Hasil dan Evaluasi, Keluar.
- **Tables**: Header latar #F3F5F9, teks Label. Baris 48px, pemisah 1px #E3E7EE, hover #F8F9FC. Angka rata kanan. Aksi baris (ubah, hapus) sebagai tombol ikon. Paginasi di bawah, pencarian dan filter tahun di atas.
- **Inputs & Forms**: Tinggi 40px, latar putih, border 1px #E3E7EE, radius 8px, padding horizontal 12px. Fokus: border 2px #1747B8. Error: border #C62828 dengan pesan 12px di bawah. Label di atas input.
- **Dialogs**: Radius 12px, Level 3, lebar 440px. Tombol aksi di kanan bawah. Dialog hapus menyebut nama data yang dihapus.
- **Toast / Status Banner**: Radius 8px, ikon + teks, warna Success/Warning/Error dengan latar tint 10%.
- **Login Card**: Kartu 400px di tengah, border 1px, radius 12px, padding 32px, dua input dan satu tombol primer penuh lebar. Pesan gagal login muncul sebagai banner Error di atas form.
- **Tooltips**: Latar #101828, teks putih, radius 4px, padding 4px/8px, Roboto 12px, delay 500ms.

## Spacing
- Base unit: 8px
- Scale: 4px, 8px, 12px, 16px, 24px, 32px, 48px, 64px
- Component padding: 12px standar, 16px kartu dan sidebar, 24px antar-section
- Section spacing: 24px antar bagian utama
- Halaman publik: peta mengisi tinggi layar di bawah top bar (100vh − 64px); panel dan legenda melayang 16px dari tepi.
- Dashboard admin: konten maksimal 1440px, grid 12 kolom, jarak antar kartu 16px.
- Breakpoint: ponsel < 640px (detail panel jadi bottom sheet, sidebar jadi drawer), tablet 640–1024px, desktop > 1024px.

## Border Radius
- 4px: Tooltip, badge kecil
- 8px: Input, toast, menu dropdown
- 12px: Kartu, panel, legenda, dialog
- 9999px: Tombol, chip, pencarian, badge kategori, avatar

## Do's and Don'ts
- Do jadikan peta elemen yang dominan; antarmuka lain bersifat pendukung.
- Do selalu tampilkan nama kategori bersama warnanya, dan jaga urutan hijau, kuning, merah secara konsisten di peta, legenda, badge, dan tabel.
- Do tampilkan hanya data agregat per kelurahan pada halaman publik.
- Do sertakan catatan di legenda bahwa peta berdasarkan riwayat kasus dan bukan prediksi.
- Do tampilkan status proses clustering yang jelas: belum pernah dijalankan, berjalan, berhasil (waktu dan Silhouette), atau gagal (hasil sebelumnya tetap dipakai).
- Don't pakai merah, kuning, atau hijau untuk tombol, tautan, atau dekorasi; ketiganya hanya untuk kategori kerawanan (dan Error/Warning/Success pada pesan sistem, dengan ikon dan teks).
- Don't gunakan bahasa yang menakutkan atau menyebut wilayah "berbahaya"; gunakan "tingkat kerawanan rendah, sedang, tinggi".
- Don't tambahkan bayangan atau border tebal pada kartu; pisahkan dengan border 1px atau jarak.
- Don't menampilkan identitas korban, alamat rinci, atau detail kejadian di halaman publik.
- Don't gunakan scrollbar kustom; andalkan scroll bawaan browser.
