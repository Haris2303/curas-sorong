<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class SilhouetteTest extends TestCase
{
    // titik di sepanjang sumbu pertama agar jarak mudah dihitung tangan
    private const GARIS = [[0, 0, 0, 0], [1, 0, 0, 0], [5, 0, 0, 0], [6, 0, 0, 0], [20, 0, 0, 0]];

    public function testContohHitungTangan(): void
    {
        // titik 0: a = 1, b = rata-rata(5, 6) = 5,5, s = (5,5 - 1) / 5,5 = 0,8182
        // titik 1: a = 1, b = rata-rata(4, 5) = 4,5, s = 3,5 / 4,5 = 0,7778
        // titik 4: cluster satu objek, s = 0
        $hasil = Silhouette::hitung(self::GARIS, [0, 0, 1, 1, 2]);

        $harapan = [0.8182, 0.7778, 0.7778, 0.8182, 0.0];
        foreach ($harapan as $i => $nilai) {
            $this->assertEqualsWithDelta($nilai, $hasil['objek'][$i], 0.00005);
        }
        $this->assertEqualsWithDelta(0.7980, $hasil['cluster'][0], 0.00005);
        $this->assertEqualsWithDelta(0.7980, $hasil['cluster'][1], 0.00005);
        $this->assertSame(0.0, $hasil['cluster'][2]);
        $this->assertEqualsWithDelta(0.6384, $hasil['rata'], 0.00005);
    }

    public function testClusterSatuObjekBernilaiNol(): void
    {
        $hasil = Silhouette::hitung(self::GARIS, [0, 0, 0, 0, 1]);

        $this->assertSame(0.0, $hasil['objek'][4]);
        $this->assertSame(0.0, $hasil['cluster'][1]);
    }

    public function testBNegatifUntukPelabelanBuruk(): void
    {
        // titik 0: a = 5, b = rata-rata(1, 6) = 3,5, s = (3,5 - 5) / 5 = -0,3
        $hasil = Silhouette::hitung([[0, 0, 0, 0], [1, 0, 0, 0], [5, 0, 0, 0], [6, 0, 0, 0]], [0, 1, 0, 1]);

        $this->assertEqualsWithDelta(-0.3, $hasil['objek'][0], 1e-9);
        $this->assertLessThan(0, $hasil['rata']);
    }

    public function testBMemakaiClusterLainTerdekat(): void
    {
        // titik 0: b = min(rata-rata cluster 1 = 5,5, cluster 2 = 20) = 5,5
        $hasil = Silhouette::hitung(self::GARIS, [0, 0, 1, 1, 2]);

        $this->assertEqualsWithDelta((5.5 - 1) / 5.5, $hasil['objek'][0], 1e-9);
    }

    public function testRentangMinusSatuSampaiSatu(): void
    {
        $data = [];
        mt_srand(7);
        for ($i = 0; $i < 30; $i++) {
            $data[] = [mt_rand() / mt_getrandmax(), mt_rand() / mt_getrandmax(), mt_rand() / mt_getrandmax(), mt_rand() / mt_getrandmax()];
        }

        $kmeans = KMeans::jalankan($data, 3, 42)['label'];
        $acak = array_map(fn () => mt_rand(0, 2), $data);

        foreach ([$kmeans, $acak] as $label) {
            $hasil = Silhouette::hitung($data, $label);
            foreach ($hasil['objek'] as $s) {
                $this->assertGreaterThanOrEqual(-1.0, $s);
                $this->assertLessThanOrEqual(1.0, $s);
            }
            $this->assertGreaterThanOrEqual(-1.0, $hasil['rata']);
            $this->assertLessThanOrEqual(1.0, $hasil['rata']);
        }
    }

    public function testRataKeseluruhanAdalahRataObjek(): void
    {
        $hasil = Silhouette::hitung(self::GARIS, [0, 0, 1, 1, 2]);

        $this->assertEqualsWithDelta(array_sum($hasil['objek']) / 5, $hasil['rata'], 1e-12);
    }

    public function testKunciClusterMengikutiLabelAsli(): void
    {
        $hasil = Silhouette::hitung(self::GARIS, [5, 5, 9, 9, 2]);

        $this->assertSame([2, 5, 9], array_keys($hasil['cluster']));
        $this->assertEqualsWithDelta(0.7980, $hasil['cluster'][5], 0.00005);
    }

    public function testKSatuDitolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Silhouette::hitung(self::GARIS, [0, 0, 0, 0, 0]);
    }

    public function testJumlahLabelHarusSamaDenganData(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Silhouette::hitung(self::GARIS, [0, 1]);
    }

    public function testDataKembarTidakMembagiNol(): void
    {
        $hasil = Silhouette::hitung([[1, 1, 1, 1], [1, 1, 1, 1], [1, 1, 1, 1], [1, 1, 1, 1]], [0, 0, 1, 1]);

        $this->assertSame(0.0, $hasil['rata']);
    }

    public function testDeterministik(): void
    {
        $this->assertSame(
            Silhouette::hitung(self::GARIS, [0, 0, 1, 1, 2]),
            Silhouette::hitung(self::GARIS, [0, 0, 1, 1, 2])
        );
    }
}
