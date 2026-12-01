<?php

require_once __DIR__ . '/../database/reset.php';
require_once __DIR__ . '/BacaHtml.php';
require_once __DIR__ . '/ServerUji.php';

// aplikasi dijalankan lewat HTTP dengan database uji terpisah
trait AdminUji
{
    use BacaHtml;
    use ServerUji;

    private static array $cfg;
    private string $url;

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

    private function jalankanAplikasi(array $ini = []): void
    {
        $this->url = $this->jalankanServer(['DB_NAME' => self::$cfg['DB_NAME']], $ini);
    }

    private function db(): PDO
    {
        return Database::buka(self::$cfg);
    }

    private function ambil(string $path, ?string $cookie = null): array
    {
        return $this->minta($this->url . $path, cookie: $cookie);
    }

    private function kirim(string $path, array $data, ?string $cookie = null): array
    {
        return $this->minta($this->url . $path, $data, $cookie);
    }

    private function cookie(string $header): ?string
    {
        return preg_match_all('/^Set-Cookie: (curas_sesi=[^;]+)/mi', $header, $cocok) ? end($cocok[1]) : null;
    }

    private function token(string $isi): string
    {
        return $this->parse($isi)->query("//input[@name='_token']")->item(0)->getAttribute('value');
    }

    private function bukaLogin(): array
    {
        [, $isi, $header] = $this->ambil('/admin/login');

        return [$this->cookie($header), $this->token($isi)];
    }

    private function masuk(string $username = 'admin', string $sandi = 'Sementara#2026'): array
    {
        [$cookie, $token] = $this->bukaLogin();
        $respons = $this->kirim('/admin/login', ['_token' => $token, 'username' => $username, 'password' => $sandi], $cookie);

        return [...$respons, $cookie];
    }

    private function sesiMasuk(): string
    {
        [, , $header] = $this->masuk();

        return $this->cookie($header);
    }

    private function assertDialihkan(string $tujuan, array $respons): void
    {
        $this->assertSame(303, $respons[0]);
        $this->assertMatchesRegularExpression('~^Location: ' . preg_quote($tujuan, '~') . '$~m', $respons[2]);
    }
}
