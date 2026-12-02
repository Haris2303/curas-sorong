<?php
$dialog = [
    ['id' => 'contoh-hapus', 'jenis' => 'galat', 'judul' => 'Hapus data kasus ini?', 'pesan' => 'Data kasus Kelurahan Contoh 17 tahun 2024 akan dihapus permanen.', 'label' => 'Hapus data', 'gaya' => 'bahaya'],
    ['id' => 'contoh-jalankan', 'jenis' => 'info', 'judul' => 'Jalankan K-Means sekarang?', 'pesan' => 'Hasil baru akan menggantikan hasil sebelumnya dan tampil di peta publik.', 'label' => 'Jalankan'],
    ['id' => 'contoh-keluar', 'jenis' => 'peringatan', 'judul' => 'Keluar dari akun admin?', 'pesan' => 'Perubahan yang belum disimpan akan hilang.', 'label' => 'Keluar'],
    ['id' => 'contoh-sesi', 'jenis' => 'peringatan', 'judul' => 'Sesi Anda berakhir', 'pesan' => 'Demi keamanan, Anda otomatis keluar setelah 30 menit tidak aktif. Masuk kembali untuk melanjutkan.', 'label' => 'Masuk lagi', 'href' => '/admin/login', 'batal' => false],
    ['id' => 'contoh-wilayah', 'jenis' => 'info', 'judul' => 'Tambah wilayah', 'pesan' => 'Isi data kelurahan dan unggah batas wilayahnya.', 'label' => 'Simpan', 'lebar' => true,
        'badan' => '<label class="field">Nama kelurahan<input class="input" placeholder="Contoh: Kelurahan Contoh 42"></label>'
            . '<label class="field">Distrik<input class="input" value="Distrik Contoh A"></label>'
            . render('components/unggah', ['judul' => 'Seret berkas GeoJSON ke sini', 'keterangan' => 'atau pilih berkas, maksimal 10 MB'])],
];
$alert = [
    ['jenis' => 'info', 'judul' => 'Data 2026 masih berjalan', 'pesan' => 'Nilai X4 dihitung dengan annualisasi dari 10 bulan data.'],
    ['jenis' => 'sukses', 'judul' => 'Data berhasil disimpan', 'pesan' => 'Rekap Kelurahan Contoh 17 tahun 2026 telah diperbarui.'],
    ['jenis' => 'peringatan', 'judul' => 'Prasyarat belum terpenuhi', 'pesan' => '2 kelurahan belum memiliki batas wilayah. Lengkapi sebelum menjalankan K-Means.',
        'aksi' => ['label' => 'Buka Data Wilayah', 'href' => '/admin/wilayah']],
    ['jenis' => 'galat', 'judul' => 'Gagal menyimpan data', 'pesan' => 'Jumlah kasus tidak boleh negatif. Perbaiki isian yang ditandai lalu simpan kembali.'],
];
$toast = [
    ['jenis' => 'sukses', 'judul' => 'Data kasus dihapus', 'pesan' => 'Kelurahan Contoh 17 · 2024'],
    ['jenis' => 'sukses', 'judul' => 'Perubahan disimpan', 'pesan' => 'Rekap tahun 2026 diperbarui.'],
    ['jenis' => 'galat', 'judul' => 'Gagal menyimpan', 'pesan' => 'Periksa koneksi lalu coba lagi.'],
    ['jenis' => 'info', 'judul' => 'Peta diperbarui', 'pesan' => 'Hasil K-Means terbaru aktif.'],
];
$badge = [
    'tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah',
    'berhasil' => 'Berhasil', 'peringatan' => 'Perlu dilengkapi', 'gagal' => 'Gagal', 'info' => 'Berjalan',
];
?>
<div class="contoh">
    <div class="contoh-kepala">
        <h1>Komponen: dialog, peringatan, dan status</h1>
        <span class="contoh-pil"><?= ikon('info', 14) ?>Data ilustrasi</span>
    </div>

    <section class="contoh-bagian">
        <div>
            <h2>Dialog konfirmasi</h2>
            <p>Satu aksi utama per dialog. Aksi merusak memakai tombol merah.</p>
        </div>
        <div class="contoh-baris" inert>
            <?php foreach ($dialog as $data): ?>
                <div class="contoh-panggung"><?= render('components/dialog', $data + ['tampil' => true]) ?></div>
            <?php endforeach ?>
        </div>
    </section>

    <section class="contoh-bagian">
        <div>
            <h2>Peringatan inline</h2>
            <p>Muncul di dalam halaman, dekat konteksnya.</p>
        </div>
        <div class="contoh-tumpuk">
            <?php foreach ($alert as $data): ?>
                <?= render('components/alert', $data) ?>
            <?php endforeach ?>
        </div>
    </section>

    <section class="contoh-bagian">
        <div>
            <h2>Toast</h2>
            <p>Umpan balik singkat setelah aksi, tampil di kanan bawah.</p>
        </div>
        <div class="contoh-baris">
            <?php foreach ($toast as $data): ?>
                <?= render('components/toast', $data + ['tetap' => true]) ?>
            <?php endforeach ?>
        </div>
    </section>

    <section class="contoh-bagian">
        <div>
            <h2>Keadaan kosong dan memuat</h2>
            <p>Selalu beri arahan langkah berikutnya.</p>
        </div>
        <div class="contoh-baris">
            <section class="kartu contoh-kolom">
                <?= render('components/empty-state', ['ikon' => 'database', 'judul' => 'Belum ada data kasus', 'pesan' => 'Tambahkan data kasus pertama untuk mulai analisis.',
                    'aksi' => ['label' => 'Tambah data', 'href' => '/admin/kasus', 'gaya' => 'primer', 'ikon' => 'tambah']]) ?>
            </section>
            <section class="kartu contoh-kolom">
                <?= render('components/skeleton') ?>
            </section>
            <section class="kartu contoh-kolom">
                <?= render('components/empty-state', ['ikon' => 'cari', 'judul' => 'Tidak ada hasil', 'pesan' => 'Coba kata kunci lain atau hapus filter.',
                    'aksi' => ['label' => 'Atur ulang filter', 'href' => '/_komponen']]) ?>
            </section>
        </div>
    </section>

    <section class="contoh-bagian">
        <div>
            <h2>Tombol, lencana, dan status</h2>
            <p>Warna merah, kuning, hijau dicadangkan untuk kategori dan status.</p>
        </div>
        <div class="contoh-baris">
            <button type="button" class="tombol tombol-primer">Utama</button>
            <button type="button" class="tombol tombol-sekunder">Sekunder</button>
            <button type="button" class="tombol tombol-bahaya">Hapus</button>
            <button type="button" class="tombol tombol-primer" disabled>Nonaktif</button>
            <?php foreach ($badge as $jenis => $label): ?>
                <span class="badge badge-<?= e($jenis) ?>"><?= e($label) ?></span>
            <?php endforeach ?>
        </div>
    </section>

    <section class="contoh-bagian">
        <div>
            <h2>Komponen lain</h2>
            <p>Dipakai di halaman lain, tidak ada di artboard Komponen.</p>
        </div>
        <div class="contoh-baris">
            <button type="button" class="tombol tombol-sekunder tombol-kecil">Tombol kecil</button>
            <button type="button" class="tombol-ikon" aria-label="Ubah data"><?= ikon('ubah', 18) ?></button>
            <button type="button" class="tombol-ikon" aria-label="Hapus data"><?= ikon('hapus', 18) ?></button>
        </div>
        <button type="button" class="tombol tombol-primer tombol-lebar">Tombol lebar</button>
        <div class="chip-grup">
            <button type="button" class="chip" aria-pressed="true">Semua · 41</button>
            <button type="button" class="chip" aria-pressed="false"><span class="titik titik-tinggi"></span>Tinggi · 8</button>
            <button type="button" class="chip" aria-pressed="false"><span class="titik titik-sedang"></span>Sedang · 14</button>
            <button type="button" class="chip" aria-pressed="false"><span class="titik titik-rendah"></span>Rendah · 19</button>
            <button type="button" class="chip" disabled>Nonaktif</button>
        </div>
        <div class="contoh-baris contoh-isian">
            <label class="field">Nama kelurahan<input class="input" placeholder="Contoh: Kelurahan Contoh 42"></label>
            <label class="field">Jumlah kasus
                <input class="input" value="-2" aria-invalid="true" aria-describedby="contoh-galat">
                <span class="pesan-galat" id="contoh-galat"><?= ikon('peringatan', 14) ?>Jumlah kasus tidak boleh negatif</span>
            </label>
            <label class="field">Bulan data<input class="input" value="10"><span class="bantuan">Dipakai untuk annualisasi variabel X4.</span></label>
            <label class="field">Seed<input class="input" value="42" readonly></label>
        </div>
        <div class="contoh-baris">
            <div class="kpi contoh-kolom">
                <span class="kpi-label">Kelurahan dianalisis</span>
                <span class="kpi-angka">41</span>
                <span class="kpi-ket">10 distrik</span>
            </div>
        </div>
        <div class="kartu kartu-tabel">
            <div class="kartu-kepala">
                <label class="cari"><?= ikon('cari') ?><input placeholder="Cari kelurahan" aria-label="Cari kelurahan di tabel contoh"></label>
            </div>
            <div class="tabel-gulir" tabindex="0" role="region" aria-label="Contoh tabel">
                <table class="tabel">
                    <thead>
                        <tr><th>Kelurahan</th><th>Distrik</th><th class="angka">2023</th><th>Kode</th><th>Geometri</th><th class="angka">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ([['17', 'B', 4, true], ['08', 'A', 3, false]] as [$nomor, $distrik, $kasus, $lengkap]): ?>
                            <tr<?= $lengkap ? ' class="terpilih"' : '' ?>>
                                <td class="utama">Kelurahan Contoh <?= e($nomor) ?></td>
                                <td class="redup">Distrik Contoh <?= e($distrik) ?></td>
                                <td class="angka"><?= (int) $kasus ?></td>
                                <td class="kode">9171.<?= e($nomor) ?></td>
                                <td><span class="badge badge-<?= $lengkap ? 'berhasil">Lengkap' : 'peringatan">Belum ada batas' ?></span></td>
                                <td class="angka">
                                    <span class="tabel-aksi">
                                        <button type="button" class="tombol-ikon" aria-label="Ubah data"><?= ikon('ubah', 18) ?></button>
                                        <button type="button" class="tombol-ikon" aria-label="Hapus data"><?= ikon('hapus', 18) ?></button>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="pager">
                <span class="pager-info">Menampilkan 1–8 dari 41 kelurahan</span>
                <nav class="pager-daftar" aria-label="Halaman tabel contoh">
                    <a href="/_komponen" aria-current="page">1</a>
                    <a href="/_komponen">2</a>
                    <a href="/_komponen">3</a>
                </nav>
            </div>
        </div>
    </section>
</div>
