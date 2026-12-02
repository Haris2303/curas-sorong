<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class TentangTest extends TestCase
{
    use AdminUji;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
    }

    private function buka(): array
    {
        [$status, $isi, $kepala] = $this->ambil('/tentang');
        $this->assertSame(200, $status);

        return [$this->parse($isi), $isi, $kepala];
    }

    public function testBisaDibukaTanpaLoginDanTanpaCookieSesi(): void
    {
        [, , $kepala] = $this->buka();

        $this->assertDoesNotMatchRegularExpression('/^Set-Cookie:/mi', $kepala);
    }

    public function testJudulDanTautanKembaliKePeta(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('Tentang peta kerawanan ini', $this->teks($dom, '//main//h1'));
        $this->assertSame('/', $dom->query("//main//a[contains(@class, 'tentang-kembali')]")->item(0)->getAttribute('href'));
    }

    public function testMenuTentangDitandaiAktif(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('page', $dom->query("//header//a[@href='/tentang']")->item(0)->getAttribute('aria-current'));
    }

    public function testEmpatLangkahDariDataKePeta(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(
            ['Data kasus', 'Normalisasi', 'K-Means', 'Peta'],
            array_map(fn ($el) => trim($el->textContent), iterator_to_array($dom->query("//main//div[@class='tentang-langkah']//b")))
        );
    }

    public function testCaraMembacaBatasanDanSumberData(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(
            ['Cara membaca peta', 'Batasan', 'Sumber data dan privasi'],
            array_map(fn ($el) => trim($el->textContent), iterator_to_array($dom->query("//main//section[contains(@class, 'tentang-kartu')]/h2")))
        );
        $this->assertSame(
            ['Tinggi', 'Sedang', 'Rendah'],
            array_map(fn ($el) => trim($el->textContent), iterator_to_array($dom->query("//main//span[contains(@class, 'badge')]")))
        );
        $this->assertSame(4, $this->jumlah($dom, "//section[h2='Batasan']//li"));
        $this->assertStringContainsString('Tidak ada identitas korban atau pelaku', $this->teks($dom, "//section[h2='Sumber data dan privasi']"));
    }

    public function testRentangTahunMengikutiDatabase(): void
    {
        [$dom] = $this->buka();
        $this->assertStringContainsString('2023 sampai 2026', $this->teks($dom, "//div[@class='tentang-langkah']"));

        $this->db()->exec('DELETE FROM rekap_curas WHERE tahun = 2023');
        [$dom] = $this->buka();
        $this->assertStringContainsString('2024 sampai 2026', $this->teks($dom, "//div[@class='tentang-langkah']"));
    }
}
