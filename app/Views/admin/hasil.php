<?php if (!$proses): ?>
    <section class="kartu">
        <?= render('components/empty-state', [
            'ikon' => 'grafik',
            'judul' => 'Belum ada hasil',
            'pesan' => 'Jalankan K-Means terlebih dahulu agar evaluasi pengelompokan tampil di sini.',
            'aksi' => ['label' => 'Buka Proses K-Means', 'href' => '/admin/proses', 'gaya' => 'primer'],
        ]) ?>
    </section>
    <?php return ?>
<?php endif ?>
<?php
$rata = (float) $proses['silhouette'];
$kMaks = max(array_column($elbow['titik'], 'k'));
$xRata = round(24 + ($rata + 1) / 2 * 392, 1);
$xNol = 220;
?>
<div class="hasil" id="hasil" data-proses="<?= (int) $proses['id'] ?>">
    <?= render('components/kpi-proses', ['proses' => $proses, 'urutan' => ['k', 'silhouette', 'wcss', 'iterasi']]) ?>

    <div class="baris-kartu">
        <section class="kartu" id="elbow">
            <div class="kartu-judul">
                <h2>Grafik Elbow</h2>
                <p>WCSS untuk K = 1 sampai <?= (int) $kMaks ?>.</p>
            </div>
            <?= render('components/grafik-elbow', ['grafik' => $elbow, 'kTerpilih' => (int) $proses['k']]) ?>
        </section>
        <section class="kartu" id="silhouette">
            <div class="kartu-judul">
                <h2>Silhouette per cluster</h2>
                <p>Rata-rata keseluruhan <?= e(angkaId($rata)) ?>.</p>
            </div>
            <div class="sil-daftar">
                <?php foreach ($silhouetteCluster as $sil): ?>
                    <div class="sil-baris">
                        <div>
                            <span class="badge badge-<?= e(strtolower($sil['kategori'])) ?>"><?= e($sil['kategori']) ?></span>
                            <b><?= e(angkaId($sil['nilai'])) ?></b>
                        </div>
                        <svg class="bar" viewBox="0 0 100 8" preserveAspectRatio="none" aria-hidden="true"><rect class="bar-isi bar-isi-<?= e(strtolower($sil['kategori'])) ?>" width="<?= round(max(0, $sil['nilai']) * 100, 1) ?>" height="8"/></svg>
                    </div>
                <?php endforeach ?>
            </div>
            <svg class="grafik skala-sil" viewBox="0 0 440 76" role="img" aria-label="Skala Silhouette dari minus 1 sampai 1, rata-rata <?= e(angkaId($rata)) ?>">
                <rect class="jalur-sil" x="24" y="30" width="392" height="10" rx="5"/>
                <rect class="isi-sil" x="<?= min($xNol, $xRata) ?>" y="30" width="<?= abs($xRata - $xNol) ?>" height="10" rx="5"/>
                <circle class="penanda-sil" cx="<?= $xRata ?>" cy="35" r="9"/>
                <text x="24" y="64">−1</text>
                <text x="220" y="64" text-anchor="middle">0</text>
                <text x="416" y="64" text-anchor="end">1</text>
            </svg>
        </section>
    </div>

    <div class="baris-kartu">
        <section class="kartu" id="centroid">
            <div class="kartu-judul">
                <h2>Centroid akhir</h2>
                <p>Nilai ternormalisasi 0–1. Kategori ditentukan dari urutan centroid.</p>
            </div>
            <?= render('components/tabel-centroid', compact('centroid')) ?>
        </section>
        <section class="kartu" id="peta">
            <div class="kartu-judul">
                <h2>Peta hasil</h2>
            </div>
            <?php if ($peta): ?>
                <svg class="peta-hasil" viewBox="0 0 <?= PetaHasil::LEBAR ?> <?= PetaHasil::TINGGI ?>" role="img" aria-label="Peta tingkat kerawanan <?= count($peta) ?> kelurahan">
                    <rect class="peta-laut" width="<?= PetaHasil::LEBAR ?>" height="<?= PetaHasil::TINGGI ?>"/>
                    <?php foreach ($peta as $wilayah): ?>
                        <path class="wilayah wilayah-<?= e(strtolower($wilayah['kategori'])) ?>" d="<?= e($wilayah['d']) ?>"><title><?= e($wilayah['nama'] . ': ' . $wilayah['kategori']) ?></title></path>
                    <?php endforeach ?>
                </svg>
                <?php if ($tanpaBatas > 0): ?>
                    <small class="catatan-peta"><?= (int) $tanpaBatas ?> kelurahan belum punya batas wilayah dan tidak tampil di peta.</small>
                <?php endif ?>
            <?php else: ?>
                <?= render('components/empty-state', [
                    'ikon' => 'peta',
                    'judul' => 'Batas wilayah belum tersedia',
                    'pesan' => 'Unggah GeoJSON di Data Wilayah agar peta hasil tampil.',
                    'aksi' => ['label' => 'Buka Data Wilayah', 'href' => '/admin/wilayah'],
                ]) ?>
            <?php endif ?>
        </section>
    </div>

    <section class="kartu kartu-tabel" id="kelurahan">
        <div class="kartu-kepala">
            <h2>Hasil per kelurahan</h2>
            <nav class="chip-grup" aria-label="Filter kategori">
                <a class="chip" href="/admin/hasil"<?= $kategoriDipilih ? '' : ' aria-current="true"' ?>>Semua</a>
                <?php foreach ($daftarKategori as $nama): ?>
                    <a class="chip" href="<?= e(alamat('/admin/hasil', ['kategori' => $nama])) ?>"<?= $kategoriDipilih === $nama ? ' aria-current="true"' : '' ?>><span class="titik titik-<?= e(strtolower($nama)) ?>"></span><?= e($nama) ?></a>
                <?php endforeach ?>
            </nav>
        </div>
        <?php if ($baris): ?>
            <div class="tabel-gulir">
                <table class="tabel">
                    <thead>
                        <tr><th>Kelurahan</th><th>Distrik</th><th>Cluster</th><th class="angka">Skor normal</th><th>Kategori</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($baris as $kel): ?>
                            <tr>
                                <td class="utama"><?= e($kel['nama']) ?></td>
                                <td class="redup"><?= e($kel['distrik']) ?></td>
                                <td>C<?= (int) $kel['cluster'] + 1 ?></td>
                                <td class="angka"><?= e(angkaId((float) $kel['skor'])) ?></td>
                                <td><span class="badge badge-<?= e(strtolower($kel['kategori'])) ?>"><?= e($kel['kategori']) ?></span></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <?= render('components/pager', compact('hal', 'perHal', 'total') + [
                'satuan' => 'kelurahan', 'dasar' => '/admin/hasil', 'kueri' => $kategoriDipilih ? ['kategori' => $kategoriDipilih] : [],
            ]) ?>
        <?php else: ?>
            <?= render('components/tanpa-hasil', ['href' => '/admin/hasil']) ?>
        <?php endif ?>
    </section>
</div>
