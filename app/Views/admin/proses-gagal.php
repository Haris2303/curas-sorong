<?= render('components/alert', [
    'jenis' => 'galat',
    'judul' => "Proses K-Means gagal pada tahap $tahap",
    'pesan' => $pesanGalat,
    'aksi' => ['label' => 'Buka Data Kasus', 'href' => '/admin/kasus'],
]) ?>
<div class="dua-kolom" id="proses" data-terakhir="<?= (int) $terakhir ?>">
<div class="kolom-utama">
    <?= render('components/proses-berjalan', ['bagian' => 'langkah', 'langkah' => $langkah]) ?>
    <section class="kartu" id="rincian" data-sembunyi-saat-jalan>
        <div class="kartu-judul">
            <h2>Rincian proses</h2>
            <p>Dihentikan <?= e(date('H.i', strtotime($proses['selesai']))) ?></p>
        </div>
        <?= render('components/langkah', [
            'langkah' => $langkah,
            'keadaan' => $keadaan,
            'detail' => [$proses['langkah'] > 0 ? $proses['langkah'] - 1 : 0 => 'Proses dihentikan pada tahap ini.'],
        ]) ?>
    </section>
    <?= render('components/riwayat-proses', compact('riwayat')) ?>
</div>
<aside>
    <section class="kartu" id="kartu-gagal" data-sembunyi-saat-jalan>
        <div class="status-proses">
            <span class="badge badge-gagal">Gagal</span>
            <b>Tidak ada perubahan</b>
        </div>
        <p><?= $aktif
            ? 'Hasil sebelumnya (' . e(formatWaktu($aktif['mulai'])) . ') tetap aktif di peta publik.'
            : 'Belum ada hasil sebelumnya. Peta publik belum menampilkan pengelompokan.' ?></p>
        <button type="button" class="tombol tombol-primer tombol-lebar"<?= $siap ? ' data-dialog-buka="konfirmasi"' : ' disabled' ?>><?= ikon('putar', 18) ?>Jalankan ulang</button>
    </section>
    <?= render('components/proses-berjalan', ['bagian' => 'kartu']) ?>
</aside>
</div>
<?= render('components/dialog-proses', compact('parameter', 'jumlahKelurahan')) ?>
