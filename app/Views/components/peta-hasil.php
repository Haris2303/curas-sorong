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
