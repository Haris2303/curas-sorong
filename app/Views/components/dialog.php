<?php
$gaya ??= 'primer';
$aksi ??= null;
$tampil ??= false;
?>
<dialog class="dialog<?= empty($lebar) ? '' : ' dialog-lebar' ?>" id="<?= e($id) ?>" role="dialog" <?= $tampil ? 'open' : 'aria-modal="true"' ?> aria-labelledby="<?= e($id) ?>-judul" aria-describedby="<?= e($id) ?>-pesan">
    <form class="dialog-isi" method="<?= $aksi ? 'post' : 'dialog' ?>"<?= $aksi ? ' action="' . e($aksi) . '"' : '' ?>>
        <?= $aksi ? csrfInput() : '' ?>
        <?php foreach ($isian ?? [] as $nama => $nilai): ?>
            <input type="hidden" name="<?= e($nama) ?>" value="<?= e((string) $nilai) ?>">
        <?php endforeach ?>
        <div class="dialog-kepala">
            <span class="bulatan bulatan-<?= e($jenis) ?>"><?= ikon(ikonJenis($jenis), 22) ?></span>
            <div class="dialog-teks">
                <h2 id="<?= e($id) ?>-judul"><?= e($judul) ?></h2>
                <p id="<?= e($id) ?>-pesan"><?= e($pesan) ?></p>
            </div>
        </div>
        <?= $badan ?? '' ?>
        <div class="dialog-tombol">
            <?php if ($batal ?? true): ?>
                <button type="button" class="tombol tombol-sekunder" data-dialog-tutup<?= $tampil ? '' : ' autofocus' ?>>Batal</button>
            <?php endif ?>
            <?php if (isset($href)): ?>
                <?= render('components/aksi', compact('label', 'href', 'gaya')) ?>
            <?php else: ?>
                <button class="tombol tombol-<?= e($gaya) ?>" value="ya"><?= e($label) ?></button>
            <?php endif ?>
        </div>
    </form>
</dialog>
