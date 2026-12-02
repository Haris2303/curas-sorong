<div class="peta-susun">
<h1 class="hanya-pembaca">Peta tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong</h1>
<a class="lewati" href="#daftar-teks">Lewati peta, buka daftar kelurahan</a>
<nav id="filter-kategori" class="chip-baris" aria-label="Filter tingkat kerawanan">
    <button type="button" class="chip" data-kategori="" aria-pressed="true">Semua<span data-chip-jumlah></span></button>
    <?php foreach (['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $kelas => $nama): ?>
        <button type="button" class="chip" data-kategori="<?= e($nama) ?>" aria-pressed="false"><span class="titik titik-<?= $kelas ?>"></span><?= e($nama) ?><span data-chip-jumlah></span></button>
    <?php endforeach ?>
</nav>
<section class="peta-halaman" aria-label="Peta tingkat kerawanan">
    <div id="peta" class="peta" data-sumber="/api/peta" role="region" aria-label="Peta choropleth tingkat kerawanan per kelurahan"></div>
    <p id="peta-status" class="peta-status" role="status" hidden></p>
    <div id="belum-ada-hasil" class="belum-hasil" hidden>
        <div role="status" class="kaca belum-hasil-kartu">
            <?= render('components/empty-state', ['ikon' => 'database', 'judul' => 'Hasil pengelompokan belum tersedia', 'pesan' => 'Pengelola belum menjalankan K-Means, jadi tingkat kerawanan belum dapat ditampilkan. Silakan kembali beberapa saat lagi.']) ?>
        </div>
    </div>
    <div id="legenda" class="kaca legenda">
        <span class="legenda-judul">Tingkat kerawanan</span>
        <div id="legenda-kosong" class="legenda-baris" hidden>
            <span class="titik titik-kosong"></span>
            <span>Belum ada data tingkat kerawanan</span>
        </div>
        <?php foreach (['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $kelas => $nama): ?>
            <div class="legenda-baris">
                <span class="titik titik-<?= $kelas ?>"></span>
                <span class="legenda-nama"><?= e($nama) ?></span>
                <span class="legenda-jumlah" data-jumlah="<?= e($nama) ?>">–</span>
            </div>
        <?php endforeach ?>
        <span class="legenda-catatan">Berdasarkan riwayat kasus <?= e($rentang) ?>, bukan prediksi kejadian.</span>
    </div>
</section>
<aside id="panel-peta" class="panel-peta" aria-label="Detail kelurahan">
    <span class="sheet-pegangan" aria-hidden="true"></span>
    <section class="kartu panel-kartu" id="panel" aria-live="polite">
        <span class="panel-label">Kelurahan terpilih</span>
        <div id="panel-kosong">
            <b class="panel-kosong-judul">Belum ada yang dipilih</b>
            <p class="panel-hint">Cari nama kelurahan atau klik area pada peta untuk melihat tingkat kerawanan dan jumlah kasus per tahun.</p>
        </div>
        <div id="panel-isi" class="panel-isi" hidden>
            <div class="panel-judul">
                <h2 id="panel-nama"></h2>
                <span id="panel-distrik"></span>
            </div>
            <div class="panel-kategori">
                <span id="panel-badge" class="badge"></span>
                <span>Tingkat kerawanan</span>
            </div>
            <div class="panel-kasus">
                <span class="panel-sub">Jumlah kasus CURAS per tahun</span>
                <div id="panel-bar" class="kasus-bar"></div>
                <small id="panel-catatan" class="panel-catatan" hidden></small>
            </div>
        </div>
    </section>
    <section class="kartu panel-kartu" id="daftar-kategori" hidden>
        <div class="daftar-kepala">
            <span id="daftar-titik" class="titik"></span>
            <b id="daftar-judul" class="daftar-judul"></b>
            <span id="daftar-sub" class="daftar-jumlah"></span>
        </div>
        <small class="panel-catatan">Kelurahan lain diredupkan di peta. Jumlah kasus mencakup seluruh tahun data.</small>
        <ol id="daftar-isi" class="daftar-isi"></ol>
    </section>
    <section class="kartu panel-kartu" id="ringkasan">
        <span class="panel-sub" id="ringkasan-judul">Ringkasan kelurahan</span>
        <p class="panel-hint" id="ringkasan-kosong" hidden>Ringkasan muncul setelah hasil pengelompokan tersedia.</p>
        <?php foreach (['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $kelas => $nama): ?>
            <div class="sil-baris kat-baris" data-ringkasan="<?= e($nama) ?>">
                <div>
                    <span class="titik titik-<?= $kelas ?>"></span>
                    <span><?= e($nama) ?></span>
                    <b data-teks-jumlah>–</b>
                </div>
                <?= render('components/bar-isi', ['kategori' => $nama, 'lebar' => 0]) ?>
            </div>
        <?php endforeach ?>
    </section>
    <div class="alert alert-info" id="tentang">
        <?= ikon('info') ?>
        <div class="alert-isi">
            <span>Pengelompokan memakai K-Means dari data kasus Polresta Sorong Kota. Peta menunjukkan riwayat kasus per kelurahan dan tidak memprediksi kejadian.</span>
        </div>
    </div>
</aside>
</div>
<section id="daftar-teks" class="daftar-teks" aria-labelledby="daftar-teks-judul">
    <h2 id="daftar-teks-judul">Daftar kelurahan</h2>
    <div class="tabel-gulir" tabindex="0" role="region" aria-labelledby="daftar-teks-judul">
        <table class="tabel">
            <caption class="hanya-pembaca">Tingkat kerawanan dan jumlah kasus CURAS per kelurahan, urut abjad</caption>
            <thead>
                <tr><th scope="col">Kelurahan</th><th scope="col">Distrik</th><th scope="col">Kategori</th><th scope="col" class="angka">Jumlah kasus</th></tr>
            </thead>
            <tbody>
                <?php foreach ($daftarKelurahan as $kel): ?>
                    <tr>
                        <th scope="row" class="utama"><?= e($kel['nama']) ?></th>
                        <td class="redup"><?= e($kel['distrik']) ?></td>
                        <td><?php if ($kel['kategori']): ?><span class="badge badge-<?= e(strtolower($kel['kategori'])) ?>"><?= e($kel['kategori']) ?></span><?php else: ?>Belum ada hasil<?php endif ?></td>
                        <td class="angka"><?= (int) $kel['kasus'] ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</section>
