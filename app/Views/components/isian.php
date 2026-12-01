<?php
$id = "$awalan-$nama";
$pesan ??= '';
?>
<label class="field"><?= e($label) ?>
    <input class="input" name="<?= e($nama) ?>" value="<?= e($nilai) ?>" maxlength="<?= (int) $maks ?>" autocomplete="off" required
        <?= empty($contoh) ? '' : 'placeholder="' . e($contoh) . '"' ?>
        <?= empty($daftar) ? '' : 'list="' . e($daftar) . '"' ?>
        <?= empty($fokus) ? '' : 'autofocus' ?>
        <?= empty($angka) ? '' : 'inputmode="numeric"' ?>
        <?= $pesan ? 'aria-invalid="true" aria-describedby="' . e($id) . '"' : '' ?>>
    <?= $pesan ? render('components/pesan-galat', compact('id', 'pesan')) : '' ?>
    <?= empty($bantuan) ? '' : '<span class="bantuan">' . e($bantuan) . '</span>' ?>
</label>
