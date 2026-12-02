<?php
$namaStatus = ['berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'berjalan' => 'Berjalan'];
$kelasStatus = ['berhasil' => 'berhasil', 'gagal' => 'gagal', 'berjalan' => 'info'];
?>
<section class="kartu" id="riwayat" data-sembunyi-saat-jalan>
    <div class="kartu-judul">
        <h2>Riwayat proses</h2>
    </div>
    <?php if ($riwayat): ?>
        <div class="tabel-gulir" tabindex="0" role="region" aria-label="Riwayat proses K-Means">
            <table class="tabel">
                <thead>
                    <tr><th>Waktu</th><th class="angka">K</th><th class="angka">Silhouette</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $proses): ?>
                        <tr>
                            <td class="utama"><?= e(formatWaktu($proses['mulai'])) ?></td>
                            <td class="angka"><?= (int) $proses['k'] ?></td>
                            <td class="angka"><?= $proses['silhouette'] === null ? '–' : e(angkaId((float) $proses['silhouette'])) ?></td>
                            <td><span class="badge badge-<?= e($kelasStatus[$proses['status']]) ?>"><?= e($namaStatus[$proses['status']]) ?></span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <?= render('components/empty-state', [
            'ikon' => 'putar',
            'judul' => 'Belum ada proses',
            'pesan' => 'Riwayat akan tampil setelah K-Means dijalankan.',
        ]) ?>
    <?php endif ?>
</section>
