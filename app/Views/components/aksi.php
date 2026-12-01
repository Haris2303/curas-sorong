<?php
if (isset($dialog)) {
    $sasaran = 'type="button" data-dialog-buka="' . e($dialog) . '"';
} elseif (isset($panel)) {
    $sasaran = 'type="button" data-panel-buka="' . e($panel) . '"';
}
$tag = isset($sasaran) ? 'button' : 'a';
?>
<<?= $tag ?> class="tombol tombol-<?= e($gaya ?? 'sekunder') ?><?= empty($kecil) ? '' : ' tombol-kecil' ?>" <?= $sasaran ?? 'href="' . e($href) . '"' ?>>
    <?= isset($ikon) ? ikon($ikon, 18) : '' ?>
    <?= e($label) ?>
</<?= $tag ?>>
