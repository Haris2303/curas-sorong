<div class="kosong">
    <span class="bulatan"><?= ikon($ikon, 22) ?></span>
    <b><?= e($judul) ?></b>
    <span><?= e($pesan) ?></span>
    <?= isset($aksi) ? render('components/aksi', $aksi) : '' ?>
</div>
