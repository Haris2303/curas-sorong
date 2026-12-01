<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';
require_once __DIR__ . '/ServerUji.php';

class HealthTest extends TestCase
{
    use ServerUji;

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

    public function testHealthMenjawabOkSaatDatabaseTerhubung(): void
    {
        $url = $this->jalankanServer(['DB_NAME' => self::$cfg['DB_NAME']]);

        [$status, $isi, $header] = $this->minta("$url/health");

        $this->assertSame(200, $status);
        $this->assertSame('OK', $isi);
        $this->assertStringContainsString('Content-Type: text/plain', $header);
    }

    public function testHealthMenjawab503SaatDatabaseMati(): void
    {
        $url = $this->jalankanServer(['DB_PORT' => '1']);

        [$status, $isi] = $this->minta("$url/health");

        $this->assertSame(503, $status);
        $this->assertSame('Database tidak terhubung', $isi);
    }

    public function testAlamatAsingLewatServerMenghasilkanHalaman404(): void
    {
        $url = $this->jalankanServer([]);

        [$status, $isi, $header] = $this->minta("$url/halaman/tidak-ada");

        $this->assertSame(404, $status);
        $this->assertStringContainsString('Halaman tidak ditemukan', $isi);
        $this->assertStringContainsString('Content-Type: text/html', $header);
    }
}
