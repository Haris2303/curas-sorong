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
                        <?= render('components/bar-isi', ['kategori' => $sil['kategori'], 'lebar' => $sil['nilai'] * 100]) ?>
                    </div>
                <?php endforeach ?>
            </div>
            <?= render('components/skala-silhouette', compact('rata')) ?>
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
            <?= render('components/peta-hasil', compact('peta', 'tanpaBatas')) ?>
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
            <div class="tabel-gulir" tabindex="0" role="region" aria-label="Tabel hasil per kelurahan">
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
