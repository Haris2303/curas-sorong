<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class DashboardHalamanTest extends TestCase
{
    use AdminUji;

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function jalankanProses(): array
    {
        [, $isi] = $this->ambil('/admin/proses', $this->sesi);
        [, $respons] = $this->kirim('/admin/proses/jalankan', ['_token' => $this->token($isi)], $this->sesi);

        return json_decode($respons, true);
    }

    private function buka(): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin', $this->sesi);
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    private function semuaTeks(DOMXPath $dom, string $xpath): array
    {
        return array_map(fn ($simpul) => trim(preg_replace('/\s+/', ' ', $simpul->textContent)), iterator_to_array($dom->query($xpath)));
    }

    private function aktif(): array
    {
        return $this->db()->query('SELECT * FROM proses_clustering WHERE is_aktif = 1')->fetch();
    }

    private function angka(float $nilai, int $desimal = 2): string
    {
        return number_format($nilai, $desimal, ',', '.');
    }

    private function scalar(string $sql): mixed
    {
        return $this->db()->query($sql)->fetchColumn();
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

    public function testButuhLogin(): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil('/admin'));
    }

    public function testKepalaDanTombolJalankan(): void
    {
        $dom = $this->buka();

        $this->assertSame('Dashboard Admin', $this->teks($dom, '//h1'));
        $this->assertSame('/admin', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
        $tombol = $dom->query("//div[@class='kepala-halaman']//a[contains(@class, 'tombol-primer')]")->item(0);
        $this->assertSame('Jalankan K-Means', trim($tombol->textContent));
        $this->assertSame('/admin/proses', $tombol->getAttribute('href'));
    }

    public function testBelumAdaProses(): void
    {
        $dom = $this->buka();

        $this->assertStringContainsString('Belum ada proses', $this->teks($dom, "//div[contains(@class, 'alert')]"));
        $this->assertSame('–', $this->semuaTeks($dom, "//div[@id='kpi']/div//span[@class='kpi-angka']")[2]);
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='elbow']//svg[@role='img']"));
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='kategori']//svg[contains(@class, 'bar')]"));
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='ringkas']//tbody/tr"));
        foreach (['elbow', 'kategori', 'peta', 'ringkas'] as $id) {
            $this->assertSame(1, $this->jumlah($dom, "//section[@id='$id']//div[@class='kosong']"), $id);
        }
        $this->assertGreaterThan(0, $this->jumlah($dom, "//section[@id='tahunan']//svg"));
    }

    public function testKpiDataDariDatabase(): void
    {
        $kelurahan = (int) $this->scalar('SELECT COUNT(*) FROM kelurahan');
        $distrik = (int) $this->scalar('SELECT COUNT(DISTINCT distrik) FROM kelurahan');
        $kasus = (int) $this->scalar('SELECT SUM(jumlah_kasus) FROM rekap_curas');

        $kpi = $this->semuaTeks($this->buka(), "//div[@id='kpi']/div");

        $this->assertSame("Kelurahan dianalisis $kelurahan $distrik distrik", $kpi[0]);
        $this->assertStringStartsWith("Kasus tercatat $kasus ", $kpi[1]);
        $this->assertStringContainsString('berjalan', $kpi[1]);
        $this->assertStringStartsWith('Nilai Silhouette – ', $kpi[2]);
        $this->assertStringStartsWith('Variabel 4 ', $kpi[3]);
    }

    public function testKpiBerubahBilaDataBerubah(): void
    {
        $this->db()->exec('UPDATE rekap_curas SET jumlah_kasus = jumlah_kasus + 1 WHERE id IN (SELECT id FROM (SELECT id FROM rekap_curas LIMIT 5) t)');
        $kasus = (int) $this->scalar('SELECT SUM(jumlah_kasus) FROM rekap_curas');
        $this->db()->exec("INSERT INTO kelurahan (kode, nama, distrik) VALUES ('X-99', 'Baru', 'Distrik Baru')");

        $kpi = $this->semuaTeks($this->buka(), "//div[@id='kpi']/div");

        $this->assertStringStartsWith("Kasus tercatat $kasus ", $kpi[1]);
        $this->assertStringStartsWith('Kelurahan dianalisis 42 ', $kpi[0]);
        $this->assertStringContainsString('11 distrik', $kpi[0]);
    }

    public function testBannerBerhasilDanKpiSilhouette(): void
    {
        $this->jalankanProses();
        $p = $this->aktif();

        $dom = $this->buka();

        $this->assertSame(
            'Proses terakhir berhasil. K = ' . $p['k'] . ' · seed ' . $p['seed'] . ' · konvergen pada iterasi ' . $p['iterasi']
                . ' · Silhouette ' . $this->angka((float) $p['silhouette']) . ' · ' . formatWaktu($p['mulai']),
            $this->semuaTeks($dom, "//div[contains(@class, 'alert-sukses')]//div[@class='alert-isi']")[0]
        );
        $this->assertSame($this->angka((float) $p['silhouette']), $this->semuaTeks($dom, "//div[@id='kpi']/div//span[@class='kpi-angka']")[2]);
        $this->assertSame('K = ' . $p['k'], $this->semuaTeks($dom, "//div[@id='kpi']/div//span[@class='kpi-ket']")[2]);
    }

    public function testBannerGagalBilaProsesTerakhirGagal(): void
    {
        $this->jalankanProses();
        $this->db()->exec('DELETE FROM rekap_curas');
        $this->jalankanProses();

        $dom = $this->buka();

        $this->assertStringContainsString('Proses terakhir gagal', $this->teks($dom, "//div[contains(@class, 'alert-galat')]"));
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='elbow']//polyline"));
    }

    public function testElbowDariProsesAktif(): void
    {
        $this->jalankanProses();
        $grafik = GrafikElbow::hitung(json_decode($this->aktif()['elbow_json'], true));

        $dom = $this->buka();

        $this->assertSame('Grafik Elbow', $this->teks($dom, "//section[@id='elbow']//h2"));
        $this->assertSame($grafik['garis'], $dom->query("//section[@id='elbow']//polyline")->item(0)->getAttribute('points'));
        $this->assertSame(6, $this->jumlah($dom, "//section[@id='elbow']//circle[contains(@class, 'titik-elbow')]"));
    }

    public function testKategoriMemakaiJumlahDariHasil(): void
    {
        $this->jalankanProses();
        $id = $this->aktif()['id'];
        $jumlah = array_map(fn ($k) => (int) $this->scalar("SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = $id AND kategori = '$k'"), ['Tinggi', 'Sedang', 'Rendah']);

        $dom = $this->buka();

        $this->assertSame(
            ["Tinggi {$jumlah[0]} kelurahan", "Sedang {$jumlah[1]} kelurahan", "Rendah {$jumlah[2]} kelurahan"],
            $this->semuaTeks($dom, "//section[@id='kategori']//div[contains(@class, 'kat-baris')]/div[1]")
        );
        $lebar = array_map(fn ($el) => (float) $el->getAttribute('width'), iterator_to_array($dom->query("//section[@id='kategori']//rect[contains(@class, 'bar-isi')]")));
        foreach ($jumlah as $i => $n) {
            $this->assertEqualsWithDelta($n / array_sum($jumlah) * 100, $lebar[$i], 0.1);
        }
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='kategori']//svg[contains(@class, 'skala-sil')]"));
    }

    public function testBarTahunanDariRekap(): void
    {
        $dom = $this->buka();

        $tahun = $this->db()->query('SELECT tahun, SUM(jumlah_kasus) k, MIN(bulan_data) b FROM rekap_curas GROUP BY tahun ORDER BY tahun')->fetchAll();
        $this->assertSame(
            array_map(fn ($t) => $t['tahun'] . ($t['b'] < 12 ? ' berjalan' : ''), $tahun),
            $this->semuaTeks($dom, "//section[@id='tahunan']//text[contains(@class, 'bar-tahun')]")
        );
        $this->assertSame(
            array_map(fn ($t) => (string) $t['k'], $tahun),
            $this->semuaTeks($dom, "//section[@id='tahunan']//text[contains(@class, 'bar-nilai')]")
        );
        $tinggi = array_map(fn ($el) => (float) $el->getAttribute('height'), iterator_to_array($dom->query("//section[@id='tahunan']//rect[contains(@class, 'bar-tahunan')]")));
        $maks = max(array_column($tahun, 'k'));
        foreach ($tahun as $i => $t) {
            $this->assertEqualsWithDelta($t['k'] / $maks * max($tinggi), $tinggi[$i], 0.2);
        }
    }

    public function testBarTahunanTanpaDataTidakError(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');

        $dom = $this->buka();

        $this->assertSame(1, $this->jumlah($dom, "//section[@id='tahunan']//div[@class='kosong']"));
    }

    public function testPetaPratinjau(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);

        $dom = $this->buka();

        $this->assertSame('Pratinjau peta publik', $this->teks($dom, "//section[@id='peta']//h2"));
        $this->assertSame(41, $this->jumlah($dom, "//section[@id='peta']//path[contains(@class, 'wilayah')]"));
        $this->assertSame('Buka peta', $this->teks($dom, "//section[@id='peta']//a"));
        $this->assertSame('/', $dom->query("//section[@id='peta']//a")->item(0)->getAttribute('href'));
    }

    public function testPetaKosongTanpaGeometri(): void
    {
        $this->jalankanProses();

        $dom = $this->buka();

        $this->assertSame(0, $this->jumlah($dom, "//section[@id='peta']//path[contains(@class, 'wilayah')]"));
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='peta']//div[@class='kosong']"));
    }

    public function testTabelRingkasTujuhBarisDariDatabase(): void
    {
        $this->jalankanProses();
        $id = $this->aktif()['id'];

        $dom = $this->buka();

        $this->assertSame(['Kelurahan', 'X1', 'X2', 'X3', 'X4', 'Cluster', 'Kategori'], array_map(fn ($t) => preg_replace('/ · .*/', '', $t), $this->semuaTeks($dom, "//section[@id='ringkas']//th")));
        $baris = $dom->query("//section[@id='ringkas']//tbody/tr");
        $this->assertSame(7, $baris->length);
        $this->assertSame('Menampilkan 7 dari 41 kelurahan', $this->teks($dom, "//section[@id='ringkas']//small[@class='catatan-tabel']"));
        foreach ($baris as $tr) {
            $sel = array_map(fn ($td) => trim($td->textContent), iterator_to_array($tr->getElementsByTagName('td')));
            $q = $this->db()->prepare('SELECT h.x1, h.x2, h.x3, h.x4, h.cluster, h.kategori FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id WHERE h.proses_id = ? AND k.nama = ?');
            $q->execute([$id, $sel[0]]);
            $db = $q->fetch();
            $this->assertSame(
                [(string) (int) $db['x1'], (string) (int) $db['x2'], (string) (int) $db['x3'], $this->angka((float) $db['x4'], 1), 'C' . ($db['cluster'] + 1), $db['kategori']],
                array_slice($sel, 1),
                $sel[0]
            );
        }
        $this->assertSame('Tinggi', trim($baris->item(0)->getElementsByTagName('td')->item(6)->textContent));
    }

    public function testSemuaAngkaBerubahBilaProsesDijalankanUlang(): void
    {
        $this->jalankanProses();
        $sebelum = $this->semuaTeks($this->buka(), "//div[@id='kpi']/div")[2] . $this->teks($this->buka(), "//section[@id='kategori']");
        $this->db()->exec('UPDATE rekap_curas SET jumlah_kasus = jumlah_kasus * 3 + kelurahan_id % 5 WHERE tahun IN (2024, 2025)');
        $this->jalankanProses();
        $baru = $this->aktif();

        $dom = $this->buka();

        $this->assertSame($this->angka((float) $baru['silhouette']), $this->semuaTeks($dom, "//div[@id='kpi']/div//span[@class='kpi-angka']")[2]);
        $this->assertNotSame($sebelum, $this->semuaTeks($dom, "//div[@id='kpi']/div")[2] . $this->teks($dom, "//section[@id='kategori']"));
    }

    public function testNamaKelurahanDiEscape(): void
    {
        $this->jalankanProses();
        $this->db()->exec("UPDATE kelurahan SET nama = '<b>Nakal</b>' WHERE id IN (SELECT kelurahan_id FROM hasil_clustering WHERE kategori = 'Tinggi')");

        [, $isi] = $this->ambil('/admin', $this->sesi);

        $this->assertStringNotContainsString('<b>Nakal</b>', $isi);
        $this->assertStringContainsString('&lt;b&gt;Nakal&lt;/b&gt;', $isi);
    }
}
