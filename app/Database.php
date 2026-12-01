<?php

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $pdo = null;

    public static function koneksi(): PDO
    {
        return self::$pdo ??= self::buka(config());
    }

    public static function buka(array $cfg, bool $pilihDatabase = true): PDO
    {
        $dsn = "mysql:host={$cfg['DB_HOST']};port={$cfg['DB_PORT']};charset=utf8mb4";
        if ($pilihDatabase) {
            $dsn .= ";dbname={$cfg['DB_NAME']}";
        }

        return new PDO($dsn, $cfg['DB_USER'], $cfg['DB_PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }
}
