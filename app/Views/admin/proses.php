<?php
$ikonStatus = ['ok' => 'centang', 'peringatan' => 'peringatan', 'galat' => 'peringatan'];
?>
<div class="dua-kolom" id="proses" data-terakhir="<?= (int) $terakhir ?>">
<div class="kolom-utama">
    <?= render('components/proses-berjalan', ['bagian' => 'langkah', 'langkah' => $langkah]) ?>
    <section class="kartu" id="prasyarat" data-sembunyi-saat-jalan>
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
    <?= render('components/riwayat-proses', compact('riwayat')) ?>
</div>
<aside>
    <section class="kartu" id="kartu-siap" data-sembunyi-saat-jalan>
        <div class="status-proses">
            <span class="badge badge-<?= $siap ? 'berhasil' : 'gagal' ?>"><?= $siap ? 'Siap' : 'Belum siap' ?></span>
            <b><?= $siap ? 'Siap dijalankan' : 'Belum dapat dijalankan' ?></b>
        </div>
        <p><?= $siap
            ? 'Semua prasyarat terpenuhi. Proses memakan waktu sekitar satu menit dan memperbarui peta publik.'
            : 'Lengkapi data yang ditandai pada daftar prasyarat, lalu muat ulang halaman ini.' ?></p>
        <button type="button" class="tombol tombol-primer tombol-lebar"<?= $siap ? ' data-dialog-buka="konfirmasi"' : ' disabled' ?>><?= ikon('putar', 18) ?>Jalankan K-Means</button>
    </section>
    <?= render('components/proses-berjalan', ['bagian' => 'kartu']) ?>
</aside>
</div>
<?= render('components/dialog-proses', compact('parameter', 'jumlahKelurahan')) ?>
