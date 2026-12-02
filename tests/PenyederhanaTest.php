<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class PenyederhanaTest extends TestCase
{
    // lingkaran berjari-jari 0,01 derajat dengan banyak titik
    private function lingkaran(int $titik): array
    {
        $cincin = [];
        for ($i = 0; $i < $titik; $i++) {
            $sudut = 2 * M_PI * $i / $titik;
            $cincin[] = [131.25 + 0.01 * cos($sudut), -0.88 + 0.01 * sin($sudut)];
        }
        $cincin[] = $cincin[0];

        return $cincin;
    }

    public function testTitikSejajarDibuang(): void
    {
        $hasil = Penyederhana::polygon([[[0, 0], [1, 0], [2, 0], [2, 2], [0, 2], [0, 0]]]);

        $this->assertEquals([[[0, 0], [2, 0], [2, 2], [0, 2], [0, 0]]], $hasil);
    }

    public function testTitikMenonjolDipertahankan(): void
    {
        $hasil = Penyederhana::polygon([[[0, 0], [1, 0.001], [2, 0], [2, 2], [0, 2], [0, 0]]]);

        $this->assertCount(6, $hasil[0]);
    }

    public function testLekukanKecilDiratakan(): void
    {
        $cincin = [[0, 0]];
        for ($i = 1; $i < 100; $i++) {
            $cincin[] = [$i * 0.01, ($i % 2) * 0.00001];
        }
        array_push($cincin, [1, 1], [0, 1], [0, 0]);

        $hasil = Penyederhana::polygon([$cincin]);

        $this->assertLessThan(10, count($hasil[0]));
    }

    public function testCincinTetapTertutupDanBanyakTitikBerkurang(): void
    {
        $hasil = Penyederhana::polygon([$this->lingkaran(2000)]);

        $this->assertSame($hasil[0][0], end($hasil[0]));
        $this->assertGreaterThanOrEqual(4, count($hasil[0]));
        $this->assertLessThan(300, count($hasil[0]));
    }

    public function testPresisiLimaDesimalDanTanpaKetinggian(): void
    {
        $hasil = Penyederhana::polygon([[[131.123456789, -0.987654321, 5.0], [131.2, -0.9, 0], [131.3, -0.95, 0], [131.123456789, -0.987654321, 5.0]]]);

        $this->assertSame([131.12346, -0.98765], $hasil[0][0]);
        $this->assertCount(2, $hasil[0][1]);
    }

    public function testCincinKecilTidakRusak(): void
    {
        $segitiga = [[131.1, -0.9], [131.2, -0.9], [131.15, -0.85], [131.1, -0.9]];

        $this->assertSame([$segitiga], Penyederhana::polygon([$segitiga]));
    }

    public function testLubangYangMenciutDibuangTapiLuarTetap(): void
    {
        $luar = [[0, 0], [1, 0], [1, 1], [0, 1], [0, 0]];
        $lubang = [[0.5, 0.5], [0.50002, 0.5], [0.50002, 0.50002], [0.5, 0.5]];

        $hasil = Penyederhana::polygon([$luar, $lubang]);

        $this->assertCount(1, $hasil);
        $this->assertEquals($luar, $hasil[0]);
    }

    public function testImporMenyimpanGeometriYangSudahDisederhanakan(): void
    {
        $padat = $this->lingkaran(3000);
        $fitur = [['nama' => 'Kelurahan Contoh', 'distrik' => 'Distrik A', 'polygon' => [[$padat]]]];
        $wilayah = [['id' => 1, 'nama' => 'Kelurahan Contoh', 'distrik' => 'Distrik A']];

        ['geometri' => $geometri] = ImporGeoJson::cocokkan($fitur, $wilayah);

        $simpan = json_decode($geometri[1], true);
        $this->assertSame('Polygon', $simpan['type']);
        $this->assertLessThan(300, count($simpan['coordinates'][0]));
        $this->assertLessThan(strlen(json_encode([$padat])) / 5, strlen($geometri[1]));
    }
}
