<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class HasilHalamanTest extends TestCase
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

    private function buka(string $kueri = ''): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin/hasil' . $kueri, $this->sesi);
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
        $this->assertDialihkan('/admin/login', $this->ambil('/admin/hasil'));
    }

    public function testBelumAdaHasil(): void
    {
        $dom = $this->buka();

        $this->assertSame('Hasil dan Evaluasi', $this->teks($dom, '//h1'));
        $this->assertSame('/admin/hasil', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
        $this->assertStringContainsString('Belum ada hasil', $this->teks($dom, "//main//div[@class='kosong']"));
        $this->assertSame('/admin/proses', $dom->query("//main//div[@class='kosong']//a")->item(0)->getAttribute('href'));
        $this->assertSame(0, $this->jumlah($dom, "//div[contains(@class, 'kpi-baris')]"));
    }

    public function testHanyaProsesGagalTetapBelumAdaHasil(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');
        $this->jalankanProses();

        $this->assertSame(0, $this->jumlah($this->buka(), "//div[contains(@class, 'kpi-baris')]"));
    }

    public function testKepalaHalamanMemuatWaktuProses(): void
    {
        $this->jalankanProses();
        $proses = $this->aktif();

        $dom = $this->buka();

        $this->assertSame(
            'Evaluasi kualitas pengelompokan terakhir · ' . formatWaktu($proses['mulai']),
            $this->teks($dom, "//div[@class='kepala-teks']/p")
        );
        $this->assertSame((string) $proses['id'], $dom->query("//div[@id='hasil']")->item(0)->getAttribute('data-proses'));
    }

    public function testKpiDariProsesAktif(): void
    {
        $this->jalankanProses();
        $proses = $this->aktif();

        $this->assertSame(
            [
                'Cluster 3 K-Means++ · seed 42',
                'Silhouette ' . $this->angka((float) $proses['silhouette']) . ' rata-rata seluruh kelurahan',
                'WCSS ' . $this->angka((float) $proses['wcss'], 1) . ' jumlah kuadrat jarak ke centroid',
                'Iterasi ' . $proses['iterasi'] . ' konvergen',
            ],
            $this->semuaTeks($this->buka(), "//div[contains(@class, 'kpi-baris')]/div")
        );
    }

    public function testElbowDariElbowJson(): void
    {
        $this->jalankanProses();
        $proses = $this->aktif();
        $grafik = GrafikElbow::hitung(json_decode($proses['elbow_json'], true));

        $dom = $this->buka();

        $this->assertSame('Grafik Elbow', $this->teks($dom, "//section[@id='elbow']//h2"));
        $this->assertSame('WCSS untuk K = 1 sampai 6.', $this->teks($dom, "//section[@id='elbow']//p"));
        $svg = $dom->query("//section[@id='elbow']//svg")->item(0);
        $this->assertSame('img', $svg->getAttribute('role'));
        $this->assertStringStartsWith('Grafik Elbow', $svg->getAttribute('aria-label'));
        $this->assertSame($grafik['garis'], $dom->query("//section[@id='elbow']//polyline")->item(0)->getAttribute('points'));
        $this->assertSame(6, $this->jumlah($dom, "//section[@id='elbow']//circle[contains(@class, 'titik-elbow')]"));
        $this->assertSame(['1', '2', '3', '4', '5', '6'], $this->semuaTeks($dom, "//section[@id='elbow']//text[contains(@class, 'sumbu-k')]"));
        $this->assertSame(['0', '5', '10'], array_slice($this->semuaTeks($dom, "//section[@id='elbow']//text[contains(@class, 'sumbu-nilai')]"), 0, 3));
        $this->assertContains('K = 3', $this->semuaTeks($dom, "//section[@id='elbow']//text"));
        $this->assertSame('220', $dom->query("//section[@id='elbow']//circle[contains(@class, 'elbow-terpilih')]")->item(0)->getAttribute('cx'));
    }

    public function testElbowBerubahBilaDataBerubah(): void
    {
        $this->jalankanProses();
        $this->db()->exec("UPDATE proses_clustering SET elbow_json = '{\"1\":10,\"2\":5,\"3\":0}' WHERE is_aktif = 1");

        $dom = $this->buka();

        $this->assertSame('64,40 142,126 220,212', $dom->query("//section[@id='elbow']//polyline")->item(0)->getAttribute('points'));
        $this->assertSame(3, $this->jumlah($dom, "//section[@id='elbow']//circle[contains(@class, 'titik-elbow')]"));
        $this->assertSame('WCSS untuk K = 1 sampai 3.', $this->teks($dom, "//section[@id='elbow']//p"));
    }

    public function testSilhouettePerClusterTerurutKategori(): void
    {
        $this->jalankanProses();
        $proses = $this->aktif();
        $centroid = json_decode($proses['centroid_json'], true);
        $peta = array_column($centroid, 'kategori', 'cluster');
        $nilai = [];
        foreach (array_keys($peta) as $j) {
            $nilai[$j] = ['Tinggi' => 0.5, 'Sedang' => 0.25, 'Rendah' => -0.1][$peta[$j]];
        }
        $this->db()->prepare('UPDATE proses_clustering SET silhouette_cluster_json = ? WHERE id = ?')
            ->execute([json_encode($nilai, JSON_FORCE_OBJECT), $proses['id']]);

        $dom = $this->buka();

        $this->assertSame('Silhouette per cluster', $this->teks($dom, "//section[@id='silhouette']//h2"));
        $this->assertSame('Rata-rata keseluruhan ' . $this->angka((float) $proses['silhouette']) . '.', $this->teks($dom, "//section[@id='silhouette']//p"));
        $this->assertSame(['Tinggi 0,50', 'Sedang 0,25', 'Rendah -0,10'], $this->semuaTeks($dom, "//section[@id='silhouette']//div[contains(@class, 'sil-baris')]/div[1]"));
        $this->assertSame(
            ['50', '25', '0'],
            array_map(fn ($el) => $el->getAttribute('width'), iterator_to_array($dom->query("//section[@id='silhouette']//rect[contains(@class, 'bar-isi')]")))
        );
    }

    public function testSkalaSilhouetteMenandaiRataRata(): void
    {
        $this->jalankanProses();
        $proses = $this->aktif();

        $dom = $this->buka();

        $svg = $dom->query("//section[@id='silhouette']//svg[contains(@class, 'skala-sil')]")->item(0);
        $this->assertStringContainsString('rata-rata ' . $this->angka((float) $proses['silhouette']), $svg->getAttribute('aria-label'));
        $x = round(24 + ((float) $proses['silhouette'] + 1) / 2 * 392, 1);
        $this->assertEqualsWithDelta($x, (float) $dom->query("//section[@id='silhouette']//circle")->item(0)->getAttribute('cx'), 0.05);
        $this->assertSame(['−1', '0', '1'], $this->semuaTeks($dom, "//section[@id='silhouette']//svg[contains(@class, 'skala-sil')]//text"));
    }

    public function testCentroidTerurutTinggiKeRendah(): void
    {
        $this->jalankanProses();

        $dom = $this->buka();

        $this->assertSame('Centroid akhir', $this->teks($dom, "//section[@id='centroid']//h2"));
        $this->assertSame(['Cluster', 'X1', 'X2', 'X3', 'X4', 'Kategori', 'Kelurahan'], $this->semuaTeks($dom, "//section[@id='centroid']//th"));
        $baris = array_map(
            fn ($tr) => array_map(fn ($td) => trim($td->textContent), iterator_to_array($tr->getElementsByTagName('td'))),
            iterator_to_array($dom->query("//section[@id='centroid']//tbody/tr"))
        );
        $this->assertSame(['Tinggi', 'Sedang', 'Rendah'], array_column($baris, 5));
        $this->assertSame(41, array_sum(array_column($baris, 6)));
    }

    public function testPetaKosongBilaBelumAdaBatasWilayah(): void
    {
        $this->jalankanProses();

        $dom = $this->buka();

        $this->assertSame('Peta hasil', $this->teks($dom, "//section[@id='peta']//h2"));
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='peta']//svg[@role='img']"));
        $this->assertStringContainsString('Batas wilayah belum tersedia', $this->teks($dom, "//section[@id='peta']//div[@class='kosong']"));
    }

    public function testPetaMewarnaiMenurutKategori(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(41);

        $dom = $this->buka();

        $this->assertSame(41, $this->jumlah($dom, "//section[@id='peta']//path[contains(@class, 'wilayah')]"));
        $this->assertSame(0, $this->jumlah($dom, "//section[@id='peta']//div[@class='kosong']"));
        foreach (['Tinggi', 'Sedang', 'Rendah'] as $kategori) {
            $harapan = (int) $this->db()->query("SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = {$this->aktif()['id']} AND kategori = '$kategori'")->fetchColumn();
            $this->assertSame($harapan, $this->jumlah($dom, "//section[@id='peta']//path[contains(@class, 'wilayah-" . strtolower($kategori) . "')]"), $kategori);
        }
        $this->assertSame('img', $dom->query("//section[@id='peta']//svg")->item(0)->getAttribute('role'));
    }

    public function testPetaSebagianWilayahDenganCatatan(): void
    {
        $this->jalankanProses();
        $this->isiGeometri(10);

        $dom = $this->buka();

        $this->assertSame(10, $this->jumlah($dom, "//section[@id='peta']//path[contains(@class, 'wilayah')]"));
        $this->assertStringContainsString('31 kelurahan belum punya batas wilayah', $this->teks($dom, "//section[@id='peta']//small"));
    }

    public function testTabelKelurahanHalamanPertama(): void
    {
        $this->jalankanProses();

        $dom = $this->buka();

        $this->assertSame('Hasil per kelurahan', $this->teks($dom, "//section[@id='kelurahan']//h2"));
        $this->assertSame(['Kelurahan', 'Distrik', 'Cluster', 'Skor normal', 'Kategori'], $this->semuaTeks($dom, "//section[@id='kelurahan']//th"));
        $baris = $this->semuaTeks($dom, "//section[@id='kelurahan']//tbody/tr");
        $this->assertCount(8, $baris);
        $this->assertSame('Menampilkan 1–8 dari 41 kelurahan', $this->teks($dom, "//section[@id='kelurahan']//span[@class='pager-info']"));
    }

    public function testBarisTabelCocokDenganDatabase(): void
    {
        $hasil = $this->jalankanProses();
        $dom = $this->buka();

        foreach ($dom->query("//section[@id='kelurahan']//tbody/tr") as $tr) {
            $sel = array_map(fn ($td) => trim($td->textContent), iterator_to_array($tr->getElementsByTagName('td')));
            $db = $this->db()->prepare(
                'SELECT k.distrik, h.cluster, h.kategori, (h.n1 + h.n2 + h.n3 + h.n4) / 4 AS skor
                 FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id WHERE h.proses_id = ? AND k.nama = ?'
            );
            $db->execute([$hasil['proses_id'], $sel[0]]);
            $baris = $db->fetch();

            $this->assertSame([$baris['distrik'], 'C' . ($baris['cluster'] + 1), $this->angka((float) $baris['skor']), $baris['kategori']], array_slice($sel, 1), $sel[0]);
        }
    }

    public function testUrutanTinggiDuluLaluSkorTurun(): void
    {
        $this->jalankanProses();

        $dom = $this->buka('?kategori=Semua&hal=1');
        $kategori = array_map(fn ($td) => trim($td->textContent), iterator_to_array($dom->query("//section[@id='kelurahan']//tbody/tr/td[5]")));
        $skor = array_map(fn ($td) => (float) str_replace(',', '.', trim($td->textContent)), iterator_to_array($dom->query("//section[@id='kelurahan']//tbody/tr/td[4]")));

        $urutan = ['Tinggi' => 0, 'Sedang' => 1, 'Rendah' => 2];
        $kunci = array_map(fn ($k) => $urutan[$k], $kategori);
        $terurut = $kunci;
        sort($terurut);
        $this->assertSame($terurut, $kunci);
        $this->assertSame('Tinggi', $kategori[0]);
        foreach ($skor as $i => $nilai) {
            if ($i > 0 && $kategori[$i] === $kategori[$i - 1]) {
                $this->assertLessThanOrEqual($skor[$i - 1], $nilai);
            }
        }
    }

    public function testFilterKategori(): void
    {
        $hasil = $this->jalankanProses();
        $jumlah = (int) $this->db()->query("SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = {$hasil['proses_id']} AND kategori = 'Rendah'")->fetchColumn();

        $dom = $this->buka('?kategori=Rendah');

        $this->assertSame(['Semua', 'Tinggi', 'Sedang', 'Rendah'], $this->semuaTeks($dom, "//nav[@aria-label='Filter kategori']/a"));
        $this->assertSame('Rendah', $this->teks($dom, "//nav[@aria-label='Filter kategori']/a[@aria-current='true']"));
        $this->assertSame(['Rendah'], array_unique(array_map(fn ($td) => trim($td->textContent), iterator_to_array($dom->query("//section[@id='kelurahan']//tbody/tr/td[5]")))));
        $this->assertSame("Menampilkan 1–8 dari $jumlah kelurahan", $this->teks($dom, "//section[@id='kelurahan']//span[@class='pager-info']"));
    }

    public function testPagerMempertahankanFilter(): void
    {
        $this->jalankanProses();

        $dom = $this->buka('?kategori=Rendah');

        $tautan = $dom->query("//section[@id='kelurahan']//nav[@class='pager-daftar']/a");
        $this->assertGreaterThan(1, $tautan->length);
        foreach ($tautan as $a) {
            $this->assertStringContainsString('kategori=Rendah', $a->getAttribute('href'));
        }
    }

    public function testHalamanKeduaBerisiBarisBerbeda(): void
    {
        $this->jalankanProses();

        $satu = $this->semuaTeks($this->buka('?hal=1'), "//section[@id='kelurahan']//tbody/tr/td[1]");
        $dua = $this->semuaTeks($this->buka('?hal=2'), "//section[@id='kelurahan']//tbody/tr/td[1]");

        $this->assertSame([], array_intersect($satu, $dua));
        $this->assertCount(8, $dua);
    }

    public function testKategoriTakSahDianggapSemua(): void
    {
        $this->jalankanProses();

        $dom = $this->buka('?kategori=' . urlencode("' OR 1=1 --"));

        $this->assertSame('Semua', $this->teks($dom, "//nav[@aria-label='Filter kategori']/a[@aria-current='true']"));
        $this->assertSame('Menampilkan 1–8 dari 41 kelurahan', $this->teks($dom, "//section[@id='kelurahan']//span[@class='pager-info']"));
    }

    public function testAngkaBerubahBilaProsesDijalankanUlang(): void
    {
        $pertama = $this->jalankanProses();
        $this->assertSame((string) $pertama['proses_id'], $this->buka()->query("//div[@id='hasil']")->item(0)->getAttribute('data-proses'));

        $this->db()->exec('UPDATE rekap_curas SET jumlah_kasus = jumlah_kasus * 3 + kelurahan_id % 5 WHERE tahun IN (2024, 2025)');
        $kedua = $this->jalankanProses();
        $dom = $this->buka();

        $this->assertSame('berhasil', $kedua['status']);
        $this->assertSame((string) $kedua['proses_id'], $dom->query("//div[@id='hasil']")->item(0)->getAttribute('data-proses'));
        $baru = $this->aktif();
        $this->assertSame('Silhouette ' . $this->angka((float) $baru['silhouette']) . ' rata-rata seluruh kelurahan', $this->semuaTeks($dom, "//div[contains(@class, 'kpi-baris')]/div")[1]);
        $this->assertSame(
            GrafikElbow::hitung(json_decode($baru['elbow_json'], true))['garis'],
            $dom->query("//section[@id='elbow']//polyline")->item(0)->getAttribute('points')
        );
    }

    public function testNamaKelurahanDiEscape(): void
    {
        $this->jalankanProses();
        $this->db()->exec("UPDATE kelurahan SET nama = '<b>Nakal</b>' WHERE id = 1");
        $this->isiGeometri(1);

        [, $isi] = $this->ambil('/admin/hasil?kategori=Semua&hal=1', $this->sesi);
        [, $isiLain] = $this->ambil('/admin/hasil?kategori=Rendah&hal=1', $this->sesi);

        foreach ([$isi, $isiLain] as $html) {
            $this->assertStringNotContainsString('<b>Nakal</b>', $html);
        }
        $this->assertStringContainsString('&lt;b&gt;Nakal&lt;/b&gt;', $isi . $isiLain);
    }
}
