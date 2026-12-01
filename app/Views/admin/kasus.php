<?php
$kueri = array_filter(['q' => $cari], 'strlen');
$kolom = $tahun ? [$tahun => $daftarTahun[$tahun]] : $daftarTahun;
$filter = [null => 'Semua tahun'] + array_combine(array_keys($daftarTahun), array_keys($daftarTahun));
?>
<section class="kartu kartu-tabel">
    <div class="kartu-kepala">
        <?= render('components/cari-tabel', ['aksi' => '/admin/kasus', 'cari' => $cari, 'tetap' => $tahun ? ['tahun' => $tahun] : []]) ?>
        <nav class="chip-grup" aria-label="Filter tahun">
            <?php foreach ($filter as $nilai => $label): ?>
                <?php $tujuan = http_build_query($kueri + ($nilai ? ['tahun' => $nilai] : [])) ?>
                <a class="chip" href="<?= e('/admin/kasus' . ($tujuan ? "?$tujuan" : '')) ?>"<?= (int) $nilai === (int) $tahun ? ' aria-current="true"' : '' ?>><?= e((string) $label) ?></a>
            <?php endforeach ?>
        </nav>
    </div>
    <?php if (!$daftarTahun): ?>
        <?= render('components/empty-state', ['ikon' => 'database', 'judul' => 'Belum ada data kasus', 'pesan' => 'Rekap kasus yang sudah dimasukkan akan tampil di sini.']) ?>
    <?php elseif (!$baris): ?>
        <?= render('components/tanpa-hasil', ['href' => '/admin/kasus']) ?>
    <?php else: ?>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Kelurahan</th>
                        <th>Distrik</th>
                        <?php foreach ($kolom as $th => $bulan): ?>
                            <th class="angka"><?= (int) $th ?><?= $bulan < 12 ? ' (bulan data)' : '' ?></th>
                        <?php endforeach ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($baris as $wilayah): ?>
                        <tr>
                            <td class="utama"><?= e($wilayah['nama']) ?></td>
                            <td class="redup"><?= e($wilayah['distrik']) ?></td>
                            <?php foreach ($kolom as $th => $bulan): ?>
                                <?php $data = $rekap[$wilayah['id']][$th] ?? null ?>
                                <td class="angka">
                                    <?php if (!$data): ?>
                                        <span class="redup" title="Belum ada data">–</span>
                                    <?php else: ?>
                                        <?= (int) $data['jumlah_kasus'] ?><?= $bulan < 12 ? ' (' . (int) $data['bulan_data'] . ' bln)' : '' ?>
                                    <?php endif ?>
                                </td>
                            <?php endforeach ?>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= render('components/pager', compact('hal', 'perHal', 'total') + [
            'satuan' => 'kelurahan', 'dasar' => '/admin/kasus', 'kueri' => $kueri + ($tahun ? ['tahun' => $tahun] : []),
        ]) ?>
    <?php endif ?>
</section>
