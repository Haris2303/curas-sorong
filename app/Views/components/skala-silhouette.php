<?php
$xRata = round(24 + ($rata + 1) / 2 * 392, 1);
$xNol = 220;
?>
<svg class="grafik skala-sil" viewBox="0 0 440 76" role="img" aria-label="Skala Silhouette dari minus 1 sampai 1, rata-rata <?= e(angkaId($rata)) ?>">
    <rect class="jalur-sil" x="24" y="30" width="392" height="10" rx="5"/>
    <rect class="isi-sil" x="<?= min($xNol, $xRata) ?>" y="30" width="<?= abs($xRata - $xNol) ?>" height="10" rx="5"/>
    <circle class="penanda-sil" cx="<?= $xRata ?>" cy="35" r="9"/>
    <text x="24" y="64">−1</text>
    <text x="220" y="64" text-anchor="middle">0</text>
    <text x="416" y="64" text-anchor="end">1</text>
</svg>
