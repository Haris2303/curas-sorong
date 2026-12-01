<a class="merek<?= isset($kelas) ? ' ' . e($kelas) : '' ?>" href="/">
    <span class="merek-ikon"><?= ikon('pin') ?></span>
    <span class="merek-teks">
        <span class="merek-nama">Atlas Kerawanan Sorong</span>
        <?php if (!empty($sub)): ?>
            <span class="merek-sub">Pemetaan CURAS per kelurahan</span>
        <?php endif ?>
    </span>
</a>
