<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class ProsesHalamanTest extends TestCase
{
    use AdminUji;

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function halamanProses(): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin/proses', $this->sesi);
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    private function semuaTeks(DOMXPath $dom, string $xpath): array
    {
        return array_map(fn ($simpul) => trim(preg_replace('/\s+/', ' ', $simpul->textContent)), iterator_to_array($dom->query($xpath)));
    }

    private function sisipProses(string $mulai, string $status, ?float $silhouette): void
    {
        $this->db()->prepare(
            'INSERT INTO proses_clustering (admin_id, k, seed, silhouette, status, is_aktif, mulai, selesai) VALUES (1, 3, 42, ?, ?, 0, ?, ?)'
        )->execute([$silhouette, $status, $mulai, $mulai]);
    }

    public function testButuhLogin(): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil('/admin/proses'));
    }

    public function testJudulKeteranganDanMenuAktif(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Proses K-Means', $this->teks($dom, '//h1'));
        $this->assertSame('Jalankan pengelompokan untuk memperbarui peta publik', $this->teks($dom, "//div[@class='kepala-teks']/p"));
        $this->assertSame('/admin/proses', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
    }

    public function testPrasyaratDicekOtomatis(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Prasyarat data', $this->teks($dom, "//section[@id='prasyarat']//h2"));
        $this->assertSame('Dicek otomatis sebelum proses dijalankan', $this->teks($dom, "//section[@id='prasyarat']//p"));
        $this->assertSame(
            ['Data kasus 41 kelurahan lengkap', 'Tahun 2023 sampai 2026 terisi', 'Jumlah bulan data 2026 valid (10 bulan)', 'Batas wilayah 0 dari 41 tersedia'],
            $this->semuaTeks($dom, "//section[@id='prasyarat']//li/span")
        );
        $this->assertSame(['ok', 'ok', 'ok', 'peringatan'], array_map(
            fn ($li) => $li->getAttribute('data-status'),
            iterator_to_array($dom->query("//section[@id='prasyarat']//li"))
        ));
    }

    public function testParameterHanyaBaca(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Parameter', $this->teks($dom, "//section[@id='parameter']//h2"));
        $this->assertSame('Sesuai rancangan penelitian, tidak dapat diubah', $this->teks($dom, "//section[@id='parameter']//p"));
        $this->assertSame(
            ['Jumlah cluster (K) 3', 'Inisialisasi K-Means++', 'Seed acak 42', 'Normalisasi Min-Max', 'Jarak Euclidean', 'Iterasi maksimum 300'],
            $this->semuaTeks($dom, "//section[@id='parameter']//dl/div")
        );
        $this->assertSame(0, $this->jumlah($dom, '//main//input | //main//select | //main//textarea'));
    }

    public function testRiwayatKosong(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Riwayat proses', $this->teks($dom, "//section[@id='riwayat']//h2"));
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='riwayat']//table"));
        $this->assertStringContainsString('Belum ada proses', $this->teks($dom, "//section[@id='riwayat']//div[@class='kosong']"));
    }

    public function testRiwayatTerbaruDiAtasDenganFormatDesain(): void
    {
        $this->sisipProses('2026-11-29 16:05:00', 'gagal', null);
        $this->sisipProses('2026-11-30 09:42:00', 'berhasil', 0.5712);
        $this->sisipProses('2026-12-01 13:10:00', 'berhasil', 0.5799);

        $dom = $this->halamanProses();

        $this->assertSame(['Waktu', 'K', 'Silhouette', 'Status'], $this->semuaTeks($dom, "//section[@id='riwayat']//th"));
        $this->assertSame(
            [
                ['01 Des 2026, 13.10', '3', '0,58', 'Berhasil'],
                ['30 Nov 2026, 09.42', '3', '0,57', 'Berhasil'],
                ['29 Nov 2026, 16.05', '3', '–', 'Gagal'],
            ],
            array_map(
                fn ($tr) => array_map(fn ($td) => trim($td->textContent), iterator_to_array($tr->getElementsByTagName('td'))),
                iterator_to_array($dom->query("//section[@id='riwayat']//tbody/tr"))
            )
        );
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='riwayat']//tbody/tr[3]//span[contains(@class, 'badge-gagal')]"));
    }

    public function testRiwayatHanyaSepuluhTerakhir(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->sisipProses(sprintf('2026-11-%02d 08:00:00', $i), 'berhasil', 0.5);
        }

        $dom = $this->halamanProses();

        $this->assertSame(10, $this->jumlah($dom, "//section[@id='riwayat']//tbody/tr"));
        $this->assertSame('12 Nov 2026, 08.00', $this->semuaTeks($dom, "//section[@id='riwayat']//tbody/tr[1]/td[1]")[0]);
    }

    public function testKartuSiapBilaTidakAdaGalat(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Siap', $this->teks($dom, "//main//aside//span[contains(@class, 'badge')]"));
        $this->assertSame('Siap dijalankan', $this->teks($dom, '//main//aside//b'));
        $this->assertSame(
            'Semua prasyarat terpenuhi. Proses memakan waktu sekitar satu menit dan memperbarui peta publik.',
            $this->teks($dom, "//main//aside//p")
        );
        $tombol = $dom->query("//main//aside//button[contains(., 'Jalankan K-Means')]");
        $this->assertSame(1, $tombol->length);
        $this->assertFalse($tombol->item(0)->hasAttribute('disabled'));
    }

    public function testKartuBelumSiapBilaDataKurang(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 5 AND tahun = 2026');

        $dom = $this->halamanProses();

        $this->assertSame('Belum siap', $this->teks($dom, "//main//aside//span[contains(@class, 'badge')]"));
        $this->assertSame('Belum dapat dijalankan', $this->teks($dom, '//main//aside//b'));
        $this->assertTrue($dom->query("//main//aside//button[contains(., 'Jalankan K-Means')]")->item(0)->hasAttribute('disabled'));
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='prasyarat']//li[@data-status='galat']"));
        $this->assertStringContainsString('Kelurahan Contoh 05 (2026)', $this->teks($dom, "//section[@id='prasyarat']//li[@data-status='galat']"));
    }

    public function testBelumSiapBilaDataKosong(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');

        $dom = $this->halamanProses();

        $this->assertSame('Belum siap', $this->teks($dom, "//main//aside//span[contains(@class, 'badge')]"));
        $this->assertGreaterThanOrEqual(2, $this->jumlah($dom, "//section[@id='prasyarat']//li[@data-status='galat']"));
    }

    public function testNamaKelurahanDiEscape(): void
    {
        $this->db()->exec("INSERT INTO kelurahan (kode, nama, distrik) VALUES ('X.1', '<b>Nakal</b>', 'D')");

        [, $isi] = $this->ambil('/admin/proses', $this->sesi);

        $this->assertStringNotContainsString('<b>Nakal</b>', $isi);
        $this->assertStringContainsString('&lt;b&gt;Nakal&lt;/b&gt;', $isi);
    }

    public function testDialogKonfirmasiSesuaiDesain(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('Jalankan K-Means sekarang?', $this->teks($dom, "//dialog[@id='konfirmasi']//h2"));
        $this->assertSame(
            'Hasil pengelompokan baru akan menggantikan hasil sebelumnya dan langsung tampil di peta publik.',
            $this->teks($dom, "//dialog[@id='konfirmasi']//p")
        );
        $this->assertSame(['K = 3', 'Seed 42', 'Min-Max', '41 kelurahan'], $this->semuaTeks($dom, "//dialog[@id='konfirmasi']//ul[@class='ringkas-dialog']/li"));
        $this->assertSame(['Batal', 'Jalankan'], $this->semuaTeks($dom, "//dialog[@id='konfirmasi']//button"));
        $this->assertSame('ya', $dom->query("//dialog[@id='konfirmasi']//button[contains(@class, 'tombol-primer')]")->item(0)->getAttribute('value'));
    }

    public function testTombolJalankanMembukaDialog(): void
    {
        $dom = $this->halamanProses();

        $this->assertSame('konfirmasi', $dom->query("//main//aside//button[contains(., 'Jalankan K-Means')]")->item(0)->getAttribute('data-dialog-buka'));
    }

    public function testKeadaanBerjalanTersembunyiDenganLimaLangkah(): void
    {
        $dom = $this->halamanProses();

        $langkah = "//section[@id='langkah']";
        $this->assertTrue($dom->query($langkah)->item(0)->hasAttribute('hidden'));
        $this->assertSame('Proses berjalan', $this->teks($dom, "$langkah//h2"));
        $this->assertSame(
            ['Validasi data', 'Normalisasi Min-Max', 'Iterasi K-Means', 'Hitung Silhouette', 'Simpan hasil dan perbarui peta'],
            $this->semuaTeks($dom, "$langkah//ol/li")
        );
        $this->assertSame(['menunggu'], array_unique(array_map(fn ($li) => $li->getAttribute('data-keadaan'), iterator_to_array($dom->query("$langkah//ol/li")))));

        $kartu = "//main//aside//section[@id='kartu-berjalan']";
        $this->assertTrue($dom->query($kartu)->item(0)->hasAttribute('hidden'));
        $this->assertSame('Berjalan', $this->teks($dom, "$kartu//span[contains(@class, 'badge')]"));
        $this->assertSame('Sedang diproses', $this->teks($dom, "$kartu//b"));
        $this->assertSame(
            'Jangan menutup halaman ini. Peta publik tetap menampilkan hasil sebelumnya sampai proses selesai.',
            $this->teks($dom, "$kartu//p")
        );
    }

    public function testHalamanMemuatIdProsesTerakhirDanSkrip(): void
    {
        $this->sisipProses('2026-11-30 09:42:00', 'berhasil', 0.5);

        $dom = $this->halamanProses();

        $this->assertSame('1', $dom->query("//div[@id='proses']")->item(0)->getAttribute('data-terakhir'));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/proses.js']"));
    }

    public function testIdProsesTerakhirNolBilaKosong(): void
    {
        $this->assertSame('0', $this->halamanProses()->query("//div[@id='proses']")->item(0)->getAttribute('data-terakhir'));
    }
}
