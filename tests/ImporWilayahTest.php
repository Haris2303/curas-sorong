<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/ContohGeoJson.php';

class ImporWilayahTest extends TestCase
{
    use AdminUji;
    use ContohGeoJson;

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function unggah(string $isi, string $namaBerkas = 'batas.geojson', ?string $token = null): array
    {
        $token ??= $this->token($this->ambil('/admin/wilayah', $this->sesi)[1]);

        return $this->kirimBerkas($this->url . '/admin/wilayah/impor', ['_token' => $token], 'geojson', $namaBerkas, $isi, $this->sesi);
    }

    private function jumlahBerbatas(): int
    {
        return $this->db()->query('SELECT COUNT(geometry_json) FROM kelurahan')->fetchColumn();
    }

    private function halaman(): DOMXPath
    {
        return $this->parse($this->ambil('/admin/wilayah', $this->sesi)[1]);
    }

    private function assertDitolak(array $respons, string $pesan): void
    {
        $dom = $this->parse($respons[1]);

        $this->assertSame(422, $respons[0]);
        $this->assertSame('Impor ditolak', $this->teks($dom, "//div[contains(@class,'alert-galat')]//b"));
        $this->assertSame($pesan, $this->teks($dom, "//div[contains(@class,'alert-galat')]//span"));
        $this->assertSame(0, $this->jumlahBerbatas());
    }

    public function testPanelImporSesuaiDesain(): void
    {
        $dom = $this->halaman();
        $form = "//aside//form[@method='post'][@action='/admin/wilayah/impor'][@enctype='multipart/form-data']";

        $this->assertSame('Impor batas wilayah', $this->teks($dom, '//aside//h2'));
        $this->assertSame('Seret berkas GeoJSON ke sini', $this->teks($dom, "$form//b"));
        $this->assertSame('Format .geojson, maksimal 10 MB', $this->teks($dom, "$form//span[1]"));
        $this->assertSame(1, $this->jumlah($dom, "$form//input[@type='file'][@name='geojson']"));
        $this->assertSame(1, $this->jumlah($dom, "$form//input[@name='_token']"));
        $this->assertSame('Pilih berkas', $this->teks($dom, "$form//label[.//input[@type='file']]"));
    }

    public function testBerkasContohMelengkapiSemuaWilayah(): void
    {
        $respons = $this->unggah(file_get_contents(__DIR__ . '/../database/contoh-batas-wilayah.geojson'));

        $this->assertDialihkan('/admin/wilayah', $respons);
        $this->assertSame(41, $this->jumlahBerbatas());
        $dom = $this->halaman();
        $this->assertSame('41 berhasil, 0 tidak cocok', $this->teks($dom, "//div[contains(@class,'alert-sukses')]//b"));
        $this->assertSame(0, $this->jumlah($dom, "//div[contains(@class,'alert-peringatan')]"));
        $this->assertSame(8, $this->jumlah($dom, "//table//span[.='Lengkap']"));
        $this->assertSame(0, $this->jumlah($this->halaman(), "//div[contains(@class,'alert-sukses')]"));
    }

    public function testSebagianCocokDisimpanDanSisanyaDilaporkan(): void
    {
        $isi = $this->koleksi($this->fitur('Kelurahan Contoh 01'), $this->fitur('Antah'), $this->fitur('"><b>x'));

        $this->assertDialihkan('/admin/wilayah', $this->unggah($isi, 'batas.json'));

        $this->assertSame(1, $this->jumlahBerbatas());
        [, $html] = $this->ambil('/admin/wilayah', $this->sesi);
        $dom = $this->parse($html);
        $laporan = "//div[contains(@class,'alert-peringatan')][.//b[contains(.,'berhasil')]]";
        $this->assertSame('1 berhasil, 2 tidak cocok', $this->teks($dom, "$laporan//b"));
        $this->assertSame('Tidak cocok: Antah, "><b>x', $this->teks($dom, "$laporan//span"));
        $this->assertStringNotContainsString('"><b>x', $html);
    }

    public function testDaftarTidakCocokYangPanjangDiringkas(): void
    {
        $fitur = array_map(fn ($i) => $this->fitur("Asing $i"), range(1, 13));

        $this->unggah($this->koleksi($this->fitur('Kelurahan Contoh 01'), ...$fitur));

        $this->assertStringEndsWith('Asing 10, dan 3 lainnya', $this->teks($this->halaman(), "//div[contains(@class,'alert-peringatan')][.//b[contains(.,'berhasil')]]//span"));
    }

    public function testImporUlangMenggantiBatasLama(): void
    {
        $this->unggah($this->koleksi($this->fitur('Kelurahan Contoh 01')));
        $baru = ['type' => 'Polygon', 'coordinates' => [$this->cincin(0.02)]];

        $this->unggah($this->koleksi($this->fitur('Kelurahan Contoh 01', $baru)));

        $tersimpan = $this->db()->query('SELECT geometry_json FROM kelurahan WHERE id = 1')->fetchColumn();
        $this->assertSame($baru, json_decode($tersimpan, true));
    }

    public static function berkasDitolak(): array
    {
        return [
            'ekstensi lain' => ['{}', 'batas.txt', 'Berkas harus berekstensi .geojson atau .json.'],
            'isi biner' => ["\x89PNG\r\n\x1a\n" . str_repeat("\0", 64), 'batas.geojson', 'Isi berkas bukan teks GeoJSON.'],
            'bukan json' => ['halo dunia', 'batas.geojson', 'Berkas bukan JSON yang valid.'],
            'bukan poligon' => ['{"type":"FeatureCollection","features":[{"type":"Feature","geometry":{"type":"Point","coordinates":[1,1]}}]}',
                'batas.geojson', 'Fitur ke-1 bertipe Point. Hanya Polygon atau MultiPolygon yang diterima.'],
        ];
    }

    #[DataProvider('berkasDitolak')]
    public function testBerkasTidakValidDitolak(string $isi, string $namaBerkas, string $pesan): void
    {
        $this->assertDitolak($this->unggah($isi, $namaBerkas), $pesan);
    }

    public function testTidakAdaNamaCocokDitolak(): void
    {
        $this->assertDitolak(
            $this->unggah($this->koleksi($this->fitur('Antah'))),
            'Tidak ada nama kelurahan di berkas yang cocok dengan data wilayah.'
        );
    }

    public function testBerkasLebihDariSepuluhMegaDitolak(): void
    {
        $isi = $this->koleksi($this->fitur('Kelurahan Contoh 01')) . str_repeat(' ', 10 * 1024 * 1024);

        $this->assertDitolak($this->unggah($isi), 'Ukuran berkas melebihi 10 MB.');
    }

    public function testTanpaBerkasDitolak(): void
    {
        $token = $this->token($this->ambil('/admin/wilayah', $this->sesi)[1]);

        $this->assertDitolak($this->kirim('/admin/wilayah/impor', ['_token' => $token], $this->sesi), 'Pilih berkas GeoJSON terlebih dahulu.');
    }

    public function testKirimanMelebihiBatasServerDiberiTahu(): void
    {
        $this->jalankanAplikasi(['post_max_size' => '1M', 'display_errors' => '0', 'log_errors' => '0']);
        $this->sesi = $this->sesiMasuk();

        [$status, $isi] = $this->unggah(str_repeat(' ', 2 * 1024 * 1024));

        $this->assertSame(413, $status);
        $this->assertSame('Berkas terlalu besar', $this->teks($this->parse($isi), '//h1'));
    }

    public function testImporWajibLoginDanToken(): void
    {
        $isi = $this->koleksi($this->fitur('Kelurahan Contoh 01'));

        $this->assertSame(403, $this->unggah($isi, token: 'salah')[0]);
        $this->sesi = 'curas_sesi=tidakada';
        $this->assertDialihkan('/admin/login', $this->unggah($isi, token: 'salah'));
        $this->assertSame(0, $this->jumlahBerbatas());
    }
}
