<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class GrafikElbowTest extends TestCase
{
    private const ELBOW = [1 => 12.4, 2 => 4.9, 3 => 1.8, 4 => 1.3, 5 => 1.0, 6 => 0.9];

    public function testSatuTitikPerK(): void
    {
        $grafik = GrafikElbow::hitung(self::ELBOW);

        $this->assertSame([1, 2, 3, 4, 5, 6], array_column($grafik['titik'], 'k'));
        $this->assertSame(self::ELBOW, array_column($grafik['titik'], 'nilai', 'k'));
    }

    public function testSumbuXRataDariTitikPertama(): void
    {
        $x = array_column(GrafikElbow::hitung(self::ELBOW)['titik'], 'x');

        $this->assertSame([64.0, 142.0, 220.0, 298.0, 376.0, 454.0], $x);
    }

    public function testNilaiLebihBesarBerartiLebihTinggi(): void
    {
        $y = array_column(GrafikElbow::hitung(self::ELBOW)['titik'], 'y');

        $naik = $y;
        sort($naik);
        $this->assertSame($naik, $y);
        $this->assertGreaterThanOrEqual(40.0, min($y));
        $this->assertLessThanOrEqual(212.0, max($y));
    }

    public function testGarisTickMulaiDariNolDanMencakupNilaiTerbesar(): void
    {
        $tick = GrafikElbow::hitung(self::ELBOW)['tick'];

        $this->assertSame([0.0, 5.0, 10.0, 15.0], array_column($tick, 'nilai'));
        $this->assertSame(212.0, $tick[0]['y']);
        $this->assertSame(40.0, end($tick)['y']);
    }

    public function testLangkahTickBulatUntukBerbagaiSkala(): void
    {
        $this->assertSame([0.0, 1.0, 2.0, 3.0], array_column(GrafikElbow::hitung([1 => 2.78, 2 => 0.7])['tick'], 'nilai'));
        $this->assertSame([0.0, 50.0, 100.0, 150.0], array_column(GrafikElbow::hitung([1 => 120.0, 2 => 40.0])['tick'], 'nilai'));
        $this->assertSame([0.0, 0.2, 0.4], array_column(GrafikElbow::hitung([1 => 0.31, 2 => 0.1])['tick'], 'nilai'));
    }

    public function testBanyakTickTidakLebihDariLima(): void
    {
        foreach ([0.5, 3.7, 12.4, 87.0, 4321.0] as $maks) {
            $this->assertLessThanOrEqual(6, count(GrafikElbow::hitung([1 => $maks, 2 => 0.0])['tick']), (string) $maks);
        }
    }

    public function testSemuaNolTidakMembagiNol(): void
    {
        $grafik = GrafikElbow::hitung([1 => 0.0, 2 => 0.0]);

        $this->assertSame([212.0, 212.0], array_column($grafik['titik'], 'y'));
        $this->assertNotEmpty($grafik['tick']);
    }

    public function testGarisPolylineBerisiSemuaTitik(): void
    {
        $grafik = GrafikElbow::hitung([1 => 10.0, 2 => 5.0, 3 => 0.0]);

        $this->assertSame('64,40 142,126 220,212', $grafik['garis']);
    }

    public function testDeterministik(): void
    {
        $this->assertSame(GrafikElbow::hitung(self::ELBOW), GrafikElbow::hitung(self::ELBOW));
    }

    public function testDataKurangDariEnamTetapBekerja(): void
    {
        $this->assertCount(3, GrafikElbow::hitung([1 => 3.0, 2 => 1.0, 3 => 0.0])['titik']);
    }

    public function testDataKosong(): void
    {
        $this->assertSame(['tick' => [], 'titik' => [], 'garis' => ''], GrafikElbow::hitung([]));
    }
}
