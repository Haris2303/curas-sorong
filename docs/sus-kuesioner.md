# Kuesioner SUS dan Lembar Hitung Skor

System Usability Scale (SUS) untuk WebGIS Pemetaan Tingkat Kerawanan Begal (CURAS) per Kelurahan Kota Sorong. Rumus mengikuti `docs/proposal.md` bagian 2.4.11 (Brooke, 1996).

## 1. Petunjuk untuk responden

Coba aplikasi terlebih dahulu: buka peta, cari atau pilih satu kelurahan, lihat tingkat kerawanan dan jumlah kasus per tahun. Setelah itu beri nilai pada setiap pernyataan dengan skala 1 sampai 5. Tidak ada jawaban benar atau salah. Tidak perlu menulis nama; cukup kode responden (R01, R02, dan seterusnya).

Skala: **1** = Sangat tidak setuju, **2** = Tidak setuju, **3** = Netral, **4** = Setuju, **5** = Sangat setuju.

## 2. Pernyataan

| No | Pernyataan | 1 | 2 | 3 | 4 | 5 |
|---|---|---|---|---|---|---|
| 1 | Saya merasa akan sering menggunakan aplikasi peta kerawanan ini. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 2 | Saya merasa aplikasi ini terlalu rumit padahal sebenarnya bisa lebih sederhana. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 3 | Saya merasa aplikasi ini mudah digunakan. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 4 | Saya merasa perlu bantuan orang yang paham teknis untuk dapat menggunakan aplikasi ini. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 5 | Saya merasa fitur-fitur pada aplikasi ini (peta, pencarian, filter, panel kelurahan) terintegrasi dengan baik. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6 | Saya merasa ada terlalu banyak hal yang tidak konsisten pada aplikasi ini. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 7 | Saya membayangkan kebanyakan orang akan cepat belajar menggunakan aplikasi ini. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 8 | Saya merasa aplikasi ini sangat membingungkan untuk digunakan. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 9 | Saya merasa sangat percaya diri saat menggunakan aplikasi ini. | ☐ | ☐ | ☐ | ☐ | ☐ |
| 10 | Saya perlu belajar banyak hal terlebih dahulu sebelum dapat menggunakan aplikasi ini dengan baik. | ☐ | ☐ | ☐ | ☐ | ☐ |

Pernyataan ganjil bersifat positif, pernyataan genap bersifat negatif. Urutan dan isi sebaiknya tidak diubah agar skor tetap sah.

Data responden (opsional, tanpa identitas): kode responden, peran (masyarakat, petugas Polresta, admin), perangkat (komputer atau ponsel).

## 3. Rumus

Jawaban responden pada pernyataan ke-j ditulis x<sub>j</sub> (1 sampai 5). Skor yang disesuaikan c<sub>j</sub>:

- Pernyataan ganjil (1, 3, 5, 7, 9): c<sub>j</sub> = x<sub>j</sub> − 1
- Pernyataan genap (2, 4, 6, 8, 10): c<sub>j</sub> = 5 − x<sub>j</sub>

Skor SUS satu responden, rentang 0 sampai 100:

**SUS<sub>i</sub> = 2,5 × (c<sub>1</sub> + c<sub>2</sub> + … + c<sub>10</sub>)**

Skor rata-rata dari n responden:

**SUS = (SUS<sub>1</sub> + SUS<sub>2</sub> + … + SUS<sub>n</sub>) / n**

## 4. Tafsir skor (Tabel 2.5 proposal)

| Skor SUS | Grade | Acceptability Range |
|---|---|---|
| 0–49 | F | Not Acceptable |
| 50–59 | F | Marginal |
| 60–69 | D | Marginal |
| 70–79 | C | Acceptable |
| 80–89 | B | Acceptable |
| 90–100 | A | Acceptable |

Skor rata-rata dibulatkan ke bilangan bulat terdekat sebelum dicocokkan dengan tabel, supaya nilai seperti 69,6 tidak jatuh di celah antar baris.

## 5. Lembar hitung

Satu baris per responden. Kolom x1 sampai x10 diisi dari kuesioner, kolom c1 sampai c10 dan skor dihitung.

| Resp | x1 | x2 | x3 | x4 | x5 | x6 | x7 | x8 | x9 | x10 | c1 | c2 | c3 | c4 | c5 | c6 | c7 | c8 | c9 | c10 | Σc | Skor |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| R01 | | | | | | | | | | | | | | | | | | | | | | |
| R02 | | | | | | | | | | | | | | | | | | | | | | |
| R03 | | | | | | | | | | | | | | | | | | | | | | |
| … | | | | | | | | | | | | | | | | | | | | | | |
| | | | | | | | | | | | | | | | | | | | | | **Rata-rata** | |

Rumus Excel atau Google Sheets (jawaban R01 di B2:K2, hasil penyesuaian di L2:U2):

- Ganjil, kolom L, N, P, R, T: `=B2-1` (geser ke kolom pasangannya: `D2-1`, `F2-1`, `H2-1`, `J2-1`)
- Genap, kolom M, O, Q, S, U: `=5-C2` (geser: `5-E2`, `5-G2`, `5-I2`, `5-K2`)
- Σc di V2: `=SUM(L2:U2)`
- Skor di W2: `=V2*2,5` (pakai `2.5` bila pemisah desimal titik)
- Rata-rata di W(n+2): `=AVERAGE(W2:W(n+1))`

Tiap sel c mengacu ke jawaban di sebelah kirinya: L←B, M←C, N←D, O←E, P←F, Q←G, R←H, S←I, T←J, U←K.

## 6. Contoh hitung (data rekaan untuk latihan, bukan hasil pengujian)

Tiga responden fiktif.

| Resp | x1 | x2 | x3 | x4 | x5 | x6 | x7 | x8 | x9 | x10 |
|---|---|---|---|---|---|---|---|---|---|---|
| R01 | 4 | 2 | 5 | 1 | 4 | 2 | 5 | 2 | 4 | 1 |
| R02 | 3 | 3 | 4 | 2 | 3 | 3 | 4 | 3 | 3 | 2 |
| R03 | 5 | 1 | 5 | 2 | 4 | 1 | 4 | 2 | 5 | 1 |

Skor yang disesuaikan, jumlah, dan skor SUS:

| Resp | c1 | c2 | c3 | c4 | c5 | c6 | c7 | c8 | c9 | c10 | Σc | Skor |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| R01 | 3 | 3 | 4 | 4 | 3 | 3 | 4 | 3 | 3 | 4 | 34 | 85,0 |
| R02 | 2 | 2 | 3 | 3 | 2 | 2 | 3 | 2 | 2 | 3 | 24 | 60,0 |
| R03 | 4 | 4 | 4 | 3 | 3 | 4 | 3 | 3 | 4 | 4 | 36 | 90,0 |

Langkah R01: ganjil (x1 4, x3 5, x5 4, x7 5, x9 4) menjadi 3, 4, 3, 4, 3 berjumlah 17. Genap (x2 2, x4 1, x6 2, x8 2, x10 1) menjadi 3, 4, 3, 3, 4 berjumlah 17. Σc = 34, skor = 34 × 2,5 = 85,0.

Rata-rata = (85,0 + 60,0 + 90,0) / 3 = 78,3. Dibulatkan 78, masuk baris 70–79: **Grade C, Acceptable**.

Catatan: skor R02 (60,0) jatuh di baris 60–69 (Grade D, Marginal) dan R03 (90,0) di baris 90–100 (Grade A, Acceptable). Tafsir dibuat dari rata-rata seluruh responden, bukan per orang.
