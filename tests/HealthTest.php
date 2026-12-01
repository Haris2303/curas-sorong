<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';

class HealthTest extends TestCase
{
    private static array $cfg;
    private $server = null;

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

    protected function tearDown(): void
    {
        if ($this->server) {
            proc_terminate($this->server);
            proc_close($this->server);
        }
    }

    private function jalankanServer(array $env): string
    {
        $soket = stream_socket_server('tcp://127.0.0.1:0');
        $alamat = stream_socket_get_name($soket, false);
        fclose($soket);

        $kosong = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $this->server = proc_open(
            [PHP_BINARY, '-S', $alamat, '-t', __DIR__ . '/../public'],
            [1 => ['file', $kosong, 'w'], 2 => ['file', $kosong, 'w']],
            $pipa,
            null,
            array_merge(getenv(), $env)
        );

        for ($coba = 0; $coba < 50; $coba++) {
            if ($tes = @fsockopen('tcp://' . $alamat)) {
                fclose($tes);
                return "http://$alamat";
            }
            usleep(100_000);
        }
        $this->fail('Server uji tidak mau jalan');
    }

    private function minta(string $url): array
    {
        $isi = file_get_contents($url, false, stream_context_create(['http' => ['ignore_errors' => true]]));
        preg_match('/\d{3}/', substr($http_response_header[0], 8), $status);

        return [(int) $status[0], $isi, implode("\n", $http_response_header)];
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

        [$status, $isi, $header] = $this->minta("$url/admin/tidak-ada");

        $this->assertSame(404, $status);
        $this->assertStringContainsString('Halaman tidak ditemukan', $isi);
        $this->assertStringContainsString('Content-Type: text/html', $header);
    }
}
