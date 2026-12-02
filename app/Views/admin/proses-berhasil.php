<?php
$angka = fn (float $nilai, int $desimal) => number_format($nilai, $desimal, ',', '.');
?>
<div class="dua-kolom">
<div class="kolom-utama">
    <div class="kpi-baris">
        <div class="kaca kpi">
            <span class="kpi-label">Cluster</span>
            <span class="kpi-angka"><?= (int) $proses['k'] ?></span>
            <span class="kpi-ket">K-Means++ · seed <?= (int) $proses['seed'] ?></span>
        </div>
        <div class="kaca kpi">
            <span class="kpi-label">Iterasi</span>
            <span class="kpi-angka"><?= (int) $proses['iterasi'] ?></span>
            <span class="kpi-ket"><?= (int) $proses['iterasi'] < KMeans::ITERASI_MAKS ? 'konvergen' : 'batas maksimum' ?></span>
        </div>
        <div class="kaca kpi">
            <span class="kpi-label">Silhouette</span>
            <span class="kpi-angka"><?= e($angka((float) $proses['silhouette'], 2)) ?></span>
            <span class="kpi-ket">rata-rata seluruh kelurahan</span>
        </div>
        <div class="kaca kpi">
            <span class="kpi-label">WCSS</span>
            <span class="kpi-angka"><?= e($angka((float) $proses['wcss'], 1)) ?></span>
            <span class="kpi-ket">jumlah kuadrat jarak ke centroid</span>
        </div>
    </div>
    <section class="kartu" id="centroid">
        <div class="kartu-judul">
            <h2>Centroid akhir</h2>
            <p>Nilai ternormalisasi 0–1. Kategori ditentukan dari urutan centroid.</p>
        </div>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead>
                    <tr><th>Cluster</th><th class="angka">X1</th><th class="angka">X2</th><th class="angka">X3</th><th class="angka">X4</th><th>Kategori</th><th class="angka">Kelurahan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($centroid as $c): ?>
                        <tr>
                            <td class="utama">C<?= (int) $c['cluster'] + 1 ?></td>
                            <?php foreach ($c['pusat'] as $nilai): ?>
                                <td class="angka"><?= e($angka((float) $nilai, 2)) ?></td>
                            <?php endforeach ?>
                            <td><span class="badge badge-<?= e(strtolower($c['kategori'])) ?>"><?= e($c['kategori']) ?></span></td>
                            <td class="angka"><?= (int) $c['jumlah'] ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<aside>
    <section class="kartu">
        <div class="status-proses">
            <span class="badge badge-berhasil">Berhasil</span>
            <b>Selesai</b>
        </div>
        <p><?= e(formatWaktu($proses['mulai'])) ?> · <?= (int) $jumlahKelurahan ?> kelurahan diperbarui.</p>
        <div class="aksi-kartu">
            <?= render('components/aksi', ['label' => 'Lihat hasil dan evaluasi', 'href' => '/admin/hasil', 'gaya' => 'primer']) ?>
            <?= render('components/aksi', ['label' => 'Buka peta publik', 'href' => '/', 'gaya' => 'sekunder']) ?>
        </div>
    </section>
</aside>
</div>
