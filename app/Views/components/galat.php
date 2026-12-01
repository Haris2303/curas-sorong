<section class="kartu galat">
    <span class="bulatan<?= $kode === 404 ? '' : ' bulatan-galat' ?>"><?= ikon($kode === 404 ? 'cari' : 'peringatan', 22) ?></span>
    <span class="galat-kode">Galat <?= (int) $kode ?></span>
    <h1><?= e($judul) ?></h1>
    <p><?= e($pesan) ?></p>
    <?= render('components/aksi', ['label' => 'Kembali ke peta', 'href' => '/', 'gaya' => 'primer']) ?>
</section>
