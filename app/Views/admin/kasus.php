<?php
$kueri = array_filter(['q' => $cari], 'strlen');
$kolom = $tahun ? [$tahun => $daftarTahun[$tahun]] : $daftarTahun;
$filter = [null => 'Semua tahun'] + array_combine(array_keys($daftarTahun), array_keys($daftarTahun));
$posisi = ['q' => $cari, 'saring' => $tahun, 'hal' => $hal];
?>
<div class="dua-kolom">
<section class="kartu kartu-tabel">
    <div class="kartu-kepala">
        <?= render('components/cari-tabel', ['aksi' => '/admin/kasus', 'cari' => $cari, 'tetap' => $tahun ? ['tahun' => $tahun] : []]) ?>
        <nav class="chip-grup" aria-label="Filter tahun">
            <?php foreach ($filter as $nilai => $label): ?>
                <a class="chip" href="<?= e(alamat('/admin/kasus', $kueri + ['tahun' => $nilai ?: ''])) ?>"<?= (int) $nilai === (int) $tahun ? ' aria-current="true"' : '' ?>><?= e((string) $label) ?></a>
            <?php endforeach ?>
        </nav>
    </div>
    <?php if (!$daftarTahun): ?>
        <?= render('components/empty-state', ['ikon' => 'database', 'judul' => 'Belum ada data kasus', 'pesan' => 'Tambahkan data kasus pertama untuk mulai analisis.']) ?>
    <?php elseif (!$baris): ?>
        <?= render('components/tanpa-hasil', ['href' => '/admin/kasus']) ?>
    <?php else: ?>
        <div class="tabel-gulir" tabindex="0" role="region" aria-label="Tabel data kasus CURAS">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Kelurahan</th>
                        <th>Distrik</th>
                        <?php foreach ($kolom as $th => $bulan): ?>
                            <th class="angka"><?= (int) $th ?><?= $bulan < 12 ? ' (bulan data)' : '' ?></th>
                        <?php endforeach ?>
                        <th class="angka">Aksi</th>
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
                            <?php $isiRekap = array_map(fn ($r) => ['k' => $r['jumlah_kasus'], 'b' => $r['bulan_data']], $rekap[$wilayah['id']] ?? []) ?>
                            <td class="angka">
                                <span class="tabel-aksi">
                                    <button type="button" class="tombol-ikon" data-panel-buka="ubah" data-id="<?= (int) $wilayah['id'] ?>" data-nama="<?= e($wilayah['nama']) ?>" data-rekap="<?= e(json_encode((object) $isiRekap)) ?>" aria-label="Ubah data <?= e($wilayah['nama']) ?>"><?= ikon('ubah', 18) ?></button>
                                    <button type="button" class="tombol-ikon" data-dialog-buka="hapus-rekap" data-id="<?= (int) $wilayah['id'] ?>" data-nama="<?= e($wilayah['nama']) ?>" data-rekap="<?= e(json_encode((object) $isiRekap)) ?>" aria-label="Hapus data <?= e($wilayah['nama']) ?>"<?= array_intersect_key($isiRekap, $kolom) ? '' : ' disabled' ?>><?= ikon('hapus', 18) ?></button>
                                </span>
                            </td>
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
<?= render('components/panel-rekap', compact('form', 'tahunKini', 'pilihan', 'posisi')) ?>
</div>
<?= render('components/dialog', [
    'id' => 'hapus-rekap', 'jenis' => 'galat', 'judul' => 'Hapus data kasus ini?',
    'pesan' => 'Data kasus yang dipilih akan dihapus permanen. Hasil clustering yang ada tidak berubah sampai K-Means dijalankan ulang.',
    'label' => 'Hapus data', 'gaya' => 'bahaya', 'aksi' => '/admin/kasus/hapus', 'isian' => ['kelurahan_id' => ''] + $posisi,
    'badan' => '<label class="field">Tahun<select class="input" name="tahun"></select></label>',
]) ?>
<script type="module" src="/assets/js/rekap.js"></script>
