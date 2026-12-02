<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class ApiPetaTest extends TestCase
{
    use AdminUji;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
    }

    private function jalankanProses(): array
    {
        $sesi = $this->sesiMasuk();
        [, $isi] = $this->ambil('/admin/proses', $sesi);
        [, $respons] = $this->kirim('/admin/proses/jalankan', ['_token' => $this->token($isi)], $sesi);

        return json_decode($respons, true);
    }

    private function isiGeometri(int $sampai): void
    {
        $ubah = $this->db()->prepare('UPDATE kelurahan SET geometry_json = ? WHERE id = ?');
        for ($id = 1; $id <= $sampai; $id++) {
            $x = 131.2 + ($id % 7) * 0.02;
            $y = -0.9 + intdiv($id, 7) * 0.02;
            $ubah->execute([json_encode(['type' => 'Polygon', 'coordinates' => [[[$x, $y], [$x + 0.015, $y], [$x + 0.015, $y + 0.015], [$x, $y]]]]), $id]);
        }
    }

    private function peta(array $header = []): array
    {
        $http = ['ignore_errors' => true, 'follow_location' => 0, 'header' => $header];
        [$status, $isi, $kepala] = $this->jalankanPermintaan($this->url . '/api/peta', $http);

        return [$status, $isi, $kepala];
    }

    private function json(): array
    {
        [$status, $isi] = $this->peta();
        $this->assertSame(200, $status);

        return json_decode($isi, true);
    }

    private function scalar(string $sql): mixed
    {
        return $this->db()->query($sql)->fetchColumn();
    }

    public function testTanpaLoginDanTipeJson(): void
    {
        $this->isiGeometri(3);

        [$status, , $kepala] = $this->peta();

        $this->assertSame(200, $status);
        $this->assertMatchesRegularExpression('#Content-Type: application/json#i', $kepala);
    }

    public function testBelumAdaHasil(): void
    {
        $this->isiGeometri(5);

        $peta = $this->json();

        $this->assertFalse($peta['ada_hasil']);
        $this->assertCount(5, $peta['features']);
        $this->assertSame([null], array_unique(array_column(array_column($peta['features'], 'properties'), 'kategori')));
        $this->assertSame(0, $peta['ringkasan']['Tinggi'] + $peta['ringkasan']['Sedang'] + $peta['ringkasan']['Rendah']);
    }

    public function testKategoriDariProsesAktif(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);
        $id = $this->scalar('SELECT id FROM proses_clustering WHERE is_aktif = 1');

        $peta = $this->json();

        $this->assertTrue($peta['ada_hasil']);
        $this->assertCount(41, $peta['features']);
        $dariDb = $this->db()->query("SELECT k.nama, h.kategori FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id WHERE h.proses_id = $id")->fetchAll(PDO::FETCH_KEY_PAIR);
        $dariApi = array_column(array_column($peta['features'], 'properties'), 'kategori', 'nama');
        $this->assertSame($dariDb, $dariApi);
        $this->assertSame(41, $peta['ringkasan']['total']);
        $this->assertSame(
            (int) $this->scalar("SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = $id AND kategori = 'Tinggi'"),
            $peta['ringkasan']['Tinggi']
        );
    }

    public function testKasusPerTahunCocokDenganRekap(): void
    {
        $this->isiGeometri(41);

        $peta = $this->json();

        $this->assertSame([['tahun' => 2023, 'berjalan' => false], ['tahun' => 2024, 'berjalan' => false], ['tahun' => 2025, 'berjalan' => false], ['tahun' => 2026, 'berjalan' => true]], $peta['tahun']);
        foreach ($peta['features'] as $fitur) {
            $p = $fitur['properties'];
            $this->assertCount(4, $p['kasus']);
            foreach ($p['kasus'] as $k) {
                $q = $this->db()->prepare('SELECT r.jumlah_kasus, r.bulan_data FROM rekap_curas r JOIN kelurahan l ON l.id = r.kelurahan_id WHERE l.nama = ? AND r.tahun = ?');
                $q->execute([$p['nama'], $k['tahun']]);
                $baris = $q->fetch();
                $this->assertSame((int) $baris['jumlah_kasus'], $k['jumlah'], $p['nama'] . ' ' . $k['tahun']);
                $this->assertEqualsWithDelta($baris['jumlah_kasus'] * 12 / $baris['bulan_data'], $k['setaraTahun'], 0.001);
            }
        }
        $this->assertSame(129, array_sum(array_map(fn ($f) => array_sum(array_column($f['properties']['kasus'], 'jumlah')), $peta['features'])));
    }

    public function testHanyaAgregat(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);
        [, $isi] = $this->peta();

        foreach (json_decode($isi, true)['features'] as $fitur) {
            $this->assertSame(['nama', 'distrik', 'kategori', 'kasus'], array_keys($fitur['properties']));
        }
        $this->assertDoesNotMatchRegularExpression('/admin|password|username|hash|seed|silhouette/i', $isi);
    }

    public function testKelurahanTanpaGeometriTidakDiGambarTapiDihitung(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(10);

        $peta = $this->json();

        $this->assertCount(10, $peta['features']);
        $this->assertSame(41, $peta['ringkasan']['total']);
    }

    public function testGeometriRusakDilewati(): void
    {
        $this->isiGeometri(3);
        $this->db()->exec("UPDATE kelurahan SET geometry_json = '{bukan json' WHERE id = 2");

        $this->assertCount(2, $this->json()['features']);
    }

    public function testProsesGagalTidakMengubahPeta(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);
        $sebelum = $this->json();
        $this->db()->exec('DELETE FROM rekap_curas');
        $gagal = $this->jalankanProses();

        $sesudah = $this->json();

        $this->assertSame('gagal', $gagal['status']);
        $this->assertSame(
            array_column(array_column($sebelum['features'], 'properties'), 'kategori', 'nama'),
            array_column(array_column($sesudah['features'], 'properties'), 'kategori', 'nama')
        );
        $this->assertTrue($sesudah['ada_hasil']);
    }

    public function testPetaBerubahBilaProsesDijalankanUlang(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);
        [, , $kepalaLama] = $this->peta();
        $this->db()->exec('UPDATE rekap_curas SET jumlah_kasus = jumlah_kasus * 3 + kelurahan_id % 5 WHERE tahun IN (2024, 2025)');
        $this->jalankanProses();

        [, , $kepalaBaru] = $this->peta();

        $this->assertNotSame($this->etag($kepalaLama), $this->etag($kepalaBaru));
    }

    private function etag(string $kepala): string
    {
        preg_match('/^ETag: (.+)$/mi', $kepala, $cocok);

        return trim($cocok[1] ?? '');
    }

    public function testEtagDanRespons304(): void
    {
        $this->isiGeometri(5);
        [, , $kepala] = $this->peta();
        $etag = $this->etag($kepala);

        $this->assertNotSame('', $etag);
        $this->assertMatchesRegularExpression('/^Cache-Control: .*no-cache/mi', $kepala);
        [$status, $isi] = $this->peta(["If-None-Match: $etag"]);
        $this->assertSame(304, $status);
        $this->assertSame('', $isi);
    }

    public function testEtagBerbedaTidakDapat304(): void
    {
        $this->isiGeometri(5);

        [$status] = $this->peta(['If-None-Match: "lain"']);

        $this->assertSame(200, $status);
    }

    public function testDikompresBilaDiminta(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);
        [, $polos] = $this->peta();

        [$status, $gzip, $kepala] = $this->peta(['Accept-Encoding: gzip']);

        $this->assertSame(200, $status);
        $this->assertMatchesRegularExpression('/^Content-Encoding: gzip/mi', $kepala);
        $this->assertMatchesRegularExpression('/^Vary: .*Accept-Encoding/mi', $kepala);
        $this->assertSame($polos, gzdecode($gzip));
        $this->assertLessThan(strlen($polos), strlen($gzip));
    }

    public function testTanpaAcceptEncodingTidakDikompres(): void
    {
        $this->isiGeometri(41);

        [, , $kepala] = $this->peta();

        $this->assertDoesNotMatchRegularExpression('/^Content-Encoding:/mi', $kepala);
    }

    public function testMetodeSelainGetDitolak(): void
    {
        [$status] = $this->minta($this->url . '/api/peta', []);

        $this->assertContains($status, [403, 404, 405]);
    }

    private function berkasCache(): array
    {
        return glob(__DIR__ . '/../storage/cache/peta-*') ?: [];
    }

    private function kosongkanCache(): void
    {
        array_map('unlink', $this->berkasCache());
    }

    public function testRespons304TidakMembangunUlangPayload(): void
    {
        $this->isiGeometri(5);
        [, , $kepala] = $this->peta();
        $etag = $this->etag($kepala);
        $this->kosongkanCache();

        [$status] = $this->peta(["If-None-Match: $etag"]);

        $this->assertSame(304, $status);
        $this->assertSame([], $this->berkasCache());
    }

    public function testPayloadDisimpanDiCacheBerkasDanDipakaiUlang(): void
    {
        $this->isiGeometri(5);
        $this->kosongkanCache();
        [, $pertama] = $this->peta();

        $berkas = $this->berkasCache();
        $this->assertCount(2, $berkas);
        file_put_contents(array_values(preg_grep('/\.json$/', $berkas))[0], json_encode(['dari' => 'cache']));

        [, $kedua] = $this->peta();

        $this->assertNotSame($pertama, $kedua);
        $this->assertSame(['dari' => 'cache'], json_decode($kedua, true));
    }

    public function testCacheDiperbaruiBilaDataBerubah(): void
    {
        $this->isiGeometri(5);
        [, , $lama] = $this->peta();

        $this->db()->exec('UPDATE rekap_curas SET jumlah_kasus = jumlah_kasus + 1 WHERE id = 1');
        [, , $baru] = $this->peta();
        $this->assertNotSame($this->etag($lama), $this->etag($baru));

        $this->db()->exec("UPDATE kelurahan SET nama = 'Nama Baru' WHERE id = 1");
        [, , $nama] = $this->peta();
        $this->assertNotSame($this->etag($baru), $this->etag($nama));

        $this->db()->exec("UPDATE kelurahan SET geometry_json = NULL WHERE id = 2");
        [, , $geometri] = $this->peta();
        $this->assertNotSame($this->etag($nama), $this->etag($geometri));
        $this->assertCount(2, $this->berkasCache());
    }

    public function testGzipMemakaiBerkasCacheYangSudahDikompres(): void
    {
        $this->isiGeometri(41);
        $this->peta(['Accept-Encoding: gzip']);

        $gzip = array_values(preg_grep('/\.json\.gz$/', $this->berkasCache()));
        $this->assertCount(1, $gzip);
        [, $isi] = $this->peta(['Accept-Encoding: gzip']);
        $this->assertSame(file_get_contents($gzip[0]), $isi);
    }
}
