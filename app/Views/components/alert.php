<div class="alert alert-<?= e($jenis) ?>" role="<?= in_array($jenis, ['peringatan', 'galat'], true) ? 'alert' : 'status' ?>">
    <?= ikon(ikonJenis($jenis)) ?>
    <div class="alert-isi">
        <b><?= e($judul) ?></b>
        <span><?= e($pesan) ?></span>
    </div>
    <?= isset($aksi) ? render('components/aksi', $aksi + ['kecil' => true]) : '' ?>
</div>
