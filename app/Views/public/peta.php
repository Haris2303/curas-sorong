<div class="peta-susun">
<section class="peta-halaman" aria-label="Peta tingkat kerawanan">
    <div id="peta" class="peta" data-sumber="/api/peta" role="region" aria-label="Peta choropleth tingkat kerawanan per kelurahan"></div>
    <p id="peta-status" class="peta-status" role="status" hidden></p>
    <div id="legenda" class="kaca legenda">
        <span class="legenda-judul">Tingkat kerawanan</span>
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
<aside class="panel-peta" aria-label="Detail kelurahan">
    <section class="kartu panel-kartu" id="panel" aria-live="polite">
        <span class="panel-label">Kelurahan terpilih</span>
        <p id="panel-kosong" class="panel-hint">Klik salah satu kelurahan pada peta untuk melihat tingkat kerawanan dan jumlah kasus per tahun.</p>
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
    <section class="kartu panel-kartu" id="ringkasan">
        <span class="panel-sub" id="ringkasan-judul">Ringkasan kelurahan</span>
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
