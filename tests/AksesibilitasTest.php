<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class AksesibilitasTest extends TestCase
{
    use AdminUji;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
    }

    private function buka(string $alamat): array
    {
        [$status, $isi] = $this->ambil($alamat);
        $this->assertSame(200, $status);

        return [$this->parse($isi), $isi];
    }

    public function testHalamanPublikPunyaTautanLewatiKeKontenUtama(): void
    {
        foreach (['/', '/tentang'] as $alamat) {
            [$dom] = $this->buka($alamat);

            $this->assertSame('#konten', $dom->query("//body/a[@class='lewati']")->item(0)->getAttribute('href'), $alamat);
            $this->assertSame(1, $this->jumlah($dom, "//main[@id='konten']"), $alamat);
        }
    }

    public function testShellAdminPunyaTautanLewati(): void
    {
        $layout = file_get_contents(__DIR__ . '/../app/Views/layouts/admin.php');

        $this->assertStringContainsString('<a class="lewati" href="#konten">', $layout);
        $this->assertStringContainsString('<main id="konten"', $layout);
    }

    public function testPetaPunyaSatuJudulUtamaDanTautanKeDaftar(): void
    {
        [$dom] = $this->buka('/');

        $this->assertSame(1, $this->jumlah($dom, '//h1'));
        $this->assertStringContainsString('Peta tingkat kerawanan', $this->teks($dom, '//h1'));
        $this->assertSame('#daftar-teks', $dom->query("//main//a[@class='lewati']")->item(0)->getAttribute('href'));
    }

    public function testDaftarKelurahanSebagaiAlternatifTeksPeta(): void
    {
        [$dom] = $this->buka('/');

        $total = (int) $this->db()->query('SELECT COUNT(*) FROM kelurahan')->fetchColumn();
        $this->assertGreaterThan(0, $total);
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='daftar-teks']//table/caption"));
        $this->assertSame(
            ['Kelurahan', 'Distrik', 'Kategori', 'Jumlah kasus'],
            array_map(fn ($el) => trim($el->textContent), iterator_to_array($dom->query("//section[@id='daftar-teks']//thead/tr/th[@scope='col']")))
        );
        $this->assertSame($total, $this->jumlah($dom, "//section[@id='daftar-teks']//tbody/tr/th[@scope='row']"));
        $this->assertSame('Belum ada hasil', $this->teks($dom, "(//section[@id='daftar-teks']//tbody/tr)[1]/td[2]"));
    }

    public function testDaftarKelurahanMemuatKategoriDanTotalKasus(): void
    {
        $db = $this->db();
        $db->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, is_aktif, mulai) VALUES (1, 3, 42, 'berhasil', 1, NOW())");
        $db->exec("INSERT INTO hasil_clustering (proses_id, kelurahan_id, cluster, kategori) SELECT LAST_INSERT_ID(), id, 0, 'Tinggi' FROM kelurahan");
        [$dom] = $this->buka('/');

        $baris = $dom->query("(//section[@id='daftar-teks']//tbody/tr)[1]")->item(0);
        $this->assertSame('Tinggi', trim($baris->getElementsByTagName('td')->item(1)->textContent));
        $nama = trim($baris->getElementsByTagName('th')->item(0)->textContent);
        $kasus = $db->prepare('SELECT COALESCE(SUM(r.jumlah_kasus), 0) FROM kelurahan k LEFT JOIN rekap_curas r ON r.kelurahan_id = k.id WHERE k.nama = ?');
        $kasus->execute([$nama]);
        $this->assertSame((string) $kasus->fetchColumn(), trim($baris->getElementsByTagName('td')->item(2)->textContent));
    }

    public function testFokusKolomCariTerlihatJelas(): void
    {
        $css = file_get_contents(__DIR__ . '/../public/assets/css/components.css');

        $this->assertMatchesRegularExpression('/\.cari:focus-within\s*\{[^}]*outline:/', $css);
    }

    public function testAreaTabelYangBisaDigulirBisaDifokusDanBerlabel(): void
    {
        $jumlah = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../app/Views', FilesystemIterator::SKIP_DOTS)) as $berkas) {
            preg_match_all('/<div class="tabel-gulir"[^>]*>/', file_get_contents($berkas->getPathname()), $cocok);
            foreach ($cocok[0] as $tag) {
                $jumlah++;
                $this->assertStringContainsString('tabindex="0"', $tag, $berkas->getFilename());
                $this->assertStringContainsString('role="region"', $tag, $berkas->getFilename());
                $this->assertMatchesRegularExpression('/aria-label(ledby)?=/', $tag, $berkas->getFilename());
            }
        }
        $this->assertGreaterThanOrEqual(9, $jumlah);
    }
}
