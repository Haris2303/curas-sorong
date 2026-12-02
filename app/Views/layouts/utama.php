<?php
$menu ??= '';
$contoh = isset($contohCari) ? ', misalnya ' . $contohCari : '';
?>
<!doctype html>
<html lang="id">
<?= render('layouts/kepala', ['judul' => $judul, 'css' => $css ?? [], 'skrip' => $skrip ?? [], 'modul' => $modul ?? []]) ?>
<body>
    <header class="kaca header">
        <?= render('components/merek', ['sub' => true]) ?>
        <form class="header-cari" action="/" method="get" role="search">
            <label class="cari">
                <?= ikon('cari') ?>
                <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="Cari kelurahan<?= e($contoh) ?>" aria-label="Cari kelurahan" autocomplete="off">
            </label>
        </form>
        <nav class="header-nav" aria-label="Utama">
            <a class="header-tautan" href="/tentang"<?= $menu === '/tentang' ? ' aria-current="page"' : '' ?>>Tentang</a>
            <a class="tombol tombol-gelap header-masuk" href="/admin/login">Masuk Admin</a>
        </nav>
    </header>
    <main class="konten">
        <?= $isi ?>
    </main>
</body>
</html>
