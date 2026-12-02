<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class ElbowTest extends TestCase
{
    // tiga gerombol jelas: rendah, sedang, tinggi
    private const DATA = [
        [0.0, 0.0, 0.0, 0.0], [0.05, 0.0, 0.1, 0.05], [0.1, 0.05, 0.0, 0.0], [0.0, 0.1, 0.05, 0.1],
        [0.5, 0.5, 0.5, 0.5], [0.55, 0.5, 0.45, 0.5], [0.5, 0.45, 0.5, 0.55], [0.45, 0.5, 0.5, 0.5],
        [1.0, 1.0, 1.0, 1.0], [0.95, 1.0, 0.9, 1.0], [1.0, 0.9, 1.0, 0.95], [0.9, 1.0, 1.0, 1.0],
    ];

    // Tabel 3.4
    private const SAMPEL = [
        [1.0, 1.0, 1.0, 1.0],
        [0.75, 1.0, 0.6667, 0.6667],
        [0.25, 0.0, 0.3333, 0.3333],
        [0.0, 0.0, 0.0, 0.0],
        [0.5, 0.5, 0.3333, 0.6667],
    ];

    public function testKunciKSatuSampaiEnam(): void
    {
        $this->assertSame([1, 2, 3, 4, 5, 6], array_keys(Elbow::hitung(self::DATA)));
    }

    public function testWcssMenurunMonoton(): void
    {
        $wcss = array_values(Elbow::hitung(self::DATA));

        for ($i = 1; $i < count($wcss); $i++) {
            $this->assertLessThanOrEqual($wcss[$i - 1] + 1e-9, $wcss[$i]);
        }
    }

    public function testDeterministikDenganSeedSama(): void
    {
        $this->assertSame(Elbow::hitung(self::DATA, 42), Elbow::hitung(self::DATA, 42));
    }

    public function testKSatuSamaDenganJumlahKuadratKeRataRata(): void
    {
        $rata = array_map(fn ($kolom) => array_sum($kolom) / count($kolom), [
            array_column(self::SAMPEL, 0), array_column(self::SAMPEL, 1),
            array_column(self::SAMPEL, 2), array_column(self::SAMPEL, 3),
        ]);
        $harapan = 0.0;
        foreach (self::SAMPEL as $titik) {
            foreach ($titik as $d => $nilai) {
                $harapan += ($nilai - $rata[$d]) ** 2;
            }
        }

        $this->assertEqualsWithDelta($harapan, Elbow::hitung(self::SAMPEL)[1], 1e-9);
    }

    public function testKSamaDenganJumlahDataWcssNol(): void
    {
        $this->assertEqualsWithDelta(0.0, Elbow::hitung(self::SAMPEL)[5], 1e-9);
    }

    public function testDataKurangDariEnamHanyaSampaiJumlahData(): void
    {
        $this->assertSame([1, 2, 3, 4, 5], array_keys(Elbow::hitung(self::SAMPEL)));
    }

    public function testSikuDiTigaPadaGerombolTiga(): void
    {
        $wcss = Elbow::hitung(self::DATA);

        $this->assertGreaterThan($wcss[2] - $wcss[3], $wcss[1] - $wcss[2]);
        $this->assertGreaterThan($wcss[3] - $wcss[4], $wcss[2] - $wcss[3]);
        $this->assertLessThan(($wcss[2] - $wcss[3]) / 5, $wcss[3] - $wcss[4]);
    }

    public function testWcssSesuaiPerhitunganLangsung(): void
    {
        $hasil = KMeans::jalankan(self::DATA, 3, 42);
        $langsung = 0.0;
        foreach (self::DATA as $i => $titik) {
            $langsung += KMeans::jarakKuadrat($titik, $hasil['pusat'][$hasil['label'][$i]]);
        }

        $this->assertEqualsWithDelta($langsung, Elbow::hitung(self::DATA)[3], 1e-9);
    }
}
