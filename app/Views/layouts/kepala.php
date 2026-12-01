<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Atlas Kerawanan Sorong</title>
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <?php foreach ($css ?? [] as $nama): ?>
        <link rel="stylesheet" href="/assets/css/<?= e($nama) ?>.css">
    <?php endforeach ?>
    <script type="module" src="/assets/js/komponen.js"></script>
</head>
