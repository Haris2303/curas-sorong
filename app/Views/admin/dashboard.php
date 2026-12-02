<?php
$tahun = array_keys($tahunan);
$berjalan = $tahunan ? end($tahunan)['bulan'] < 12 : false;
$tahunAkhir = $tahun ? end($tahun) : null;
$tahunPenuh = $tahun ? count($tahun) - ($berjalan ? 1 : 0) : 0;
$belumAda = fn (string $ikon, string $judul, string $pesan) => render('components/empty-state', [
    'ikon' => $ikon, 'judul' => $judul, 'pesan' => $pesan,
    'aksi' => ['label' => 'Buka Proses K-Means', 'href' => '/admin/proses', 'gaya' => 'primer'],
]);

$kpi = [
    ['Kelurahan dianalisis', (string) (int) $ringkasan['kelurahan'], (int) $ringkasan['distrik'] . ' distrik'],
    ['Kasus tercatat', (string) (int) $ringkasan['kasus'], $tahun ? $tahun[0] . '–' . $tahunAkhir . ($berjalan ? " ($tahunAkhir berjalan)" : '') : 'belum ada rekap'],
    ['Nilai Silhouette', $aktif ? angkaId((float) $aktif['silhouette']) : '–', $aktif ? 'K = ' . (int) $aktif['k'] : 'belum ada proses'],
    ['Variabel', (string) count($tahun), $tahun ? ($tahunPenuh > 0 ? 'X1' . ($tahunPenuh > 1 ? '–X' . $tahunPenuh : '') . ' tahun penuh' : '') . ($berjalan ? ($tahunPenuh > 0 ? ', ' : '') . 'X' . count($tahun) . ' annualisasi' : '') : 'belum ada rekap'],
];

if (!$proses) {
    $banner = ['jenis' => 'info', 'judul' => 'Belum ada proses.', 'pesan' => 'Jalankan K-Means untuk membentuk cluster kerawanan.'];
} elseif ($proses['status'] === 'berhasil') {
    $banner = [
        'jenis' => 'sukses', 'judul' => 'Proses terakhir berhasil.',
        'pesan' => 'K = ' . (int) $proses['k'] . ' · seed ' . (int) $proses['seed']
            . ((int) $proses['iterasi'] < KMeans::ITERASI_MAKS ? ' · konvergen pada iterasi ' : ' · batas iterasi ') . (int) $proses['iterasi']
            . ' · Silhouette ' . angkaId((float) $proses['silhouette']) . ' · ' . formatWaktu($proses['mulai']),
        'aksi' => ['label' => 'Lihat hasil', 'href' => '/admin/hasil', 'gaya' => 'sekunder'],
    ];
} elseif ($proses['status'] === 'gagal') {
    $banner = [
        'jenis' => 'galat', 'judul' => 'Proses terakhir gagal.',
        'pesan' => rtrim((string) $proses['pesan_error'], '. ') . '. ' . ($aktif ? 'Hasil sebelumnya tetap aktif.' : 'Belum ada hasil aktif.'),
        'aksi' => ['label' => 'Lihat rincian', 'href' => '/admin/proses?proses=' . (int) $proses['id'], 'gaya' => 'sekunder'],
    ];
} else {
    $banner = ['jenis' => 'info', 'judul' => 'Proses sedang berjalan.', 'pesan' => 'Mulai ' . formatWaktu($proses['mulai']) . '.',
        'aksi' => ['label' => 'Buka proses', 'href' => '/admin/proses', 'gaya' => 'sekunder']];
}

$maksKasus = $tahunan ? max(array_column($tahunan, 'kasus')) : 0;
$lebarSlot = $tahun ? 360 / count($tahun) : 0;
$tahunBulan = $tahunAkhir && $berjalan ? [$tahunAkhir => true] : [];
?>
<div class="hasil">
    <?= render('components/alert', $banner) ?>

    <div class="kpi-baris" id="kpi">
        <?php foreach ($kpi as [$label, $angka, $ket]): ?>
            <div class="kaca kpi">
                <span class="kpi-label"><?= e($label) ?></span>
                <span class="kpi-angka"><?= e($angka) ?></span>
                <span class="kpi-ket"><?= e($ket) ?></span>
            </div>
        <?php endforeach ?>
    </div>

    <div class="baris-kartu">
        <section class="kartu" id="elbow">
            <div class="kartu-judul">
                <h2>Grafik Elbow</h2>
                <?php if ($aktif): ?>
                    <p>Penurunan WCSS untuk K = 1 sampai <?= (int) max(array_column($elbow['titik'], 'k')) ?>.</p>
                <?php endif ?>
            </div>
            <?= $aktif
                ? render('components/grafik-elbow', ['grafik' => $elbow, 'kTerpilih' => (int) $aktif['k']])
                : $belumAda('grafik', 'Belum ada hasil', 'Grafik Elbow muncul setelah K-Means dijalankan.') ?>
        </section>
        <section class="kartu" id="kategori">
            <div class="kartu-judul">
                <h2>Hasil per kategori</h2>
            </div>
            <?php if ($aktif): ?>
                <div class="sil-daftar">
                    <?php foreach ($jumlahKategori as $nama => $jumlah): ?>
                        <div class="sil-baris kat-baris">
                            <div>
                                <span class="titik titik-<?= e(strtolower($nama)) ?>"></span>
                                <span><?= e($nama) ?></span>
                                <b><?= (int) $jumlah ?> kelurahan</b>
                            </div>
                            <?= render('components/bar-isi', ['kategori' => $nama, 'lebar' => $totalKelurahan ? $jumlah / $totalKelurahan * 100 : 0]) ?>
                        </div>
                    <?php endforeach ?>
                </div>
                <div class="kat-mutu">
                    <span>Kualitas cluster (Silhouette)</span>
                    <?= render('components/skala-silhouette', ['rata' => (float) $aktif['silhouette']]) ?>
                </div>
            <?php else: ?>
                <?= $belumAda('grafik', 'Belum ada hasil', 'Jumlah kelurahan per kategori muncul setelah K-Means dijalankan.') ?>
            <?php endif ?>
        </section>
    </div>

    <div class="baris-kartu">
        <section class="kartu" id="tahunan">
            <div class="kartu-judul">
                <h2>Kasus CURAS per tahun</h2>
                <p>Seluruh kelurahan, data Polresta Sorong Kota</p>
            </div>
            <?php if ($tahun): ?>
                <svg class="grafik" viewBox="0 0 360 220" role="img" aria-label="Kasus CURAS per tahun: <?= e(implode(', ', array_map(fn ($t) => $t . ' ' . $tahunan[$t]['kasus'], $tahun))) ?>">
                    <?php foreach ($tahun as $i => $t): ?>
                        <?php
                        $tinggi = $maksKasus ? round($tahunan[$t]['kasus'] / $maksKasus * 140, 1) : 0;
                        $tengah = round($i * $lebarSlot + $lebarSlot / 2, 1);
                        ?>
                        <rect class="bar-tahunan<?= isset($tahunBulan[$t]) ? ' bar-berjalan' : '' ?>" x="<?= round($tengah - min(24, $lebarSlot / 3), 1) ?>" y="<?= 170 - $tinggi ?>" width="<?= round(min(24, $lebarSlot / 3) * 2, 1) ?>" height="<?= $tinggi ?>" rx="4"/>
                        <text class="bar-nilai" x="<?= $tengah ?>" y="<?= 162 - $tinggi ?>"><?= (int) $tahunan[$t]['kasus'] ?></text>
                        <text class="bar-tahun" x="<?= $tengah ?>" y="196"><?= (int) $t . (isset($tahunBulan[$t]) ? ' berjalan' : '') ?></text>
                    <?php endforeach ?>
                </svg>
            <?php else: ?>
                <?= render('components/empty-state', [
                    'ikon' => 'database', 'judul' => 'Belum ada data kasus', 'pesan' => 'Tambahkan atau impor data kasus agar grafik tampil.',
                    'aksi' => ['label' => 'Buka Data Kasus', 'href' => '/admin/kasus', 'gaya' => 'primer'],
                ]) ?>
            <?php endif ?>
        </section>
        <section class="kartu" id="peta">
            <div class="kartu-judul kartu-kepala">
                <h2>Pratinjau peta publik</h2>
                <a href="/">Buka peta</a>
            </div>
            <?= $aktif
                ? render('components/peta-hasil', compact('peta', 'tanpaBatas'))
                : $belumAda('peta', 'Belum ada hasil', 'Peta berwarna setelah K-Means dijalankan.') ?>
        </section>
    </div>

    <section class="kartu kartu-tabel" id="ringkas">
        <div class="kartu-kepala">
            <h2>Hasil clustering per kelurahan</h2>
            <a href="/admin/kasus">Kelola data</a>
        </div>
        <?php if ($aktif && $baris): ?>
            <?php $judulX = fn (int $n) => 'X' . $n . (count($tahun) === 4 ? ' · ' . $tahun[$n - 1] . ($n === 4 && $berjalan ? '*' : '') : ''); ?>
            <div class="tabel-gulir" tabindex="0" role="region" aria-label="Tabel ringkas hasil per kelurahan">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>Kelurahan</th>
                            <?php foreach ([1, 2, 3, 4] as $n): ?>
                                <th class="angka"><?= e($judulX($n)) ?></th>
                            <?php endforeach ?>
                            <th>Cluster</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($baris as $kel): ?>
                            <tr>
                                <td class="utama"><?= e($kel['nama']) ?></td>
                                <td class="angka"><?= (int) $kel['x1'] ?></td>
                                <td class="angka"><?= (int) $kel['x2'] ?></td>
                                <td class="angka"><?= (int) $kel['x3'] ?></td>
                                <td class="angka"><?= e(angkaId((float) $kel['x4'], 1)) ?></td>
                                <td>C<?= (int) $kel['cluster'] + 1 ?></td>
                                <td><span class="badge badge-<?= e(strtolower($kel['kategori'])) ?>"><?= e($kel['kategori']) ?></span></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <small class="catatan-tabel">Menampilkan <?= count($baris) ?> dari <?= (int) $totalKelurahan ?> kelurahan</small>
            <?php if ($berjalan): ?>
                <small class="catatan-tabel">* <?= (int) $tahunAkhir ?> berjalan, dikonversi ke dasar satu tahun penuh.</small>
            <?php endif ?>
        <?php else: ?>
            <?= $belumAda('grafik', 'Belum ada hasil', 'Hasil per kelurahan muncul setelah K-Means dijalankan.') ?>
        <?php endif ?>
    </section>
</div>
