<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Atlas Kerawanan Sorong</title>
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/components.css">
</head>
<body>
    <header class="header">
        <a class="merek" href="/">
            <span class="merek-ikon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </span>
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
