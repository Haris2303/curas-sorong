<div class="pager">
    <span class="pager-info">Menampilkan <?= ($hal - 1) * $perHal + 1 ?>–<?= min($hal * $perHal, $total) ?> dari <?= (int) $total ?> <?= e($satuan) ?></span>
    <nav class="pager-daftar" aria-label="Halaman tabel">
        <?php for ($nomor = 1; $nomor <= ceil($total / $perHal); $nomor++): ?>
            <a href="<?= e($dasar . '?' . http_build_query($kueri + ['hal' => $nomor])) ?>"<?= $nomor === $hal ? ' aria-current="page"' : '' ?>><?= $nomor ?></a>
        <?php endfor ?>
    </nav>
</div>
