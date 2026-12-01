# Keputusan

- 0.1: Opsi XAMPP memakai VirtualHost port 8080 dengan `FallbackResource`, supaya alamat sama dengan `php -S` tanpa file `.htaccess`.
- 0.2: 41 kelurahan ditulis langsung di `database/seed.sql` (bukan `kelurahan.csv` seperti SPEC bag. 4); nama asli diisi dengan mengubah berkas itu atau lewat halaman Data Wilayah.
- 0.2: Sebaran distrik contoh: A berisi 5 kelurahan, B sampai J masing-masing 4; kode `9171.01` sampai `9171.41` mengikuti format artboard.
- 0.3: Tidak ada artboard 404/500, jadi memakai header publik dan pola keadaan kosong dari artboard `Komponen`.
- 0.3: Variabel lingkungan menimpa `.env`, dipakai tes untuk mengarahkan server uji ke database tes.
- 0.4: `tokens.css` memuat warna `DESIGN.md` ditambah warna tint, border, dan teks pesan yang hanya ada di artboard.
- 0.4: Bayangan mengikuti `DESIGN.md`; artboard memakai nilai sedikit berbeda, diputuskan saat komponennya dibuat.
- 0.4: Font hanya subset latin; karakter di luar itu (misalnya panah kiri) memakai font cadangan.
- 0.4: CSS bawaan Leaflet dikecualikan dari larangan warna literal karena berkas pihak ketiga tidak diubah.
- 1.1: Bila artboard berbeda dari `DESIGN.md`, dipakai artboard: input 44px (bukan 40), baris tabel 52px (48px hanya di dashboard), titik chip 10px (bukan 8).
- 1.1: Hover chip dan tombol bahaya tidak ada di desain, dibuat satu tingkat lebih gelap dari warna dasarnya.
- 1.2: Dialog memakai elemen `<dialog>` bawaan ditambah jebakan Tab; klik latar tidak menutup dialog.
- 1.2: Radius dialog 16px dan bayangannya mengikuti artboard, bukan 12px dan elevasi 3 dari `DESIGN.md`.
- 1.2: Toast sukses dan info tertutup sendiri setelah 6 detik (ditunda bila disorot atau difokus); peringatan dan galat menunggu ditutup.
- 1.3: Sidebar tidak bisa dilipat ke 72px karena tombolnya tidak ada di artboard; di bawah 640px sidebar menjadi menu geser sesuai `DESIGN.md`.
- 1.3: Header ponsel mengikuti artboard `Mobile`: tautan Tentang disembunyikan, sehingga `/tentang` tidak punya tautan di ponsel.
- 1.3: Pil "Data ilustrasi" di artboard tidak dibuat karena aplikasi menampilkan data dari database.
- 1.3: Tombol Keluar mengirim POST ke `/admin/logout`; token CSRF ditambahkan saat autentikasi dibuat.
