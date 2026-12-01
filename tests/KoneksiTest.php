<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';

class KoneksiTest extends TestCase
{
    private static array $cfg;

    public static function setUpBeforeClass(): void
    {
        self::$cfg = config();
        self::$cfg['DB_NAME'] .= '_test';
        resetDatabase(self::$cfg);
    }

    public static function tearDownAfterClass(): void
    {
        Database::buka(self::$cfg)->exec('DROP DATABASE `' . self::$cfg['DB_NAME'] . '`');
    }

    public function testKoneksiHanyaDibuatSekali(): void
    {
        $this->assertSame(Database::koneksi(), Database::koneksi());
    }

    public function testKoneksiMemakaiPreparedStatementAsli(): void
    {
        $pdo = Database::buka(self::$cfg);
        $query = $pdo->prepare('SELECT id, nama FROM kelurahan WHERE id = ?');
        $query->execute([1]);

        $this->assertSame(['id' => 1, 'nama' => 'Kelurahan Contoh 01'], $query->fetch());
    }

    public function testKoneksiGagalMelemparException(): void
    {
        $this->expectException(PDOException::class);

        Database::buka(array_merge(self::$cfg, ['DB_PORT' => '1']));
    }
}
