<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class MinMaxNormalizerTest extends TestCase
{
    private const DATA = [
        [4, 3, 3, 3.6],
        [3, 3, 2, 2.4],
        [1, 1, 1, 1.2],
        [0, 1, 0, 0.0],
        [2, 2, 1, 2.4],
    ];

    private const TABEL_34 = [
        [1.0000, 1.0000, 1.0000, 1.0000],
        [0.7500, 1.0000, 0.6667, 0.6667],
        [0.2500, 0.0000, 0.3333, 0.3333],
        [0.0000, 0.0000, 0.0000, 0.0000],
        [0.5000, 0.5000, 0.3333, 0.6667],
    ];

    public function testSesuaiTabel34(): void
    {
        $hasil = MinMaxNormalizer::minMax(self::DATA);

        foreach (self::TABEL_34 as $i => $baris) {
            foreach ($baris as $j => $nilai) {
                $this->assertEqualsWithDelta($nilai, $hasil[$i][$j], 0.00005);
            }
        }
    }

    public function testMaksSamaDenganMinJadiNol(): void
    {
        $hasil = MinMaxNormalizer::minMax([[5, 1], [5, 2], [5, 3]]);

        $this->assertSame([0.0, 0.0, 0.0], array_column($hasil, 0));
        $this->assertEqualsWithDelta(0.5, $hasil[1][1], 1e-9);
    }

    public function testDataKosong(): void
    {
        $this->assertSame([], MinMaxNormalizer::minMax([]));
    }

    public function testAnnualisasiLaluNormalisasiSampel(): void
    {
        $x4 = [Annualizer::hitung(3, 10), Annualizer::hitung(2, 10), Annualizer::hitung(1, 10), 0.0, Annualizer::hitung(2, 10)];
        $hasil = MinMaxNormalizer::minMax(array_map(fn ($n) => [$n], $x4));

        $this->assertEqualsWithDelta(0.6667, $hasil[1][0], 0.00005);
        $this->assertEqualsWithDelta(0.3333, $hasil[2][0], 0.00005);
    }
}
