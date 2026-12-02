<?php
$daftarMenu = [
    '/admin' => ['Dashboard', 'dashboard'],
    '/admin/kasus' => ['Data Kasus CURAS', 'database'],
    '/admin/wilayah' => ['Data Wilayah', 'lapisan'],
    '/admin/proses' => ['Proses K-Means', 'putar'],
    '/admin/hasil' => ['Hasil dan Evaluasi', 'grafik'],
    '/' => ['Lihat Peta', 'peta'],
];
?>
<!doctype html>
<html lang="id">
<?= render('layouts/kepala', compact('judul')) ?>
<body>
    <a class="lewati" href="#konten">Lewati ke konten utama</a>
    <div class="admin" data-sesi="<?= Auth::BATAS_SESI ?>">
        <aside class="kaca sidebar" id="sidebar">
            <?= render('components/merek') ?>
            <nav class="menu" aria-label="Menu admin">
                <?php foreach ($daftarMenu as $path => [$label, $ikon]): ?>
                    <a class="menu-item" href="<?= e($path) ?>"<?= $path === $menu ? ' aria-current="page"' : '' ?>><?= ikon($ikon) ?><?= e($label) ?></a>
                <?php endforeach ?>
            </nav>
            <button type="button" class="menu-item menu-keluar" data-dialog-buka="keluar"><?= ikon('keluar') ?>Keluar</button>
        </aside>
        <div class="tirai" data-menu-tutup></div>
        <div class="admin-utama">
            <div class="kaca bar-admin">
                <button type="button" class="tombol-ikon" data-menu-buka aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu"><?= ikon('menu') ?></button>
                <?= render('components/merek') ?>
            </div>
            <main id="konten" class="admin-isi">
                <?= render('components/kepala-halaman', ['judul' => $judul, 'keterangan' => $keterangan ?? '', 'aksi' => $aksi ?? null]) ?>
                <?= $isi ?>
            </main>
        </div>
    </div>
    <?= render('components/dialog', [
        'id' => 'keluar',
        'jenis' => 'peringatan',
        'judul' => 'Keluar dari akun admin?',
        'pesan' => 'Perubahan yang belum disimpan akan hilang.',
        'label' => 'Keluar',
        'aksi' => '/admin/logout',
    ]) ?>
    <?= render('components/dialog-sesi') ?>
    <?php if ($toast = ambilToast()): ?>
        <div class="toast-area">
            <?= render('components/toast', $toast) ?>
        </div>
    <?php endif ?>
    <script type="module" src="/assets/js/shell.js"></script>
</body>
</html>
