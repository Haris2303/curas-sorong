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
