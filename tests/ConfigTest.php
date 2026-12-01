<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/config.php';

class ConfigTest extends TestCase
{
    public function testBacaEnvMelewatiKomentarDanBarisKosong(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'env');
        file_put_contents($file, "# komentar\n\nDB_NAME=contoh\nDB_PASS=\"a=b#c\"\nbaris rusak\n");

        $env = bacaEnv($file);
        unlink($file);

        $this->assertSame(['DB_NAME' => 'contoh', 'DB_PASS' => 'a=b#c'], $env);
    }

    public function testBacaEnvTanpaFileMenghasilkanArrayKosong(): void
    {
        $this->assertSame([], bacaEnv(__DIR__ . '/tidak-ada.env'));
    }
}
