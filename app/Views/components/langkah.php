<ol class="langkah">
    <?php foreach ($langkah as $i => $nama): ?>
        <li data-keadaan="<?= e($keadaan[$i] ?? 'menunggu') ?>">
            <span class="langkah-tanda"><?= ikon('centang', 16) ?></span>
            <div class="langkah-isi">
                <span class="langkah-nama"><?= e($nama) ?></span>
                <?php if (isset($detail[$i])): ?>
                    <small><?= e($detail[$i]) ?></small>
                <?php endif ?>
            </div>
        </li>
    <?php endforeach ?>
</ol>
