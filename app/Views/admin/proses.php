<?php
$ikonStatus = ['ok' => 'centang', 'peringatan' => 'peringatan', 'galat' => 'peringatan'];
$namaStatus = ['berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'berjalan' => 'Berjalan'];
$kelasStatus = ['berhasil' => 'berhasil', 'gagal' => 'gagal', 'berjalan' => 'info'];
?>
<div class="dua-kolom">
<div class="kolom-utama">
    <section class="kartu" id="prasyarat">
        <div class="kartu-judul">
            <h2>Prasyarat data</h2>
            <p>Dicek otomatis sebelum proses dijalankan</p>
        </div>
        <ul class="prasyarat">
            <?php foreach ($prasyarat as $item): ?>
                <li data-status="<?= e($item['status']) ?>">
                    <?= ikon($ikonStatus[$item['status']]) ?>
                    <span><?= e($item['teks']) ?></span>
                </li>
            <?php endforeach ?>
        </ul>
    </section>
    <section class="kartu" id="parameter">
        <div class="kartu-judul">
            <h2>Parameter</h2>
            <p>Sesuai rancangan penelitian, tidak dapat diubah</p>
        </div>
        <dl class="parameter">
            <?php foreach ($parameter as $nama => $nilai): ?>
                <div>
                    <dt><?= e($nama) ?></dt>
                    <dd><?= e((string) $nilai) ?></dd>
                </div>
            <?php endforeach ?>
        </dl>
    </section>
    <section class="kartu" id="riwayat">
        <div class="kartu-judul">
            <h2>Riwayat proses</h2>
        </div>
        <?php if ($riwayat): ?>
            <div class="tabel-gulir">
                <table class="tabel">
                    <thead>
                        <tr><th>Waktu</th><th class="angka">K</th><th class="angka">Silhouette</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat as $proses): ?>
                            <tr>
                                <td class="utama"><?= e(formatWaktu($proses['mulai'])) ?></td>
                                <td class="angka"><?= (int) $proses['k'] ?></td>
                                <td class="angka"><?= $proses['silhouette'] === null ? '–' : e(number_format((float) $proses['silhouette'], 2, ',', '.')) ?></td>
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
</div>
<aside>
    <section class="kartu">
        <div class="status-proses">
            <span class="badge badge-<?= $siap ? 'berhasil' : 'gagal' ?>"><?= $siap ? 'Siap' : 'Belum siap' ?></span>
            <b><?= $siap ? 'Siap dijalankan' : 'Belum dapat dijalankan' ?></b>
        </div>
        <p><?= $siap
            ? 'Semua prasyarat terpenuhi. Proses memakan waktu sekitar satu menit dan memperbarui peta publik.'
            : 'Lengkapi data yang ditandai pada daftar prasyarat, lalu muat ulang halaman ini.' ?></p>
        <button type="button" class="tombol tombol-primer tombol-lebar"<?= $siap ? '' : ' disabled' ?>>Jalankan K-Means</button>
    </section>
</aside>
</div>
