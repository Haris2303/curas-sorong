<?php
$bidang = function (string $dialog) use ($form): string {
    $aktif = ($form['dialog'] ?? '') === $dialog;
    $isian = [
        ['nama' => 'nama', 'label' => 'Nama kelurahan', 'maks' => 100, 'contoh' => 'Contoh: Kelurahan Contoh 42', 'fokus' => true],
        ['nama' => 'distrik', 'label' => 'Distrik', 'maks' => 100, 'daftar' => 'daftar-distrik'],
        ['nama' => 'kode', 'label' => 'Kode wilayah', 'maks' => 20, 'contoh' => 'Contoh: 9171.42'],
    ];
    $html = '';
    foreach ($isian as $data) {
        $html .= render('components/isian', $data + [
            'awalan' => $dialog,
            'nilai' => $aktif ? $form['data'][$data['nama']] : '',
            'pesan' => $aktif ? $form['galat'][$data['nama']] ?? '' : '',
        ]);
    }

    return $html;
};
$posisi = ['q' => $cari, 'hal' => $hal];
$idUbah = ($form['dialog'] ?? '') === 'ubah' ? $form['data']['id'] : '';
?>
<?= $laporan ? render('components/alert', $laporan) : '' ?>
<?php if ($tanpaBatas): ?>
    <?= render('components/alert', ['jenis' => 'peringatan', 'judul' => "$tanpaBatas kelurahan belum memiliki batas wilayah",
        'pesan' => 'Kelurahan ini tampil abu-abu di peta publik dan tidak ikut diwarnai. Unggah GeoJSON untuk melengkapinya.']) ?>
<?php endif ?>
<div class="dua-kolom">
<section class="kartu kartu-tabel">
    <div class="kartu-kepala">
        <form class="cari" action="/admin/wilayah" role="search">
            <?= ikon('cari') ?>
            <input type="search" name="q" value="<?= e($cari) ?>" maxlength="100" placeholder="Cari kelurahan" aria-label="Cari kelurahan">
        </form>
    </div>
    <?php if ($baris): ?>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead>
                    <tr><th>Kelurahan</th><th>Distrik</th><th>Kode</th><th>Geometri</th><th class="angka">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($baris as $wilayah): ?>
                        <tr>
                            <td class="utama"><?= e($wilayah['nama']) ?></td>
                            <td class="redup"><?= e($wilayah['distrik']) ?></td>
                            <td class="kode"><?= e($wilayah['kode']) ?></td>
                            <td><span class="badge badge-<?= $wilayah['ada_batas'] ? 'berhasil">Lengkap' : 'peringatan">Belum ada batas' ?></span></td>
                            <td class="angka">
                                <span class="tabel-aksi">
                                    <button type="button" class="tombol-ikon" data-dialog-buka="ubah" data-id="<?= (int) $wilayah['id'] ?>" data-nama="<?= e($wilayah['nama']) ?>" data-distrik="<?= e($wilayah['distrik']) ?>" data-kode="<?= e($wilayah['kode']) ?>" aria-label="Ubah <?= e($wilayah['nama']) ?>"><?= ikon('ubah', 18) ?></button>
                                    <button type="button" class="tombol-ikon" data-dialog-buka="hapus" data-id="<?= (int) $wilayah['id'] ?>" data-nama="<?= e($wilayah['nama']) ?>" aria-label="Hapus <?= e($wilayah['nama']) ?>"><?= ikon('hapus', 18) ?></button>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= render('components/pager', compact('hal', 'perHal', 'total') + [
            'satuan' => 'kelurahan', 'dasar' => '/admin/wilayah', 'kueri' => array_filter(['q' => $cari], 'strlen'),
        ]) ?>
    <?php elseif ($cari !== ''): ?>
        <?= render('components/empty-state', ['ikon' => 'cari', 'judul' => 'Tidak ada hasil', 'pesan' => 'Coba kata kunci lain atau hapus filter.',
            'aksi' => ['label' => 'Atur ulang filter', 'href' => '/admin/wilayah']]) ?>
    <?php else: ?>
        <?= render('components/empty-state', ['ikon' => 'lapisan', 'judul' => 'Belum ada data wilayah', 'pesan' => 'Tambahkan kelurahan pertama lewat tombol Tambah wilayah.']) ?>
    <?php endif ?>
</section>
<aside class="kartu">
    <div class="kartu-judul">
        <h2>Impor batas wilayah</h2>
        <p>Perbarui geometri kelurahan dari sumber BPS</p>
    </div>
    <form method="post" action="/admin/wilayah/impor" enctype="multipart/form-data" data-impor data-maks="<?= ImporGeoJson::UKURAN_MAKS ?>">
        <?= csrfInput() ?>
        <?= render('components/unggah', ['judul' => 'Seret berkas GeoJSON ke sini', 'keterangan' => 'Format .geojson, maksimal 10 MB',
            'nama' => 'geojson', 'terima' => '.geojson,.json']) ?>
    </form>
    <p class="bantuan">Nama kelurahan pada berkas harus sama dengan data wilayah.</p>
</aside>
</div>
<datalist id="daftar-distrik">
    <?php foreach ($distrik as $nama): ?>
        <option value="<?= e($nama) ?>"></option>
    <?php endforeach ?>
</datalist>
<?= render('components/dialog', ['id' => 'tambah', 'jenis' => 'info', 'judul' => 'Tambah wilayah', 'pesan' => 'Isi data kelurahan baru.',
    'label' => 'Simpan', 'lebar' => true, 'aksi' => '/admin/wilayah', 'isian' => $posisi, 'badan' => $bidang('tambah')]) ?>
<?= render('components/dialog', ['id' => 'ubah', 'jenis' => 'info', 'judul' => 'Ubah wilayah', 'pesan' => 'Perbarui data kelurahan.',
    'label' => 'Simpan', 'lebar' => true, 'aksi' => '/admin/wilayah/ubah', 'isian' => ['id' => $idUbah] + $posisi, 'badan' => $bidang('ubah')]) ?>
<?= render('components/dialog', ['id' => 'hapus', 'jenis' => 'galat', 'judul' => 'Hapus kelurahan ini?',
    'pesan' => 'Data kasus dan hasil pengelompokannya ikut terhapus permanen.', 'label' => 'Hapus data', 'gaya' => 'bahaya',
    'aksi' => '/admin/wilayah/hapus', 'isian' => ['id' => ''] + $posisi]) ?>
<script type="module" src="/assets/js/wilayah.js"></script>
