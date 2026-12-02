<div class="tabel-gulir" tabindex="0" role="region" aria-label="Tabel centroid per cluster">
    <table class="tabel">
        <thead>
            <tr><th>Cluster</th><th class="angka">X1</th><th class="angka">X2</th><th class="angka">X3</th><th class="angka">X4</th><th>Kategori</th><th class="angka">Kelurahan</th></tr>
        </thead>
        <tbody>
            <?php foreach ($centroid as $c): ?>
                <tr>
                    <td class="utama">C<?= (int) $c['cluster'] + 1 ?></td>
                    <?php foreach ($c['pusat'] as $nilai): ?>
                        <td class="angka"><?= e(angkaId((float) $nilai)) ?></td>
                    <?php endforeach ?>
                    <td><span class="badge badge-<?= e(strtolower($c['kategori'])) ?>"><?= e($c['kategori']) ?></span></td>
                    <td class="angka"><?= (int) $c['jumlah'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
