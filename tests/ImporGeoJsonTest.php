<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/ContohGeoJson.php';

class ImporGeoJsonTest extends TestCase
{
    use ContohGeoJson;

    private const WILAYAH = [
        ['id' => 1, 'nama' => 'Remu', 'distrik' => 'Distrik Sorong'],
        ['id' => 2, 'nama' => 'Kelurahan Klasaman', 'distrik' => 'Sorong Timur'],
        ['id' => 3, 'nama' => 'Kembar', 'distrik' => 'Utara'],
        ['id' => 4, 'nama' => 'Kembar', 'distrik' => 'Selatan'],
    ];

    private function cocokkan(array ...$fitur): array
    {
        return ImporGeoJson::cocokkan(ImporGeoJson::baca($this->koleksi(...$fitur)), self::WILAYAH);
    }

    public function testPolygonDanMultiPolygonDibaca(): void
    {
        $multi = ['type' => 'MultiPolygon', 'coordinates' => [[$this->cincin()], [$this->cincin(0.01)]]];
        $fitur = ImporGeoJson::baca($this->koleksi($this->fitur('Remu'), $this->fitur('Klasaman', $multi)));

        $this->assertSame(['Remu', 'Klasaman'], array_column($fitur, 'nama'));
        $this->assertCount(1, $fitur[0]['polygon']);
        $this->assertCount(2, $fitur[1]['polygon']);
    }

    public function testAwalanBomDanKetinggianDiabaikan(): void
    {
        $cincin = array_map(fn ($titik) => [...$titik, 12.5], $this->cincin());
        $isi = "\xEF\xBB\xBF" . $this->koleksi($this->fitur('Remu', ['type' => 'Polygon', 'coordinates' => [$cincin]]));

        $this->assertSame($this->cincin(), ImporGeoJson::baca($isi)[0]['polygon'][0][0]);
    }

    public static function kunciNama(): array
    {
        return [['nama'], ['NAMA'], ['name'], ['kelurahan'], ['WADMKD'], ['nmdesa'], ['NAMOBJ'], ['desa']];
    }

    #[DataProvider('kunciNama')]
    public function testNamaDiambilDariPropertiYangUmum(string $kunci): void
    {
        $fitur = ['properties' => [$kunci => 'Remu']] + $this->fitur('x');

        $this->assertSame('Remu', ImporGeoJson::baca($this->koleksi($fitur))[0]['nama']);
    }

    public static function berkasTidakValid(): array
    {
        $dengan = fn (mixed $geometri) => self::koleksi(['type' => 'Feature', 'properties' => ['nama' => 'Remu'], 'geometry' => $geometri]);
        $polygon = fn (array $cincin) => $dengan(['type' => 'Polygon', 'coordinates' => [$cincin]]);
        $bukanJson = 'Berkas bukan JSON yang valid.';
        $bukanKoleksi = 'Berkas harus berupa GeoJSON FeatureCollection yang berisi wilayah.';
        $bentuk = 'Koordinat fitur ke-1 tidak membentuk poligon yang utuh.';
        $rentang = 'Koordinat fitur ke-1 di luar rentang derajat. Simpan berkas dalam sistem koordinat WGS 84.';

        return [
            'kosong' => ['', $bukanJson],
            'teks biasa' => ['halo', $bukanJson],
            'json terpotong' => ['{"type":"FeatureCollection","features":[', $bukanJson],
            'json bersarang terlalu dalam' => [str_repeat('[', 100) . str_repeat(']', 100), $bukanJson],
            'angka' => ['5', $bukanKoleksi],
            'larik' => ['[1,2]', $bukanKoleksi],
            'satu feature' => [json_encode(self::fitur('Remu')), $bukanKoleksi],
            'tanpa fitur' => ['{"type":"FeatureCollection","features":[]}', $bukanKoleksi],
            'features bukan larik' => ['{"type":"FeatureCollection","features":"x"}', $bukanKoleksi],
            'titik' => [$dengan(['type' => 'Point', 'coordinates' => [131.2, -0.8]]), 'Fitur ke-1 bertipe Point. Hanya Polygon atau MultiPolygon yang diterima.'],
            'garis' => [$dengan(['type' => 'LineString', 'coordinates' => self::cincin()]), 'Fitur ke-1 bertipe LineString. Hanya Polygon atau MultiPolygon yang diterima.'],
            'tanpa geometri' => [$dengan(null), 'Fitur ke-1 bertipe kosong. Hanya Polygon atau MultiPolygon yang diterima.'],
            'fitur bukan objek' => ['{"type":"FeatureCollection","features":[7]}', 'Fitur ke-1 bertipe kosong. Hanya Polygon atau MultiPolygon yang diterima.'],
            'koordinat hilang' => [$dengan(['type' => 'Polygon']), $bentuk],
            'polygon tanpa cincin' => [$dengan(['type' => 'Polygon', 'coordinates' => []]), $bentuk],
            'cincin kurang dari empat titik' => [$polygon([[131, 0], [132, 0], [131, 0]]), $bentuk],
            'cincin tidak tertutup' => [$polygon([[131, 0], [132, 0], [132, 1], [131, 1]]), $bentuk],
            'titik berupa teks' => [$polygon([['a', 0], [132, 0], [132, 1], ['a', 0]]), $bentuk],
            'titik satu angka' => [$polygon([[131], [132, 0], [132, 1], [131]]), $bentuk],
            'koordinat UTM' => [$polygon([[750000, 9900000], [750100, 9900000], [750100, 9900100], [750000, 9900000]]), $rentang],
            'lintang di luar rentang' => [$polygon([[0, 131], [1, 131], [1, 132], [0, 131]]), $rentang],
        ];
    }

    #[DataProvider('berkasTidakValid')]
    public function testBerkasTidakValidDitolak(string $isi, string $pesan): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($pesan);

        ImporGeoJson::baca($isi);
    }

    public function testSatuFiturSalahMenolakSeluruhBerkas(): void
    {
        $this->expectExceptionMessage('Fitur ke-2 bertipe Point.');

        $this->cocokkan($this->fitur('Remu'), $this->fitur('x', ['type' => 'Point', 'coordinates' => [131, 0]]));
    }

    public function testPencocokanNamaTanpaMembedakanHurufSpasiDanAwalan(): void
    {
        $hasil = $this->cocokkan($this->fitur('  KELURAHAN   remu '), $this->fitur('klasaman'));

        $this->assertSame([1, 2], array_keys($hasil['geometri']));
        $this->assertSame([], $hasil['tidakCocok']);
        $this->assertSame(['type' => 'Polygon', 'coordinates' => [$this->cincin()]], json_decode($hasil['geometri'][1], true));
    }

    public function testNamaTidakDikenalDanTanpaNamaDilaporkan(): void
    {
        $tanpaNama = ['properties' => null] + $this->fitur('x');

        $hasil = $this->cocokkan($this->fitur('Remu'), $this->fitur('Antah'), $this->fitur('Antah'), $tanpaNama);

        $this->assertSame([1], array_keys($hasil['geometri']));
        $this->assertSame(['Antah', '(tanpa nama)'], $hasil['tidakCocok']);
    }

    public function testNamaKembarDibedakanLewatDistrik(): void
    {
        $hasil = $this->cocokkan($this->fitur('Kembar', distrik: 'Distrik Selatan'), $this->fitur('Kembar'));

        $this->assertSame([4], array_keys($hasil['geometri']));
        $this->assertSame(['Kembar'], $hasil['tidakCocok']);
    }

    public function testNamaTunggalTetapCocokWalauDistrikBerbeda(): void
    {
        $this->assertSame([1], array_keys($this->cocokkan($this->fitur('Remu', distrik: 'Lain'))['geometri']));
    }

    public function testBeberapaFiturSatuKelurahanDigabung(): void
    {
        $kedua = ['type' => 'Polygon', 'coordinates' => [$this->cincin(0.01)]];

        $hasil = $this->cocokkan($this->fitur('Remu'), $this->fitur('Remu', $kedua));

        $geometri = json_decode($hasil['geometri'][1], true);
        $this->assertSame('MultiPolygon', $geometri['type']);
        $this->assertSame([[$this->cincin()], [$this->cincin(0.01)]], $geometri['coordinates']);
    }
}
