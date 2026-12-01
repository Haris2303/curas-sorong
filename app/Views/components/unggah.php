<div class="unggah">
    <?= ikon('lapisan', 24) ?>
    <b><?= e($judul) ?></b>
    <span><?= e($keterangan) ?></span>
    <?php if (isset($nama)): ?>
        <label class="tombol tombol-sekunder tombol-kecil">Pilih berkas<input type="file" name="<?= e($nama) ?>" accept="<?= e($terima) ?>"></label>
        <script type="module" src="/assets/js/unggah.js"></script>
    <?php endif ?>
</div>
