<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Atlas Kerawanan Sorong</title>
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <?php foreach ($css ?? [] as $nama): ?>
        <link rel="stylesheet" href="<?= e(str_starts_with($nama, '/') ? $nama : "/assets/css/$nama.css") ?>">
    <?php endforeach ?>
    <?php foreach ($skrip ?? [] as $berkas): ?>
        <script src="<?= e($berkas) ?>" defer></script>
    <?php endforeach ?>
    <script type="module" src="/assets/js/komponen.js"></script>
    <?php foreach ($modul ?? [] as $berkas): ?>
        <script type="module" src="<?= e($berkas) ?>"></script>
    <?php endforeach ?>
</head>
