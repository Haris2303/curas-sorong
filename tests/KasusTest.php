<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class KasusTest extends TestCase
{
    use AdminUji;

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function daftar(array $kueri = []): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin/kasus' . ($kueri ? '?' . http_build_query($kueri) : ''), $this->sesi);
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    private function semuaTeks(DOMXPath $dom, string $xpath): array
    {
        return array_map(fn ($simpul) => trim($simpul->textContent), iterator_to_array($dom->query($xpath)));
    }

    private function kepala(DOMXPath $dom): array
    {
        return $this->semuaTeks($dom, '//table//th');
    }

    private function baris(DOMXPath $dom, string $nama): array
    {
        return $this->semuaTeks($dom, "//table//tbody/tr[td[1]='$nama']/td[not(.//button)]");
    }

    public function testHalamanSesuaiDesain(): void
    {
        $dom = $this->daftar();

        $this->assertSame('Data Kasus CURAS', $this->teks($dom, '//h1'));
        $this->assertSame('Rekap jumlah kasus per kelurahan dan tahun, sumber Polresta Sorong Kota', $this->teks($dom, "//div[@class='kepala-teks']/p"));
        $this->assertSame('/admin/kasus', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
        $this->assertSame(1, $this->jumlah($dom, "//input[@name='q'][@placeholder='Cari kelurahan']"));
        $this->assertSame(['Kelurahan', 'Distrik', '2023', '2024', '2025', '2026 (bulan data)', 'Aksi'], $this->kepala($dom));
        $this->assertSame(['Semua tahun', '2023', '2024', '2025', '2026'], $this->semuaTeks($dom, "//nav[@aria-label='Filter tahun']/a"));
        $this->assertSame('Semua tahun', $this->teks($dom, "//a[@class='chip'][@aria-current='true']"));
    }

    public function testBarisMemuatKasusTiapTahun(): void
    {
        $dom = $this->daftar();

        $this->assertSame(8, $this->jumlah($dom, '//table//tbody/tr'));
        $this->assertSame(['Kelurahan Contoh 08', 'Distrik Contoh B', '3', '4', '3', '4 (10 bln)'], $this->baris($dom, 'Kelurahan Contoh 08'));
        $this->assertSame('Menampilkan 1–8 dari 41 kelurahan', $this->teks($dom, "//span[@class='pager-info']"));
        $this->assertSame(6, $this->jumlah($dom, "//nav[@class='pager-daftar']/a"));
    }

    public function testJumlahSemuaHalamanSamaDenganTotalTahunan(): void
    {
        $total = [0, 0, 0, 0];
        $nama = [];
        foreach (range(1, 6) as $hal) {
            foreach ($this->daftar(['hal' => $hal])->query('//table//tbody/tr') as $baris) {
                $sel = $baris->getElementsByTagName('td');
                $nama[] = trim($sel->item(0)->textContent);
                foreach (range(0, 3) as $i) {
                    $total[$i] += (int) trim($sel->item($i + 2)->textContent);
                }
            }
        }

        $this->assertSame([40, 37, 31, 21], $total);
        $this->assertCount(41, array_unique($nama));
    }

    public function testFilterTahunHanyaMenampilkanTahunItu(): void
    {
        $dom = $this->daftar(['tahun' => 2024]);

        $this->assertSame(['Kelurahan', 'Distrik', '2024', 'Aksi'], $this->kepala($dom));
        $this->assertSame(['Kelurahan Contoh 08', 'Distrik Contoh B', '4'], $this->baris($dom, 'Kelurahan Contoh 08'));
        $this->assertSame('2024', $this->teks($dom, "//a[@class='chip'][@aria-current='true']"));
        $this->assertSame('/admin/kasus?tahun=2024&hal=2', $dom->query("//nav[@class='pager-daftar']/a[2]")->item(0)->getAttribute('href'));
    }

    public function testFilterTahunBerjalanMenyebutBulanData(): void
    {
        $dom = $this->daftar(['tahun' => 2026]);

        $this->assertSame(['Kelurahan', 'Distrik', '2026 (bulan data)', 'Aksi'], $this->kepala($dom));
        $this->assertSame('4 (10 bln)', $this->baris($dom, 'Kelurahan Contoh 08')[2]);
    }

    public function testTahunYangDataBulannyaPenuhTanpaKeteranganBulan(): void
    {
        $this->db()->exec('UPDATE rekap_curas SET bulan_data = 12');
        $dom = $this->daftar();

        $this->assertSame('2026', $this->kepala($dom)[5]);
        $this->assertSame('4', $this->baris($dom, 'Kelurahan Contoh 08')[5]);
    }

    public static function tahunTidakDikenal(): array
    {
        return [['1999'], ['abc'], [''], [['2024']]];
    }

    #[DataProvider('tahunTidakDikenal')]
    public function testTahunTidakDikenalMenampilkanSemua(string|array $tahun): void
    {
        $this->assertCount(7, $this->kepala($this->daftar(['tahun' => $tahun])));
    }

    public function testPencarianBertahanSaatFilterDanPindahHalaman(): void
    {
        $dom = $this->daftar(['q' => 'contoh 1', 'tahun' => 2025, 'hal' => 2]);

        $this->assertSame('Menampilkan 9–10 dari 10 kelurahan', $this->teks($dom, "//span[@class='pager-info']"));
        $this->assertSame('/admin/kasus?q=contoh+1&tahun=2025&hal=1', $dom->query("//nav[@class='pager-daftar']/a[1]")->item(0)->getAttribute('href'));
        $chip = array_map(fn ($a) => $a->getAttribute('href'), iterator_to_array($dom->query("//nav[@aria-label='Filter tahun']/a")));
        $this->assertSame('/admin/kasus?q=contoh+1', $chip[0]);
        $this->assertSame('/admin/kasus?q=contoh+1&tahun=2023', $chip[1]);
        $this->assertSame('2025', $dom->query("//form[@role='search']//input[@type='hidden'][@name='tahun']")->item(0)->getAttribute('value'));
    }

    public function testKelurahanTanpaRekapDitandaiKosong(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 8 AND tahun = 2024');

        $baris = $this->baris($this->daftar(), 'Kelurahan Contoh 08');

        $this->assertSame(['3', '–', '3'], array_slice($baris, 2, 3));
        $this->assertSame(1, $this->jumlah($this->daftar(), "//td/span[@title='Belum ada data']"));
    }

    public function testTahunBaruDiDataIkutTampil(): void
    {
        $this->db()->exec('INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES (1, 2027, 2, 1)');
        $dom = $this->daftar(['tahun' => 2027]);

        $this->assertSame(['Kelurahan', 'Distrik', '2027 (bulan data)', 'Aksi'], $this->kepala($dom));
        $this->assertSame('2 (1 bln)', $this->baris($dom, 'Kelurahan Contoh 01')[2]);
    }

    public function testBelumAdaRekapSamaSekali(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');
        $dom = $this->daftar();

        $this->assertSame(0, $this->jumlah($dom, '//table'));
        $this->assertSame('Belum ada data kasus', $this->teks($dom, "//div[@class='kosong']/b"));
    }

    public function testPencarianTanpaHasilDanDiEscape(): void
    {
        [, $isi] = $this->ambil('/admin/kasus?q=' . urlencode('"><b>x') . '&tahun=2024', $this->sesi);
        $dom = $this->parse($isi);

        $this->assertSame('Tidak ada hasil', $this->teks($dom, "//div[@class='kosong']/b"));
        $this->assertSame(1, $this->jumlah($dom, "//div[@class='kosong']/a[@href='/admin/kasus']"));
        $this->assertStringNotContainsString('"><b>x', $isi);
    }

    public function testWajibLogin(): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil('/admin/kasus'));
    }
}
