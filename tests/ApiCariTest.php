<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class ApiCariTest extends TestCase
{
    use AdminUji;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
    }

    private function jalankanProses(): void
    {
        $sesi = $this->sesiMasuk();
        [, $isi] = $this->ambil('/admin/proses', $sesi);
        $this->kirim('/admin/proses/jalankan', ['_token' => $this->token($isi)], $sesi);
    }

    private function cari(string $q): array
    {
        [$status, $isi, $kepala] = $this->ambil('/api/cari?q=' . rawurlencode($q));
        $this->assertSame(200, $status);
        $this->assertMatchesRegularExpression('#Content-Type: application/json#i', $kepala);

        return json_decode($isi, true);
    }

    private function nama(array $hasil): array
    {
        return array_column($hasil['hasil'], 'nama');
    }

    public function testTanpaKataKunciKosong(): void
    {
        $this->assertSame(['hasil' => [], 'total' => 0], $this->cari(''));
        $this->assertSame(['hasil' => [], 'total' => 0], $this->cari('   '));
        [$status, $isi] = $this->ambil('/api/cari');
        $this->assertSame(200, $status);
        $this->assertSame(['hasil' => [], 'total' => 0], json_decode($isi, true));
    }

    public function testCariNamaDenganAngka(): void
    {
        $hasil = $this->cari('Contoh 19');

        $this->assertSame(['Kelurahan Contoh 19'], $this->nama($hasil));
        $this->assertSame(1, $hasil['total']);
        $this->assertSame('Distrik Contoh E', $hasil['hasil'][0]['distrik']);
    }

    public function testMaksimalDelapanHasilDenganTotalSebenarnya(): void
    {
        $hasil = $this->cari('Contoh');

        $this->assertCount(8, $hasil['hasil']);
        $this->assertSame(41, $hasil['total']);
    }

    public function testTidakDibedakanHurufBesarKecilDanSpasiTepi(): void
    {
        $this->assertSame(['Kelurahan Contoh 19'], $this->nama($this->cari('  kelurahan CONTOH 19 ')));
    }

    public function testSpasiGandaDirapikan(): void
    {
        $this->assertSame(['Kelurahan Contoh 19'], $this->nama($this->cari('contoh    19')));
    }

    public function testAwalanNamaDiutamakan(): void
    {
        $this->db()->exec("UPDATE kelurahan SET nama = 'Ujung Baru' WHERE id = 1");
        $this->db()->exec("UPDATE kelurahan SET nama = 'Baru Jaya' WHERE id = 2");

        $this->assertSame(['Baru Jaya', 'Ujung Baru'], $this->nama($this->cari('baru')));
    }

    public function testKarakterWildcardDianggapBiasa(): void
    {
        $this->assertSame(0, $this->cari('%')['total']);
        $this->assertSame(0, $this->cari('_')['total']);
        $this->assertSame(0, $this->cari('Contoh%')['total']);
        $this->db()->exec("UPDATE kelurahan SET nama = '100% Baru' WHERE id = 3");
        $this->assertSame(['100% Baru'], $this->nama($this->cari('100%')));
    }

    public function testInjeksiSqlTidakBerpengaruh(): void
    {
        $hasil = $this->cari("' OR '1'='1");

        $this->assertSame(0, $hasil['total']);
        $this->assertSame(41, (int) $this->db()->query('SELECT COUNT(*) FROM kelurahan')->fetchColumn());
        $this->assertSame(0, $this->cari("x'; DROP TABLE kelurahan; --")['total']);
        $this->assertSame(41, (int) $this->db()->query('SELECT COUNT(*) FROM kelurahan')->fetchColumn());
    }

    public function testKataKunciTerlaluPanjangDipotong(): void
    {
        $hasil = $this->cari(str_repeat('a', 5000));

        $this->assertSame(['hasil' => [], 'total' => 0], $hasil);
    }

    public function testTidakDitemukan(): void
    {
        $this->assertSame(['hasil' => [], 'total' => 0], $this->cari('Kelurahan Xyz'));
    }

    public function testKategoriNullSebelumAdaHasil(): void
    {
        $this->assertNull($this->cari('Contoh 19')['hasil'][0]['kategori']);
    }

    public function testKategoriDariProsesAktif(): void
    {
        $this->jalankanProses();
        $dariDb = $this->db()->query('SELECT k.nama, h.kategori FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id WHERE h.proses_id = (SELECT id FROM proses_clustering WHERE is_aktif = 1)')->fetchAll(PDO::FETCH_KEY_PAIR);

        $hasil = $this->cari('Contoh 1');

        $this->assertNotEmpty($hasil['hasil']);
        foreach ($hasil['hasil'] as $baris) {
            $this->assertSame($dariDb[$baris['nama']], $baris['kategori'], $baris['nama']);
        }
    }

    public function testHanyaNamaDistrikKategori(): void
    {
        $this->jalankanProses();

        $baris = $this->cari('Contoh 19')['hasil'][0];

        $this->assertSame(['nama', 'distrik', 'kategori'], array_keys($baris));
    }

    public function testNamaBerisiHtmlDikembalikanApaAdanya(): void
    {
        $this->db()->exec("UPDATE kelurahan SET nama = '<b>Nakal</b>' WHERE id = 5");

        $this->assertSame(['<b>Nakal</b>'], $this->nama($this->cari('nakal')));
    }

    public function testMetodeSelainGetDitolak(): void
    {
        [$status] = $this->minta($this->url . '/api/cari?q=a', []);

        $this->assertContains($status, [403, 404, 405]);
    }

    public function testTanpaLoginDanTanpaCookie(): void
    {
        [, , $kepala] = $this->ambil('/api/cari?q=contoh');

        $this->assertDoesNotMatchRegularExpression('/^Set-Cookie:/mi', $kepala);
    }
}
