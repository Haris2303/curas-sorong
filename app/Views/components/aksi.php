<?php $tag = isset($dialog) ? 'button' : 'a' ?>
<<?= $tag ?> class="tombol tombol-<?= e($gaya ?? 'sekunder') ?><?= empty($kecil) ? '' : ' tombol-kecil' ?>" <?= isset($dialog) ? 'type="button" data-dialog-buka="' . e($dialog) . '"' : 'href="' . e($href) . '"' ?>>
    <?= isset($ikon) ? ikon($ikon, 18) : '' ?>
    <?= e($label) ?>
</<?= $tag ?>>
