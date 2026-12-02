<?= $galat ? render('components/alert', ['jenis' => 'galat', 'judul' => 'Impor ditolak', 'pesan' => $galat]) : '' ?>
<?php if ($pratinjau === null): ?>
    <section class="kartu">
        <div class="kartu-judul">
            <h2>Pilih berkas CSV</h2>
            <p>Baris pertama berisi nama kolom. Pemisah boleh koma atau titik koma.</p>
        </div>
        <pre class="contoh-csv">kode_kelurahan,tahun,jumlah_kasus,bulan_data
9171.01,2025,2,12
9171.01,2026,3,10</pre>
        <form method="post" action="/admin/kasus/impor" enctype="multipart/form-data" data-unggah data-maks="<?= ImporCsvRekap::UKURAN_MAKS ?>">
            <?= csrfInput() ?>
            <?= render('components/unggah', ['judul' => 'Seret berkas CSV ke sini', 'keterangan' => 'Format .csv, maksimal 1 MB', 'nama' => 'csv', 'terima' => '.csv']) ?>
        </form>
        <p>Kolom lain diabaikan dan tidak disimpan. Data lama untuk kelurahan dan tahun yang sama akan diganti.</p>
    </section>
<?php else: ?>
    <?php
    $valid = count(array_filter($pratinjau, fn ($baris) => !$baris['galat']));
    $salah = count($pratinjau) - $valid;
    ?>
    <?= render('components/alert', ['jenis' => $salah ? 'peringatan' : 'info', 'judul' => "$valid baris valid, $salah baris bermasalah",
        'pesan' => 'Belum ada yang disimpan. Hanya baris valid yang akan disimpan, baris bermasalah dilewati.']) ?>
    <section class="kartu kartu-tabel">
        <div class="tabel-gulir" tabindex="0" role="region" aria-label="Pratinjau impor data kasus">
            <table class="tabel tabel-rapat">
                <thead>
                    <tr><th class="angka">Baris</th><th>Kode</th><th>Kelurahan</th><th class="angka">Tahun</th><th class="angka">Kasus</th><th class="angka">Bulan data</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pratinjau as $baris): ?>
                        <tr<?= $baris['galat'] ? ' class="bermasalah"' : '' ?>>
                            <td class="angka"><?= (int) $baris['baris'] ?></td>
                            <td class="kode"><?= e($baris['kode_kelurahan']) ?></td>
                            <td class="utama"><?= e($baris['nama']) ?></td>
                            <td class="angka"><?= e($baris['tahun']) ?></td>
                            <td class="angka"><?= e($baris['jumlah_kasus']) ?></td>
                            <td class="angka"><?= e($baris['bulan_data']) ?></td>
                            <td>
                                <?php foreach ($baris['galat'] as $pesan): ?>
                                    <span class="pesan-galat"><?= ikon('peringatan', 14) ?><?= e($pesan) ?></span>
                                <?php endforeach ?>
                                <?php if ($baris['lama']): ?>
                                    <span class="badge badge-peringatan">Mengganti data lama: <?= (int) $baris['lama']['jumlah_kasus'] ?> kasus, <?= (int) $baris['lama']['bulan_data'] ?> bulan</span>
                                <?php elseif (!$baris['galat']): ?>
                                    <span class="badge badge-berhasil">Data baru</span>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <form class="kartu-kaki" method="post" action="/admin/kasus/impor/simpan">
            <?= csrfInput() ?>
            <input type="hidden" name="sidik" value="<?= e($sidik) ?>">
            <a class="tombol tombol-sekunder" href="/admin/kasus/impor">Batal</a>
            <button class="tombol tombol-primer"<?= $valid ? '' : ' disabled' ?>>Simpan <?= $valid ?> baris valid</button>
        </form>
    </section>
<?php endif ?>
