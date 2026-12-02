<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class KMeansTest extends TestCase
{
    // Tabel 3.4: kelurahan A sampai E
    private const DATA = [
        [1.0, 1.0, 1.0, 1.0],
        [0.75, 1.0, 0.6667, 0.6667],
        [0.25, 0.0, 0.3333, 0.3333],
        [0.0, 0.0, 0.0, 0.0],
        [0.5, 0.5, 0.3333, 0.6667],
    ];

    // Tabel 3.6: C, A, E
    private const PUSAT_AWAL = [
        [0.25, 0.0, 0.3333, 0.3333],
        [1.0, 1.0, 1.0, 1.0],
        [0.5, 0.5, 0.3333, 0.6667],
    ];

    // Tabel 3.8
    private const PUSAT_BARU = [
        [0.1250, 0.0, 0.1667, 0.1667],
        [0.8750, 1.0, 0.8334, 0.8334],
        [0.5000, 0.5, 0.3333, 0.6667],
    ];

    private function assertMatriks(array $harapan, array $nyata, float $delta = 0.00006): void
    {
        $this->assertCount(count($harapan), $nyata);
        foreach ($harapan as $i => $baris) {
            foreach ($baris as $j => $nilai) {
                $this->assertEqualsWithDelta($nilai, $nyata[$i][$j], $delta);
            }
        }
    }

    public function testPeluangPusatKeduaSesuaiTabel35(): void
    {
        $peluang = KMeans::peluangPusat(self::DATA, [self::PUSAT_AWAL[0]]);

        $this->assertMatriks([[0.5292, 0.3178, 0.0, 0.0615, 0.0915]], [$peluang]);
        $this->assertEqualsWithDelta(1.0, array_sum($peluang), 1e-9);
    }

    public function testPeluangPusatKetigaSesuaiTabel35(): void
    {
        $peluang = KMeans::peluangPusat(self::DATA, [self::PUSAT_AWAL[0], self::PUSAT_AWAL[1]]);

        $this->assertMatriks([[0.0, 0.2867, 0.0, 0.2867, 0.4266]], [$peluang]);
    }

    public function testJarakSesuaiTabel37(): void
    {
        // baris D dan E di tabel proposal tertukar; nilai di sini mengikuti teks dan Tabel 3.6
        $harapan = [
            [1.5657, 0.0000, 1.0274],
            [1.2134, 0.5336, 0.6509],
            [0.0000, 1.5657, 0.6509],
            [0.5336, 2.0000, 1.0274],
            [0.6509, 1.0274, 0.0000],
        ];

        $nyata = array_map(
            fn ($titik) => array_map(fn ($pusat) => KMeans::jarak($titik, $pusat), self::PUSAT_AWAL),
            self::DATA
        );

        $this->assertMatriks($harapan, $nyata);
    }

    public function testKeanggotaanSesuaiTabel37(): void
    {
        $this->assertSame([1, 1, 0, 0, 2], KMeans::tetapkan(self::DATA, self::PUSAT_AWAL));
    }

    public function testPusatBaruSesuaiTabel38(): void
    {
        $pusat = KMeans::perbaruiPusat(self::DATA, [1, 1, 0, 0, 2], self::PUSAT_AWAL);

        $this->assertMatriks(self::PUSAT_BARU, $pusat, 0.0001);
    }

    public function testJalankanKonvergenDanKategori(): void
    {
        $hasil = KMeans::jalankan(self::DATA, 3, 42, self::PUSAT_AWAL);

        $this->assertSame([1, 1, 0, 0, 2], $hasil['label']);
        $this->assertSame(2, $hasil['iterasi']);
        $this->assertSame(['Rendah', 'Tinggi', 'Sedang'], $hasil['kategori']);
        $this->assertMatriks(self::PUSAT_BARU, $hasil['pusat'], 0.0001);
    }

    public function testSeed42Deterministik(): void
    {
        $this->assertSame(
            KMeans::pilihPusatAwal(self::DATA, 3, 42),
            KMeans::pilihPusatAwal(self::DATA, 3, 42)
        );
        $this->assertSame(KMeans::jalankan(self::DATA, 3, 42), KMeans::jalankan(self::DATA, 3, 42));
    }

    public function testSeed42HasilTetap(): void
    {
        $pusat = KMeans::pilihPusatAwal(self::DATA, 3, 42);
        $this->assertSame([self::DATA[2], self::DATA[1], self::DATA[4]], $pusat);

        $hasil = KMeans::jalankan(self::DATA, 3, 42);
        $this->assertSame([1, 1, 0, 0, 2], $hasil['label']);
        $this->assertSame(['Rendah', 'Tinggi', 'Sedang'], $hasil['kategori']);
    }

    public function testPusatAwalBerbedaDanBerasalDariData(): void
    {
        $pusat = KMeans::pilihPusatAwal(self::DATA, 3, 42);

        $this->assertCount(3, array_unique(array_map('json_encode', $pusat)));
        foreach ($pusat as $p) {
            $this->assertContains($p, self::DATA);
        }
    }

    public function testSeedBerbedaTetapMenghasilkanTigaCluster(): void
    {
        foreach ([1, 7, 99] as $seed) {
            $hasil = KMeans::jalankan(self::DATA, 3, $seed);

            $this->assertCount(5, $hasil['label']);
            $this->assertCount(3, array_unique($hasil['label']));
        }
    }

    public function testClusterKosongDiisiTitikTerjauh(): void
    {
        $data = [[0.0, 0.0, 0.0, 0.0], [0.1, 0.1, 0.1, 0.1], [1.0, 1.0, 1.0, 1.0]];
        $pusatKembar = [[0.0, 0.0, 0.0, 0.0], [0.0, 0.0, 0.0, 0.0]];

        $hasil = KMeans::jalankan($data, 2, 42, $pusatKembar);

        $this->assertSame($hasil['label'][0], $hasil['label'][1]);
        $this->assertNotSame($hasil['label'][0], $hasil['label'][2]);
    }

    public function testBatasIterasi(): void
    {
        $hasil = KMeans::jalankan(self::DATA, 3, 42, self::PUSAT_AWAL, 1);

        $this->assertSame(1, $hasil['iterasi']);
    }

    public function testKategoriDariJumlahCentroid(): void
    {
        $pusat = [[0.9, 0.9, 0.9, 0.9], [0.1, 0.1, 0.1, 0.1], [0.5, 0.5, 0.5, 0.5]];

        $this->assertSame(['Tinggi', 'Rendah', 'Sedang'], KMeans::kategori($pusat));
    }

    public function testKategoriHanyaUntukTigaCluster(): void
    {
        $this->assertNull(KMeans::jalankan(self::DATA, 2, 42)['kategori']);
        $this->assertNull(KMeans::jalankan(self::DATA, 4, 42)['kategori']);
    }

    public function testKLebihBesarDariDataDitolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        KMeans::jalankan(self::DATA, 6, 42);
    }
}
