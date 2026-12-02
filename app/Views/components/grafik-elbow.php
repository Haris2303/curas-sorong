<?php
$titik = $grafik['titik'];
$pertama = $titik[0];
$terakhir = end($titik);
$label = fn (float $nilai) => rtrim(rtrim(angkaId($nilai), '0'), ',');
$terpilih = array_values(array_filter($titik, fn ($t) => $t['k'] === $kTerpilih))[0] ?? null;
?>
<svg class="grafik" viewBox="0 0 520 280" role="img" aria-label="Grafik Elbow: WCSS turun dari <?= e(angkaId($pertama['nilai'], 1)) ?> pada K = <?= (int) $pertama['k'] ?> menjadi <?= e(angkaId($terakhir['nilai'], 1)) ?> pada K = <?= (int) $terakhir['k'] ?>; K terpilih = <?= (int) $kTerpilih ?>">
    <?php foreach ($grafik['tick'] as $tick): ?>
        <line class="garis-tick" x1="48" x2="480" y1="<?= $tick['y'] ?>" y2="<?= $tick['y'] ?>"/>
        <text class="sumbu-nilai" x="40" y="<?= $tick['y'] + 4 ?>"><?= e($label($tick['nilai'])) ?></text>
    <?php endforeach ?>
    <polyline class="elbow-garis" points="<?= e($grafik['garis']) ?>"/>
    <?php foreach ($titik as $t): ?>
        <circle class="titik-elbow" cx="<?= $t['x'] ?>" cy="<?= $t['y'] ?>" r="5"/>
        <text class="sumbu-k" x="<?= $t['x'] ?>" y="244"><?= (int) $t['k'] ?></text>
    <?php endforeach ?>
    <?php if ($terpilih): ?>
        <circle class="elbow-terpilih" cx="<?= $terpilih['x'] ?>" cy="<?= $terpilih['y'] ?>" r="10"/>
        <text class="elbow-label" x="<?= $terpilih['x'] + 26 ?>" y="<?= $terpilih['y'] - 16 ?>">K = <?= (int) $kTerpilih ?></text>
    <?php endif ?>
    <text class="judul-x" x="272" y="272">Jumlah cluster (K)</text>
    <text class="judul-y" x="12" y="30">WCSS</text>
</svg>
