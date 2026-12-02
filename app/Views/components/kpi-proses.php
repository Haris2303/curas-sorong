<?php
$semua = [
    'k' => ['Cluster', (string) (int) $proses['k'], 'K-Means++ · seed ' . (int) $proses['seed']],
    'iterasi' => ['Iterasi', (string) (int) $proses['iterasi'], (int) $proses['iterasi'] < KMeans::ITERASI_MAKS ? 'konvergen' : 'batas maksimum'],
    'silhouette' => ['Silhouette', angkaId((float) $proses['silhouette']), 'rata-rata seluruh kelurahan'],
    'wcss' => ['WCSS', angkaId((float) $proses['wcss'], 1), 'jumlah kuadrat jarak ke centroid'],
];
?>
<div class="kpi-baris">
    <?php foreach ($urutan as $kunci): ?>
        <div class="kaca kpi">
            <span class="kpi-label"><?= e($semua[$kunci][0]) ?></span>
            <span class="kpi-angka"><?= e($semua[$kunci][1]) ?></span>
            <span class="kpi-ket"><?= e($semua[$kunci][2]) ?></span>
        </div>
    <?php endforeach ?>
</div>
