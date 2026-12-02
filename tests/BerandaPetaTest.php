<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class BerandaPetaTest extends TestCase
{
    use AdminUji;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
    }

    private function buka(): array
    {
        [$status, $isi, $kepala] = $this->ambil('/');
        $this->assertSame(200, $status);

        return [$this->parse($isi), $isi, $kepala];
    }

    public function testBukaTanpaLoginDanTanpaCookieSesi(): void
    {
        [, , $kepala] = $this->buka();

        $this->assertDoesNotMatchRegularExpression('/^Set-Cookie:/mi', $kepala);
    }

    public function testLeafletDimuatLokalSebelumSkripPeta(): void
    {
        [, $isi] = $this->buka();

        $this->assertStringContainsString('href="/assets/vendor/leaflet/leaflet.css"', $isi);
        $this->assertStringNotContainsString('unpkg.com', $isi);
        $this->assertStringNotContainsString('cdn', strtolower($isi));
        $this->assertLessThan(strpos($isi, '/assets/js/peta.js'), strpos($isi, '/assets/vendor/leaflet/leaflet.js'));
        $this->assertStringContainsString('<script type="module" src="/assets/js/peta.js">', $isi);
    }

    public function testBerkasAsetAda(): void
    {
        foreach (['/assets/vendor/leaflet/leaflet.js', '/assets/vendor/leaflet/leaflet.css', '/assets/js/peta.js', '/assets/css/peta.css'] as $path) {
            $this->assertFileExists(__DIR__ . '/../public' . $path);
        }
    }

    public function testWadahPetaMenunjukSumberData(): void
    {
        [$dom] = $this->buka();

        $peta = $dom->query("//section[@aria-label='Peta tingkat kerawanan']//div[@id='peta']")->item(0);
        $this->assertSame('/api/peta', $peta->getAttribute('data-sumber'));
        $this->assertNotSame('', $peta->getAttribute('aria-label'));
    }

    public function testLegendaTigaKategoriDenganTempatJumlah(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('TINGKAT KERAWANAN', strtoupper($this->teks($dom, "//div[@id='legenda']/span[@class='legenda-judul']")));
        $this->assertSame(
            ['Tinggi', 'Sedang', 'Rendah'],
            array_map(fn ($el) => trim($el->textContent), iterator_to_array($dom->query("//div[@id='legenda']//span[@class='legenda-nama']")))
        );
        $this->assertSame(
            ['Tinggi', 'Sedang', 'Rendah'],
            array_map(fn ($el) => $el->getAttribute('data-jumlah'), iterator_to_array($dom->query("//div[@id='legenda']//span[@data-jumlah]")))
        );
    }

    public function testCatatanBukanPrediksiMemakaiRentangTahunDariDatabase(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(
            'Berdasarkan riwayat kasus 2023–2026, bukan prediksi kejadian.',
            $this->teks($dom, "//div[@id='legenda']/span[@class='legenda-catatan']")
        );

        $this->db()->exec('DELETE FROM rekap_curas WHERE tahun = 2023');
        [$dom] = $this->buka();
        $this->assertStringContainsString('2024–2026', $this->teks($dom, "//div[@id='legenda']/span[@class='legenda-catatan']"));
    }

    public function testHeaderPublikAda(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('/admin/login', $dom->query("//header//a[contains(@class, 'header-masuk')]")->item(0)->getAttribute('href'));
        $this->assertSame(1, $this->jumlah($dom, "//header//input[@type='search']"));
    }

    public function testPanelKelurahanTerpilihAwalnyaKosong(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('Kelurahan terpilih', $this->teks($dom, "//aside//section[@id='panel']/span[@class='panel-label']"));
        $this->assertSame('Belum ada yang dipilih', $this->teks($dom, "//div[@id='panel-kosong']/b"));
        $this->assertStringContainsString('klik area pada peta', $this->teks($dom, "//div[@id='panel-kosong']/p"));
        $this->assertTrue($dom->query("//div[@id='panel-isi']")->item(0)->hasAttribute('hidden'));
        foreach (['panel-nama', 'panel-distrik', 'panel-badge', 'panel-bar', 'panel-catatan'] as $id) {
            $this->assertSame(1, $this->jumlah($dom, "//div[@id='panel-isi']//*[@id='$id']"), $id);
        }
        $this->assertSame('polite', $dom->query("//section[@id='panel']")->item(0)->getAttribute('aria-live'));
    }

    public function testPanelBerisiJudulBarKasus(): void
    {
        [$dom] = $this->buka();

        $this->assertSame('Jumlah kasus CURAS per tahun', $this->teks($dom, "//div[@id='panel-isi']//span[@class='panel-sub']"));
        $this->assertSame('Tingkat kerawanan', $this->teks($dom, "//div[@class='panel-kategori']/span[last()]"));
    }

    public function testRingkasanTigaKategoriDenganBar(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(1, $this->jumlah($dom, "//section[@id='ringkasan']//span[@id='ringkasan-judul']"));
        $this->assertSame(
            ['Tinggi', 'Sedang', 'Rendah'],
            array_map(fn ($el) => $el->getAttribute('data-ringkasan'), iterator_to_array($dom->query("//section[@id='ringkasan']//div[@data-ringkasan]")))
        );
        $this->assertSame(3, $this->jumlah($dom, "//section[@id='ringkasan']//rect[contains(@class, 'bar-isi')]"));
        $this->assertSame(3, $this->jumlah($dom, "//section[@id='ringkasan']//b[@data-teks-jumlah]"));
    }

    public function testCatatanTentangTampil(): void
    {
        [$dom] = $this->buka();

        $this->assertStringContainsString('tidak memprediksi kejadian', $this->teks($dom, "//aside//div[@id='tentang']"));
    }

    public function testPetaDanPanelDalamSatuHalaman(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(1, $this->jumlah($dom, "//div[@class='peta-susun']/section[@aria-label='Peta tingkat kerawanan']"));
        $this->assertSame(1, $this->jumlah($dom, "//div[@class='peta-susun']/aside"));
    }

    public function testModulPanelAda(): void
    {
        $this->assertFileExists(__DIR__ . '/../public/assets/js/panel-peta.js');
        $this->assertStringContainsString("from './panel-peta.js'", file_get_contents(__DIR__ . '/../public/assets/js/peta.js'));
    }

    public function testKolomCariAdalahComboboxDenganDaftarDanKeadaanKosong(): void
    {
        [$dom] = $this->buka();

        $input = $dom->query("//header//input[@type='search']")->item(0);
        $this->assertSame('combobox', $input->getAttribute('role'));
        $this->assertSame('cari-daftar', $input->getAttribute('aria-controls'));
        $this->assertSame('false', $input->getAttribute('aria-expanded'));
        $this->assertSame('list', $input->getAttribute('aria-autocomplete'));
        $panel = $dom->query("//header//div[@id='cari-panel']")->item(0);
        $this->assertTrue($panel->hasAttribute('hidden'));
        $this->assertSame('listbox', $dom->query("//div[@id='cari-panel']//div[@id='cari-daftar']")->item(0)->getAttribute('role'));
        $this->assertSame('Kelurahan tidak ditemukan', $this->teks($dom, "//div[@id='cari-kosong']//b"));
        $this->assertStringContainsString('"Contoh 01"', $this->teks($dom, "//div[@id='cari-kosong']//span[@class='cari-kosong-saran']"));
        $this->assertStringContainsString('misalnya Kelurahan Contoh 01', $input->getAttribute('placeholder'));
        $this->assertTrue($dom->query("//div[@id='cari-kosong']")->item(0)->hasAttribute('hidden'));
    }

    public function testModulCariDimuatDanMemakaiApiCari(): void
    {
        [, $isi] = $this->buka();

        $this->assertStringContainsString('<script type="module" src="/assets/js/cari.js">', $isi);
        $this->assertFileExists(__DIR__ . '/../public/assets/js/cari.js');
        $this->assertStringContainsString('/api/cari', file_get_contents(__DIR__ . '/../public/assets/js/cari.js'));
    }

    public function testChipFilterKategoriDiAtasPeta(): void
    {
        [$dom] = $this->buka();

        $chip = $dom->query("//div[@class='peta-susun']/nav[@id='filter-kategori']//button");
        $this->assertSame(
            ['', 'Tinggi', 'Sedang', 'Rendah'],
            array_map(fn ($el) => $el->getAttribute('data-kategori'), iterator_to_array($chip))
        );
        $this->assertSame('true', $chip->item(0)->getAttribute('aria-pressed'));
        $this->assertSame('false', $chip->item(1)->getAttribute('aria-pressed'));
        $this->assertSame(4, $this->jumlah($dom, "//nav[@id='filter-kategori']//button/span[@data-chip-jumlah]"));
    }

    public function testDaftarKategoriDanKeadaanBelumAdaHasilAwalnyaTersembunyi(): void
    {
        [$dom] = $this->buka();

        foreach (['daftar-kategori', 'belum-ada-hasil', 'legenda-kosong'] as $id) {
            $this->assertTrue($dom->query("//*[@id='$id']")->item(0)->hasAttribute('hidden'), $id);
        }
        foreach (['daftar-judul', 'daftar-sub', 'daftar-isi'] as $id) {
            $this->assertSame(1, $this->jumlah($dom, "//section[@id='daftar-kategori']//*[@id='$id']"), $id);
        }
        $this->assertSame('Hasil pengelompokan belum tersedia', $this->teks($dom, "//div[@id='belum-ada-hasil']//b"));
        $this->assertSame('Belum ada data tingkat kerawanan', $this->teks($dom, "//div[@id='legenda-kosong']"));
    }

    public function testPencarianPunyaTombolTutupUntukLayarPenuhPonsel(): void
    {
        [$dom] = $this->buka();

        $tombol = $dom->query("//header//div[@class='cari-baris']/button[contains(@class, 'cari-tutup')]")->item(0);
        $this->assertSame('button', $tombol->getAttribute('type'));
        $this->assertSame('Tutup pencarian', $tombol->getAttribute('aria-label'));
        $this->assertSame(1, $this->jumlah($dom, "//header//div[@class='cari-baris']/label[@class='cari']//input[@type='search']"));
    }

    public function testPanelAdalahBottomSheetDiPonsel(): void
    {
        [$dom] = $this->buka();

        $this->assertSame(1, $this->jumlah($dom, "//aside[@id='panel-peta']/span[@class='sheet-pegangan']"));
        $css = file_get_contents(__DIR__ . '/../public/assets/css/peta.css');
        $this->assertStringContainsString('@media (max-width: 639px)', $css);
        $this->assertStringContainsString('.panel-peta:not(.terbuka)', $css);
    }

    public function testModulFilterAdaDanDipakaiPeta(): void
    {
        $this->assertFileExists(__DIR__ . '/../public/assets/js/filter-peta.js');
        $this->assertStringContainsString("from './filter-peta.js'", file_get_contents(__DIR__ . '/../public/assets/js/peta.js'));
    }
}
