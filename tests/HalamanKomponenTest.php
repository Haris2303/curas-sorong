<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/BacaHtml.php';
require_once __DIR__ . '/ServerUji.php';

class HalamanKomponenTest extends TestCase
{
    use BacaHtml;
    use ServerUji;

    private function halamanDev(): DOMXPath
    {
        $url = $this->jalankanServer(['APP_ENV' => 'dev']);
        [$status, $isi] = $this->minta("$url/_komponen");
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    public static function modeSelainDev(): array
    {
        return [['production'], ['staging']];
    }

    #[DataProvider('modeSelainDev')]
    public function testHanyaAdaDiModeDev(string $mode): void
    {
        $url = $this->jalankanServer(['APP_ENV' => $mode]);

        [$status, $isi] = $this->minta("$url/_komponen");

        $this->assertSame(404, $status);
        $this->assertStringContainsString('Halaman tidak ditemukan', $isi);
    }

    public function testSemuaBagianArtboardTampil(): void
    {
        $dom = $this->halamanDev();

        $this->assertSame('Komponen: dialog, peringatan, dan status', $this->teks($dom, '//h1'));
        $judul = [];
        foreach ($dom->query('//h2[not(ancestor::dialog)]') as $h2) {
            $judul[] = trim($h2->textContent);
        }
        $this->assertSame(['Dialog konfirmasi', 'Peringatan inline', 'Toast', 'Keadaan kosong dan memuat',
            'Tombol, lencana, dan status', 'Komponen lain'], $judul);
    }

    public function testSemuaKomponenTampil(): void
    {
        $dom = $this->halamanDev();
        $harapan = [
            '//dialog[@open]' => 5,
            "//div[contains(@class,'alert alert-')]" => 4,
            "//div[@class='toast']" => 4,
            "//div[@class='kosong']" => 2,
            "//div[@class='skeleton']" => 1,
            "//div[@class='unggah']" => 1,
            "//div[@class='contoh-baris']/span[contains(@class,'badge')]" => 7,
        ];
        foreach ($harapan as $xpath => $jumlah) {
            $this->assertSame($jumlah, $this->jumlah($dom, $xpath), $xpath);
        }
        foreach (['chip', 'input', 'cari', 'kpi', 'tabel', 'pager', 'tombol-ikon'] as $kelas) {
            $this->assertGreaterThan(0, $this->jumlah($dom, "//*[contains(concat(' ',@class,' '),' $kelas ')]"), $kelas);
        }
    }

    public function testContohTidakBisaDiubahDanIdTidakGanda(): void
    {
        $dom = $this->halamanDev();

        $this->assertSame(0, $this->jumlah($dom, '//div[@data-otomatis]'));
        $this->assertSame(0, $this->jumlah($dom, '//dialog[not(ancestor::*[@inert])]'));
        $id = array_map(fn ($atribut) => $atribut->value, iterator_to_array($dom->query('//@id')));
        $this->assertSame($id, array_unique($id));
    }
}
