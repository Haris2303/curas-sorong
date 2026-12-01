<div class="kepala-halaman">
    <div class="kepala-teks">
        <h1><?= e($judul) ?></h1>
        <?php if ($keterangan): ?>
            <p><?= e($keterangan) ?></p>
        <?php endif ?>
    </div>
    <?php foreach (isset($aksi['label']) ? [$aksi] : ($aksi ?? []) as $satu): ?>
        <?= render('components/aksi', $satu) ?>
    <?php endforeach ?>
</div>
