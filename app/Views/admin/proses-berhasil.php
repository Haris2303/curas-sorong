<div class="dua-kolom">
<div class="kolom-utama">
    <?= render('components/kpi-proses', ['proses' => $proses, 'urutan' => ['k', 'iterasi', 'silhouette', 'wcss']]) ?>
    <section class="kartu" id="centroid">
        <div class="kartu-judul">
            <h2>Centroid akhir</h2>
            <p>Nilai ternormalisasi 0–1. Kategori ditentukan dari urutan centroid.</p>
        </div>
        <?= render('components/tabel-centroid', compact('centroid')) ?>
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
