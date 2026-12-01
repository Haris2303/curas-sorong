<a class="tombol tombol-<?= e($gaya ?? 'sekunder') ?><?= empty($kecil) ? '' : ' tombol-kecil' ?>" href="<?= e($href) ?>">
    <?= isset($ikon) ? ikon($ikon, 18) : '' ?>
    <?= e($label) ?>
</a>
