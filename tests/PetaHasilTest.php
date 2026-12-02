<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class PetaHasilTest extends TestCase
{
    private static function persegi(float $lon, float $lat, float $sisi = 0.01): array
    {
        return [[$lon, $lat], [$lon + $sisi, $lat], [$lon + $sisi, $lat + $sisi], [$lon, $lat + $sisi], [$lon, $lat]];
    }

    private static function wilayah(string $nama, string $kategori, array $geometri): array
    {
        return ['nama' => $nama, 'kategori' => $kategori, 'geometri' => json_encode($geometri)];
    }

    private static function polygon(float $lon, float $lat, float $sisi = 0.01): array
    {
        return ['type' => 'Polygon', 'coordinates' => [self::persegi($lon, $lat, $sisi)]];
    }

    private function angka(string $d): array
    {
        preg_match_all('/(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $d, $cocok);

        return [array_map('floatval', $cocok[1]), array_map('floatval', $cocok[2])];
    }

    public function testMasukDalamKanvas(): void
    {
        $hasil = PetaHasil::hitung([self::wilayah('A', 'Tinggi', self::polygon(131.2, -0.9)), self::wilayah('B', 'Rendah', self::polygon(131.3, -0.8))]);

        foreach ($hasil as $wilayah) {
            [$x, $y] = $this->angka($wilayah['d']);
            $this->assertGreaterThanOrEqual(0.0, min($x));
            $this->assertLessThanOrEqual(PetaHasil::LEBAR, max($x));
            $this->assertGreaterThanOrEqual(0.0, min($y));
            $this->assertLessThanOrEqual(PetaHasil::TINGGI, max($y));
        }
    }

    public function testUtaraDiAtasDanTimurDiKanan(): void
    {
        $hasil = PetaHasil::hitung([self::wilayah('barat', 'Tinggi', self::polygon(131.2, -0.9)), self::wilayah('timurLaut', 'Rendah', self::polygon(131.3, -0.8))]);

        [$xBarat, $yBarat] = $this->angka($hasil[0]['d']);
        [$xTimur, $yTimur] = $this->angka($hasil[1]['d']);
        $this->assertGreaterThan(max($xBarat), min($xTimur) - 0.001);
        $this->assertLessThan(min($yBarat), max($yTimur));
    }

    public function testSkalaSamaDiKeduaSumbu(): void
    {
        // dekat khatulistiwa: persegi 1 x 1 derajat tetap hampir persegi di layar
        $hasil = PetaHasil::hitung([self::wilayah('A', 'Tinggi', self::polygon(131.0, -0.5, 1.0))]);

        [$x, $y] = $this->angka($hasil[0]['d']);
        $lebar = max($x) - min($x);
        $tinggi = max($y) - min($y);
        $this->assertEqualsWithDelta(1.0, $lebar / $tinggi, 0.001);
    }

    public function testSisiTerpanjangMengisiKanvas(): void
    {
        $hasil = PetaHasil::hitung([self::wilayah('A', 'Tinggi', ['type' => 'Polygon', 'coordinates' => [[[131.0, -1.0], [131.5, -1.0], [131.5, -0.9], [131.0, -0.9], [131.0, -1.0]]]])]);

        [$x] = $this->angka($hasil[0]['d']);
        $this->assertEqualsWithDelta(PetaHasil::LEBAR - 2 * PetaHasil::PINGGIR, max($x) - min($x), 0.5);
    }

    public function testMultiPolygonMenjadiDuaSubjalur(): void
    {
        $geometri = ['type' => 'MultiPolygon', 'coordinates' => [[self::persegi(131.2, -0.9)], [self::persegi(131.25, -0.9)]]];

        $hasil = PetaHasil::hitung([self::wilayah('A', 'Sedang', $geometri)]);

        $this->assertSame(2, substr_count($hasil[0]['d'], 'M'));
        $this->assertSame(2, substr_count($hasil[0]['d'], 'Z'));
    }

    public function testLubangDalamPolygonJugaMenjadiSubjalur(): void
    {
        $geometri = ['type' => 'Polygon', 'coordinates' => [self::persegi(131.2, -0.9, 0.02), self::persegi(131.205, -0.895, 0.005)]];

        $this->assertSame(2, substr_count(PetaHasil::hitung([self::wilayah('A', 'Sedang', $geometri)])[0]['d'], 'M'));
    }

    public function testMembawaNamaDanKategori(): void
    {
        $hasil = PetaHasil::hitung([self::wilayah('Remu', 'Tinggi', self::polygon(131.2, -0.9))]);

        $this->assertSame(['Remu', 'Tinggi'], [$hasil[0]['nama'], $hasil[0]['kategori']]);
    }

    public function testGeometriRusakAtauAsingDilewati(): void
    {
        $hasil = PetaHasil::hitung([
            ['nama' => 'rusak', 'kategori' => 'Tinggi', 'geometri' => '{bukan json'],
            self::wilayah('titik', 'Tinggi', ['type' => 'Point', 'coordinates' => [131.2, -0.9]]),
            self::wilayah('kosong', 'Tinggi', ['type' => 'Polygon', 'coordinates' => []]),
            self::wilayah('bagus', 'Rendah', self::polygon(131.2, -0.9)),
        ]);

        $this->assertSame(['bagus'], array_column($hasil, 'nama'));
    }

    public function testTanpaWilayah(): void
    {
        $this->assertSame([], PetaHasil::hitung([]));
    }
}
