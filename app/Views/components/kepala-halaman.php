<div class="kepala-halaman">
    <div class="kepala-teks">
        <h1><?= e($judul) ?></h1>
        <?php if ($keterangan): ?>
            <p><?= e($keterangan) ?></p>
        <?php endif ?>
    </div>
    <?= $aksi ? render('components/aksi', $aksi) : '' ?>
</div>
