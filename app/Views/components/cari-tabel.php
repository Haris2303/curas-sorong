<form class="cari" action="<?= e($aksi) ?>" role="search">
    <?= ikon('cari') ?>
    <input type="search" name="q" value="<?= e($cari) ?>" maxlength="100" placeholder="Cari kelurahan" aria-label="Cari kelurahan">
    <?php foreach ($tetap ?? [] as $nama => $nilai): ?>
        <input type="hidden" name="<?= e($nama) ?>" value="<?= e((string) $nilai) ?>">
    <?php endforeach ?>
</form>
