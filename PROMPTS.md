# PROMPTS: urutan perintah ke Claude Code

Prinsip anti-berulang: aturan kerja sudah ada di `CLAUDE.md` (dimuat otomatis tiap sesi), jadi tiap fase cukup satu perintah pendek. Jangan menyalin ulang aturan ke prompt.

## A. Persiapan satu kali (di terminal biasa, bukan di Claude Code)

```
git init
```

Lalu buka `claude` di folder proyek dan jalankan perintah plugin berikut (stack ramping, jangan pasang lebih banyak karena setiap plugin menambah konteks):

| Fungsi | Perintah | Alasan |
|---|---|---|
| Alur plan, TDD, subagent, review | `/plugin install superpowers@claude-plugins-official` | Plugin pengembangan terpopuler, hasil lebih rapi dan sedikit lebih hemat token pada tugas bukan trivial |
| UI sesuai desain | `/plugin install frontend-design@claude-plugins-official` | Skill resmi untuk UI produksi, dipakai Fase 1, 8, 9 |
| Dokumentasi terkini | `/plugin install context7@claude-plugins-official` | Mengurangi API Leaflet/PHP yang dikarang model |
| Hemat token output | cari `caveman` (JuliusBrussee/caveman) lewat `/plugin`, ikuti README repo | Memangkas narasi, kode tetap utuh |
| Hemat token terminal | `rtk` (rtk-ai/rtk), ikuti README lalu `rtk init` | Memadatkan output perintah shell sebelum dibaca model |

Catatan: dua yang terakhir adalah proyek komunitas. Baca README dan kode di repo sebelum memasang, dan cek perintah instalnya di repo karena bisa berubah. Kalau ragu, lewati keduanya, tiga plugin pertama sudah cukup.

Pengaturan sesi: pakai model Sonnet untuk fase rutin (0 sampai 4, 6, 7, 10) dan model yang lebih kuat hanya untuk Fase 5 (mesin K-Means) dan Fase 8 (peta). Ketik `/clear` di awal setiap fase.

## B. Prompt per fase

Ketik tepat satu blok per fase, di sesi bersih (`/clear`). Baris tambahan hanya berisi hal yang BELUM ada di CLAUDE.md.

**Fase 0 (Fondasi)**
```
Kerjakan Fase 0. Buat rencana singkat dulu (maks 10 baris), lalu eksekusi tanpa menunggu persetujuan. Gunakan php -S localhost:8000 -t public sebagai cara menjalankan.
```

**Fase 1 (Komponen UI)**
```
Kerjakan Fase 1. Acuan: design/project/Komponen.dc.html dan DESIGN.md. Buat halaman dev /_komponen untuk membandingkan.
```

**Fase 2 (Autentikasi)**
```
Kerjakan Fase 2. Acuan: Login.dc.html dan LoginGagal.dc.html. Keamanan sesuai SPEC bagian 7.
```

**Fase 3 (Data wilayah)**
```
Kerjakan Fase 3. Acuan: DataWilayah.dc.html. Siapkan contoh GeoJSON 41 poligon (data ilustrasi) di database/ untuk menguji impor.
```

**Fase 4 (Data kasus)**
```
Kerjakan Fase 4. Acuan: KelolaData.dc.html dan KelolaHapus.dc.html.
```

**Fase 5 (Mesin K-Means)** (pakai model kuat)
```
Kerjakan Fase 5 dengan TDD ketat. Pakai Tabel 3.3 sampai 3.8 di docs/proposal.md sebagai tes pencocokan angka (grep tabelnya saja). Jangan sentuh UI di fase ini.
```
Sebelum fase ini, salin file proposal `.md` ke `docs/proposal.md` (satu kali) supaya tes bisa mencocokkan angka perhitungan tangan.

**Fase 6 (Halaman Proses)**
```
Kerjakan Fase 6. Acuan: ProsesSiap, ProsesKonfirmasi, ProsesBerjalan, ProsesBerhasil, ProsesGagal (.dc.html). Uji skenario gagal dengan mengosongkan satu data.
```

**Fase 7 (Hasil dan Dashboard)**
```
Kerjakan Fase 7. Acuan: Hasil.dc.html dan Dashboard.dc.html. Semua angka dari DB, tidak ada angka tetap.
```

**Fase 8 (Peta publik)** (pakai model kuat)
```
Kerjakan Fase 8. Acuan: Main, Pencarian, TidakDitemukan, FilterTinggi, BelumAdaHasil, Tentang, Mobile, MobilePencarian (.dc.html). Uji di lebar 1440 dan 390 dengan browser, bandingkan dengan artboard.
```

**Fase 9 (Kualitas)**
```
Kerjakan Fase 9. Bandingkan setiap halaman nyata dengan artboardnya pada 1440 dan 390, daftar selisih dalam satu tabel, lalu perbaiki semuanya.
```

**Fase 10 (Pengujian skripsi)**
```
Kerjakan Fase 10. Jalankan semua skenario Black Box SPEC bagian 9 di browser dan isi hasil aktualnya jujur di docs/blackbox.md.
```

## C. Prompt pendukung (pakai bila perlu)

Lanjut setelah sesi habis atau konteks penuh:
```
Lanjutkan: cari butir pertama yang belum dicentang di TODO.md dan kerjakan sesuai alur di CLAUDE.md.
```

Satu butir macet atau tes gagal:
```
Debug sistematis: tampilkan akar masalah dulu, perbaiki, tambahkan tes regresi.
```

Tinjauan sebelum menutup fase besar (5, 6, 8):
```
/code-review
```
(jika plugin code-review dipasang) atau: `Tinjau perubahan fase ini terhadap SPEC dan CLAUDE.md, laporkan hanya masalah nyata.`

Cek akhir sebelum sidang:
```
Verifikasi Definisi Selesai di SPEC bagian 10 satu per satu dengan bukti (perintah dan keluaran), tandai yang belum terpenuhi.
```

## D. Kebiasaan hemat token

- `/clear` di awal tiap fase, `/compact` jika satu fase terlalu panjang.
- Satu fase per sesi, jangan gabung fase.
- Jangan minta "baca seluruh proyek". Sebut file atau artboard spesifik.
- Jangan tempel ulang isi CLAUDE.md, SPEC, atau TODO ke prompt.
- Periksa pemakaian dengan `/usage` atau `/cost` sesekali.
