<?php
$ikonStatus = ['ok' => 'centang', 'peringatan' => 'peringatan', 'galat' => 'peringatan'];
$namaStatus = ['berhasil' => 'Berhasil', 'gagal' => 'Gagal', 'berjalan' => 'Berjalan'];
$kelasStatus = ['berhasil' => 'berhasil', 'gagal' => 'gagal', 'berjalan' => 'info'];
$ringkas = ['K = ' . $parameter['Jumlah cluster (K)'], 'Seed ' . $parameter['Seed acak'], $parameter['Normalisasi'], "$jumlahKelurahan kelurahan"];
?>
<div class="dua-kolom" id="proses" data-terakhir="<?= (int) $terakhir ?>">
<div class="kolom-utama">
    <section class="kartu" id="langkah" hidden>
        <div class="kartu-judul">
            <h2>Proses berjalan</h2>
            <p id="mulai-proses">Estimasi selesai kurang dari satu menit</p>
        </div>
        <ol class="langkah">
            <?php foreach ($langkah as $nama): ?>
                <li data-keadaan="menunggu">
                    <span class="langkah-tanda"><?= ikon('centang', 16) ?></span>
                    <span class="langkah-nama"><?= e($nama) ?></span>
                </li>
            <?php endforeach ?>
        </ol>
    </section>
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
    <section class="kartu" id="kartu-siap">
        <div class="status-proses">
            <span class="badge badge-<?= $siap ? 'berhasil' : 'gagal' ?>"><?= $siap ? 'Siap' : 'Belum siap' ?></span>
            <b><?= $siap ? 'Siap dijalankan' : 'Belum dapat dijalankan' ?></b>
        </div>
        <p><?= $siap
            ? 'Semua prasyarat terpenuhi. Proses memakan waktu sekitar satu menit dan memperbarui peta publik.'
            : 'Lengkapi data yang ditandai pada daftar prasyarat, lalu muat ulang halaman ini.' ?></p>
        <button type="button" class="tombol tombol-primer tombol-lebar"<?= $siap ? ' data-dialog-buka="konfirmasi"' : ' disabled' ?>><?= ikon('putar', 18) ?>Jalankan K-Means</button>
    </section>
    <section class="kartu" id="kartu-berjalan" hidden>
        <div class="status-proses">
            <span class="badge badge-info">Berjalan</span>
            <b>Sedang diproses</b>
        </div>
        <p>Jangan menutup halaman ini. Peta publik tetap menampilkan hasil sebelumnya sampai proses selesai.</p>
        <span class="memproses" role="status"><span class="putar" aria-hidden="true"></span>Memproses…</span>
    </section>
</aside>
</div>
<?= render('components/dialog', [
    'id' => 'konfirmasi',
    'jenis' => 'info',
    'judul' => 'Jalankan K-Means sekarang?',
    'pesan' => 'Hasil pengelompokan baru akan menggantikan hasil sebelumnya dan langsung tampil di peta publik.',
    'label' => 'Jalankan',
    'badan' => '<ul class="ringkas-dialog">' . implode('', array_map(fn ($teks) => '<li>' . e($teks) . '</li>', $ringkas)) . '</ul>',
]) ?>
<script type="module" src="/assets/js/proses.js"></script>
