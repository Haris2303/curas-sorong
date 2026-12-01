<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Atlas Kerawanan Sorong</title>
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <script type="module" src="/assets/js/komponen.js"></script>
</head>
<body>
    <header class="header">
        <a class="merek" href="/">
            <span class="merek-ikon"><?= ikon('pin') ?></span>
            <span class="merek-teks">
                <span class="merek-nama">Atlas Kerawanan Sorong</span>
                <span class="merek-sub">Pemetaan CURAS per kelurahan</span>
            </span>
        </a>
    </header>
    <main class="konten">
        <?= $isi ?>
    </main>
</body>
</html>
