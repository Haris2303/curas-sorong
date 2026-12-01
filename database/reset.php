<?php

require_once __DIR__ . '/../app/config.php';

function jalankanSql(PDO $pdo, string $file): void
{
    $perintah = preg_split('/;\s*$/m', file_get_contents($file));
    foreach (array_filter(array_map('trim', $perintah)) as $sql) {
        $pdo->exec($sql);
    }
}

function resetDatabase(array $cfg): PDO
{
    $pdo = new PDO(
        "mysql:host={$cfg['DB_HOST']};port={$cfg['DB_PORT']};charset=utf8mb4",
        $cfg['DB_USER'],
        $cfg['DB_PASS'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // nama database tidak bisa dijadikan parameter prepared statement
    $db = $cfg['DB_NAME'];
    if (!preg_match('/^\w+$/', $db)) {
        throw new InvalidArgumentException('DB_NAME hanya boleh huruf, angka, dan garis bawah.');
    }

    $pdo->exec("DROP DATABASE IF EXISTS `$db`");
    $pdo->exec("CREATE DATABASE `$db` CHARACTER SET utf8mb4");
    $pdo->exec("USE `$db`");

    jalankanSql($pdo, __DIR__ . '/schema.sql');

    $pdo->beginTransaction();
    jalankanSql($pdo, __DIR__ . '/seed.sql');
    $pdo->commit();

    return $pdo;
}

function cetakRingkasan(PDO $pdo): void
{
    $jumlah = $pdo->query(
        'SELECT (SELECT COUNT(*) FROM admin), COUNT(*), COUNT(DISTINCT distrik) FROM kelurahan'
    )->fetch(PDO::FETCH_NUM);
    echo "Admin: $jumlah[0], kelurahan: $jumlah[1], distrik: $jumlah[2]\n\n";

    $rekap = $pdo->query(
        'SELECT tahun, COUNT(*) AS baris, SUM(jumlah_kasus) AS total, MIN(bulan_data) AS bulan
         FROM rekap_curas GROUP BY tahun ORDER BY tahun'
    );
    echo "Tahun  Baris  Total kasus  Bulan data\n";
    foreach ($rekap as $r) {
        printf("%-5d  %5d  %11d  %10d\n", $r['tahun'], $r['baris'], $r['total'], $r['bulan']);
    }
}

// bagian ini hanya jalan bila file dipanggil langsung dari terminal
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    $cfg = config();
    try {
        $pdo = resetDatabase($cfg);
    } catch (PDOException | InvalidArgumentException $e) {
        fwrite(STDERR, "Reset gagal: {$e->getMessage()}\n");
        exit(1);
    }
    echo "Database {$cfg['DB_NAME']} dibuat ulang.\n";
    cetakRingkasan($pdo);
}
