<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class PetaPublikTest extends TestCase
{
    private const KOTAK = '{"type":"Polygon","coordinates":[[[131.2,-0.9],[131.3,-0.9],[131.3,-0.8],[131.2,-0.9]]]}';

    private static function baris(int $id, string $nama, ?string $kategori, ?string $geometri = self::KOTAK): array
    {
        return ['id' => $id, 'nama' => $nama, 'distrik' => 'Distrik ' . $nama, 'kategori' => $kategori, 'geometri' => $geometri];
    }

    private static function rekap(int $id, int $tahun, int $kasus, int $bulan = 12): array
    {
        return ['kelurahan_id' => $id, 'tahun' => $tahun, 'jumlah_kasus' => $kasus, 'bulan_data' => $bulan];
    }

    private const TAHUN = [2024 => ['tahun' => 2024, 'bulan' => 12], 2025 => ['tahun' => 2025, 'bulan' => 3]];

    public function testFeatureCollectionDenganSatuFiturPerKelurahan(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', 'Tinggi'), self::baris(2, 'B', 'Rendah')], [], self::TAHUN, true);

        $this->assertSame('FeatureCollection', $peta['type']);
        $this->assertCount(2, $peta['features']);
        $this->assertSame('Feature', $peta['features'][0]['type']);
        $this->assertSame('Polygon', $peta['features'][0]['geometry']['type']);
    }

    public function testPropertiHanyaAgregat(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', 'Tinggi')], [], self::TAHUN, true);

        $this->assertSame(['nama', 'distrik', 'kategori', 'kasus'], array_keys($peta['features'][0]['properties']));
        $this->assertSame(['A', 'Distrik A', 'Tinggi'], array_slice(array_values($peta['features'][0]['properties']), 0, 3));
    }

    public function testKasusPerTahunMengikutiDaftarTahun(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', 'Tinggi')], [self::rekap(1, 2024, 5), self::rekap(1, 2025, 2, 3)], self::TAHUN, true);

        $this->assertSame(
            [
                ['tahun' => 2024, 'jumlah' => 5, 'berjalan' => false, 'setaraTahun' => 5.0],
                ['tahun' => 2025, 'jumlah' => 2, 'berjalan' => true, 'setaraTahun' => 8.0],
            ],
            $peta['features'][0]['properties']['kasus']
        );
    }

    public function testTahunTanpaRekapKelurahanDianggapNol(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', 'Rendah')], [self::rekap(1, 2024, 1)], self::TAHUN, true);

        $this->assertSame(['tahun' => 2025, 'jumlah' => 0, 'berjalan' => true, 'setaraTahun' => 0.0], $peta['features'][0]['properties']['kasus'][1]);
    }

    public function testRekapKelurahanLainTidakTercampur(): void
    {
        $peta = PetaPublik::susun(
            [self::baris(1, 'A', 'Tinggi'), self::baris(2, 'B', 'Tinggi')],
            [self::rekap(1, 2024, 9), self::rekap(2, 2024, 4)],
            self::TAHUN,
            true
        );

        $this->assertSame([9, 4], [$peta['features'][0]['properties']['kasus'][0]['jumlah'], $peta['features'][1]['properties']['kasus'][0]['jumlah']]);
    }

    public function testRingkasanMenghitungKategoriDariSemuaKelurahan(): void
    {
        $peta = PetaPublik::susun(
            [self::baris(1, 'A', 'Tinggi'), self::baris(2, 'B', 'Rendah'), self::baris(3, 'C', 'Rendah'), self::baris(4, 'D', 'Sedang', null)],
            [],
            self::TAHUN,
            true
        );

        $this->assertSame(['Tinggi' => 1, 'Sedang' => 1, 'Rendah' => 2, 'total' => 4], $peta['ringkasan']);
        $this->assertCount(3, $peta['features']);
    }

    public function testTanpaHasilKategoriNullDanRingkasanNol(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', null)], [], self::TAHUN, false);

        $this->assertFalse($peta['ada_hasil']);
        $this->assertNull($peta['features'][0]['properties']['kategori']);
        $this->assertSame(['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0, 'total' => 1], $peta['ringkasan']);
    }

    public function testKelurahanTanpaHasilDiSampingHasilTetapNull(): void
    {
        $peta = PetaPublik::susun([self::baris(1, 'A', 'Tinggi'), self::baris(2, 'B', null)], [], self::TAHUN, true);

        $this->assertNull($peta['features'][1]['properties']['kategori']);
        $this->assertSame(1, $peta['ringkasan']['Tinggi']);
        $this->assertSame(2, $peta['ringkasan']['total']);
    }

    public function testGeometriRusakAtauKosongDilewati(): void
    {
        $peta = PetaPublik::susun(
            [self::baris(1, 'A', 'Tinggi', '{bukan json'), self::baris(2, 'B', 'Tinggi', null), self::baris(3, 'C', 'Tinggi', '{"type":"Point","coordinates":[1,2]}'), self::baris(4, 'D', 'Tinggi')],
            [],
            self::TAHUN,
            true
        );

        $this->assertSame(['D'], array_column(array_column($peta['features'], 'properties'), 'nama'));
        $this->assertSame(4, $peta['ringkasan']['total']);
    }

    public function testMultiPolygonDiterima(): void
    {
        $multi = '{"type":"MultiPolygon","coordinates":[[[[131.2,-0.9],[131.3,-0.9],[131.3,-0.8],[131.2,-0.9]]]]}';

        $peta = PetaPublik::susun([self::baris(1, 'A', 'Sedang', $multi)], [], self::TAHUN, true);

        $this->assertSame('MultiPolygon', $peta['features'][0]['geometry']['type']);
    }

    public function testDaftarTahunDisertakan(): void
    {
        $peta = PetaPublik::susun([], [], self::TAHUN, true);

        $this->assertSame([['tahun' => 2024, 'berjalan' => false], ['tahun' => 2025, 'berjalan' => true]], $peta['tahun']);
        $this->assertSame([], $peta['features']);
    }

    public function testDeterministik(): void
    {
        $args = [[self::baris(1, 'A', 'Tinggi')], [self::rekap(1, 2024, 3)], self::TAHUN, true];

        $this->assertSame(json_encode(PetaPublik::susun(...$args)), json_encode(PetaPublik::susun(...$args)));
    }
}
