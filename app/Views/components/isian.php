<?php
$id = "$awalan-$nama";
$pesan ??= '';
?>
<label class="field"><?= e($label) ?>
    <input class="input" name="<?= e($nama) ?>" value="<?= e($nilai) ?>" maxlength="<?= (int) $maks ?>" autocomplete="off" required
        <?= empty($contoh) ? '' : 'placeholder="' . e($contoh) . '"' ?>
        <?= empty($daftar) ? '' : 'list="' . e($daftar) . '"' ?>
        <?= empty($fokus) ? '' : 'autofocus' ?>
        <?= $pesan ? 'aria-invalid="true" aria-describedby="' . e($id) . '"' : '' ?>>
    <?php if ($pesan): ?>
        <span class="pesan-galat" id="<?= e($id) ?>"><?= ikon('peringatan', 14) ?><?= e($pesan) ?></span>
    <?php endif ?>
</label>
