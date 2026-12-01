<?php
$mode = $form['mode'] ?? 'tambah';
$data = $form['data'] ?? ['tahun' => (string) $tahunKini, 'jumlah_kasus' => '', 'bulan_data' => ''];
$galat = $form['galat'] ?? [];
$idPilih = $form['wilayah']['id'] ?? '';
$isian = [
    ['nama' => 'tahun', 'label' => 'Tahun', 'maks' => 4],
    ['nama' => 'jumlah_kasus', 'label' => 'Jumlah kasus', 'maks' => 10],
    ['nama' => 'bulan_data', 'label' => 'Jumlah bulan data', 'maks' => 2, 'bantuan' => 'Dipakai untuk annualisasi variabel X4.'],
];
$judul = ['tambah' => 'Tambah data rekap', 'ubah' => 'Ubah data rekap'];
$subjudul = $mode === 'ubah' ? "{$form['wilayah']['nama']} · {$data['tahun']}" : 'Isi data kasus satu kelurahan';
?>
<aside class="kartu" id="panel-rekap" aria-labelledby="panel-judul"<?= $form ? '' : ' hidden' ?>>
    <div class="kartu-judul">
        <h2 id="panel-judul"><?= e($judul[$mode]) ?></h2>
        <p data-subjudul><?= e($subjudul) ?></p>
    </div>
    <form class="panel-isian" method="post" action="<?= $mode === 'ubah' ? '/admin/kasus/ubah' : '/admin/kasus' ?>" novalidate
        data-tahun-awal="<?= ValidasiRekap::TAHUN_AWAL ?>" data-tahun-kini="<?= (int) $tahunKini ?>" data-kasus-maks="<?= ValidasiRekap::KASUS_MAKS ?>"
        data-saring="<?= e((string) $posisi['saring']) ?>">
        <?= csrfInput() ?>
        <?php foreach ($posisi as $nama => $nilai): ?>
            <input type="hidden" name="<?= e($nama) ?>" value="<?= e((string) $nilai) ?>">
        <?php endforeach ?>
        <label class="field"<?= $mode === 'ubah' ? ' hidden' : '' ?>>Kelurahan
            <select class="input" name="kelurahan_id"<?= isset($galat['kelurahan_id']) ? ' aria-invalid="true" aria-describedby="rekap-kelurahan_id"' : '' ?>>
                <option value="">Pilih kelurahan</option>
                <?php foreach ($pilihan as $wilayah): ?>
                    <option value="<?= (int) $wilayah['id'] ?>"<?= $wilayah['id'] === $idPilih ? ' selected' : '' ?>><?= e("{$wilayah['nama']} · {$wilayah['distrik']}") ?></option>
                <?php endforeach ?>
            </select>
            <?= isset($galat['kelurahan_id']) ? render('components/pesan-galat', ['id' => 'rekap-kelurahan_id', 'pesan' => $galat['kelurahan_id']]) : '' ?>
        </label>
        <?php foreach ($isian as $bidang): ?>
            <?= render('components/isian', $bidang + ['awalan' => 'rekap', 'angka' => true,
                'nilai' => $data[$bidang['nama']], 'pesan' => $galat[$bidang['nama']] ?? '']) ?>
        <?php endforeach ?>
        <div class="info-x4" data-x4 aria-live="polite">Perkiraan X4 = (kasus ÷ bulan data) × 12. Belum dihitung sampai nilai valid.</div>
        <div class="dialog-tombol">
            <button type="button" class="tombol tombol-sekunder" data-panel-tutup>Batal</button>
            <button class="tombol tombol-primer">Simpan</button>
        </div>
    </form>
    <template data-ikon-galat><?= ikon('peringatan', 14) ?></template>
</aside>
