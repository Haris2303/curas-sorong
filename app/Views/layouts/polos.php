<!doctype html>
<html lang="id">
<?= render('layouts/kepala', ['judul' => $judul, 'css' => $css ?? []]) ?>
<body>
    <main class="konten">
        <?= $isi ?>
    </main>
</body>
</html>
