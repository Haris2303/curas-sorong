<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';
require_once __DIR__ . '/../app/bootstrap.php';

class ProsesHasilTest extends TestCase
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

    private function buka(int|string $proses): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin/proses?proses=' . $proses, $this->sesi);
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    private function semuaTeks(DOMXPath $dom, string $xpath): array
    {
        return array_map(fn ($simpul) => trim(preg_replace('/\s+/', ' ', $simpul->textContent)), iterator_to_array($dom->query($xpath)));
    }

    private function proses(int $id): array
    {
        return $this->db()->query("SELECT * FROM proses_clustering WHERE id = $id")->fetch();
    }

    private function baris(DOMXPath $dom, string $xpath): array
    {
        return array_map(
            fn ($tr) => array_map(fn ($td) => trim(preg_replace('/\s+/', ' ', $td->textContent)), iterator_to_array($tr->getElementsByTagName('td'))),
            iterator_to_array($dom->query($xpath))
        );
    }

    private function keadaanLangkah(DOMXPath $dom, string $bagian): array
    {
        return array_map(fn ($li) => $li->getAttribute('data-keadaan'), iterator_to_array($dom->query("$bagian//ol/li")));
    }

    public function testBerhasilMenampilkanKpiDariProses(): void
    {
        $hasil = $this->jalankanProses();
        $proses = $this->proses($hasil['proses_id']);

        $dom = $this->buka($hasil['proses_id']);

        $this->assertSame('Proses K-Means', $this->teks($dom, '//h1'));
        $this->assertSame(
            [
                'Cluster 3 K-Means++ · seed 42',
                'Iterasi ' . $proses['iterasi'] . ' konvergen',
                'Silhouette ' . number_format((float) $proses['silhouette'], 2, ',', '.') . ' rata-rata seluruh kelurahan',
                'WCSS ' . number_format((float) $proses['wcss'], 1, ',', '.') . ' jumlah kuadrat jarak ke centroid',
            ],
            $this->semuaTeks($dom, "//div[contains(@class, 'kpi-baris')]/div")
        );
    }

    public function testBerhasilMenampilkanCentroidTerurutTinggiKeRendah(): void
    {
        $hasil = $this->jalankanProses();

        $dom = $this->buka($hasil['proses_id']);

        $this->assertSame('Centroid akhir', $this->teks($dom, "//section[@id='centroid']//h2"));
        $this->assertSame(
            'Nilai ternormalisasi 0–1. Kategori ditentukan dari urutan centroid.',
            $this->teks($dom, "//section[@id='centroid']//p")
        );
        $this->assertSame(['Cluster', 'X1', 'X2', 'X3', 'X4', 'Kategori', 'Kelurahan'], $this->semuaTeks($dom, "//section[@id='centroid']//th"));

        $baris = $this->baris($dom, "//section[@id='centroid']//tbody/tr");
        $this->assertSame(['Tinggi', 'Sedang', 'Rendah'], array_column($baris, 5));
        $this->assertSame(41, array_sum(array_column($baris, 6)));

        $centroid = json_decode($this->proses($hasil['proses_id'])['centroid_json'], true);
        $tinggi = array_values(array_filter($centroid, fn ($c) => $c['kategori'] === 'Tinggi'))[0];
        $this->assertSame('C' . ($tinggi['cluster'] + 1), $baris[0][0]);
        $this->assertSame(array_map(fn ($n) => number_format($n, 2, ',', '.'), $tinggi['pusat']), array_slice($baris[0], 1, 4));
    }

    public function testBerhasilKartuSamping(): void
    {
        $hasil = $this->jalankanProses();
        $proses = $this->proses($hasil['proses_id']);

        $dom = $this->buka($hasil['proses_id']);

        $this->assertSame('Berhasil', $this->teks($dom, "//main//aside//span[contains(@class, 'badge')]"));
        $this->assertSame('Selesai', $this->teks($dom, '//main//aside//b'));
        $this->assertSame(formatWaktu($proses['mulai']) . ' · 41 kelurahan diperbarui.', $this->teks($dom, '//main//aside//p'));
        $this->assertSame('/admin/hasil', $dom->query("//main//aside//a[contains(., 'Lihat hasil dan evaluasi')]")->item(0)->getAttribute('href'));
        $this->assertSame('/', $dom->query("//main//aside//a[contains(., 'Buka peta publik')]")->item(0)->getAttribute('href'));
    }

    public function testBerhasilTidakMemuatBagianKeadaanSiap(): void
    {
        $hasil = $this->jalankanProses();

        $dom = $this->buka($hasil['proses_id']);

        foreach (['prasyarat', 'parameter', 'riwayat'] as $id) {
            $this->assertSame(0, $this->jumlah($dom, "//section[@id='$id']"), $id);
        }
        $this->assertSame(0, $this->jumlah($dom, "//dialog[@id='konfirmasi']"));
        $this->assertSame(0, $this->jumlah($dom, "//script[@src='/assets/js/proses.js']"));
    }

    public function testToastBerhasilSesuaiDesain(): void
    {
        $hasil = $this->jalankanProses();

        $dom = $this->buka($hasil['proses_id']);

        $this->assertSame('Proses K-Means selesai', $this->teks($dom, "//div[@class='toast-area']//b"));
        $this->assertSame('Peta publik sudah diperbarui dengan hasil terbaru.', $this->teks($dom, "//div[@class='toast-area']//div[@class='toast-isi']/span"));
    }

    public function testProsesTakDikenalKembaliKeKeadaanSiap(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, is_aktif, mulai) VALUES (1, 3, 42, 'berjalan', 2, 0, NOW())");

        foreach (['999', 'abc', '1', '-5'] as $nilai) {
            $dom = $this->buka($nilai);

            $this->assertSame(1, $this->jumlah($dom, "//section[@id='prasyarat']"), $nilai);
            $this->assertSame(0, $this->jumlah($dom, "//section[@id='centroid']"), $nilai);
        }
    }

    public function testGagalMenampilkanAlertDanHasilLamaTetapAktif(): void
    {
        $lama = $this->jalankanProses();
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 7 AND tahun = 2025');
        $gagal = $this->jalankanProses();

        $dom = $this->buka($gagal['proses_id']);

        $alert = "//main//div[contains(@class, 'alert-galat')]";
        $this->assertSame('alert', $dom->query($alert)->item(0)->getAttribute('role'));
        $this->assertSame('Proses K-Means gagal pada tahap validasi data', $this->teks($dom, "$alert//b"));
        $pesan = $this->teks($dom, "$alert//span");
        $this->assertStringContainsString('Kelurahan Contoh 07 (2025)', $pesan);
        $this->assertStringContainsString('Lengkapi data lalu jalankan ulang.', $pesan);
        $this->assertStringContainsString('Hasil sebelumnya tetap dipakai di peta publik.', $pesan);
        $this->assertSame('/admin/kasus', $dom->query("$alert//a[contains(., 'Buka Data Kasus')]")->item(0)->getAttribute('href'));
        $this->assertSame((int) $lama['proses_id'], (int) $this->db()->query('SELECT id FROM proses_clustering WHERE is_aktif = 1')->fetchColumn());
    }

    public function testGagalRincianLangkahDanKartuSamping(): void
    {
        $lama = $this->jalankanProses();
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 7 AND tahun = 2025');
        $gagal = $this->jalankanProses();
        $proses = $this->proses($gagal['proses_id']);

        $dom = $this->buka($gagal['proses_id']);

        $this->assertSame('Rincian proses', $this->teks($dom, "//section[@id='rincian']//h2"));
        $this->assertSame('Dihentikan ' . date('H.i', strtotime($proses['selesai'])), $this->teks($dom, "//section[@id='rincian']//p"));
        $this->assertSame(['gagal', 'menunggu', 'menunggu', 'menunggu', 'menunggu'], $this->keadaanLangkah($dom, "//section[@id='rincian']"));
        $this->assertSame('Proses dihentikan pada tahap ini.', $this->teks($dom, "//section[@id='rincian']//li[@data-keadaan='gagal']//small"));

        $this->assertSame('Gagal', $this->teks($dom, "//main//aside//span[contains(@class, 'badge')]"));
        $this->assertSame('Tidak ada perubahan', $this->teks($dom, '//main//aside//b'));
        $this->assertSame(
            'Hasil sebelumnya (' . formatWaktu($this->proses($lama['proses_id'])['mulai']) . ') tetap aktif di peta publik.',
            $this->teks($dom, '//main//aside//p')
        );
        $this->assertSame(1, $this->jumlah($dom, "//section[@id='riwayat']//tbody/tr[1]//span[contains(@class, 'badge-gagal')]"));
        $this->assertSame(1, $this->jumlah($dom, "//dialog[@id='konfirmasi']"));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/proses.js']"));
    }

    public function testGagalLangkahTerakhirMenandaiEmpatSelesai(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, pesan_error, is_aktif, mulai, selesai) VALUES (1, 3, 42, 'gagal', 5, 'gagal uji', 0, NOW(), NOW())");

        $dom = $this->buka(1);

        $this->assertSame('Proses K-Means gagal pada tahap penyimpanan', $this->teks($dom, "//main//div[contains(@class, 'alert-galat')]//b"));
        $this->assertSame(['selesai', 'selesai', 'selesai', 'selesai', 'gagal'], $this->keadaanLangkah($dom, "//section[@id='rincian']"));
    }

    public function testGagalTanpaHasilSebelumnya(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');
        $gagal = $this->jalankanProses();

        $dom = $this->buka($gagal['proses_id']);

        $this->assertStringContainsString('Belum ada hasil sebelumnya', $this->teks($dom, '//main//aside//p'));
        $this->assertStringNotContainsString('tetap dipakai', $this->teks($dom, "//main//div[contains(@class, 'alert-galat')]//span"));
    }

    public function testGagalTombolJalankanUlangMengikutiPrasyarat(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 7 AND tahun = 2025');
        $gagal = $this->jalankanProses();

        $tombol = $this->buka($gagal['proses_id'])->query("//main//aside//button[contains(., 'Jalankan ulang')]")->item(0);
        $this->assertTrue($tombol->hasAttribute('disabled'));

        $this->db()->exec('INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES (7, 2025, 0, 12)');
        $tombol = $this->buka($gagal['proses_id'])->query("//main//aside//button[contains(., 'Jalankan ulang')]")->item(0);
        $this->assertFalse($tombol->hasAttribute('disabled'));
        $this->assertSame('konfirmasi', $tombol->getAttribute('data-dialog-buka'));
    }

    public function testGagalLaluPulihBerhasil(): void
    {
        $lama = $this->jalankanProses();
        $baris = $this->db()->query('SELECT jumlah_kasus, bulan_data FROM rekap_curas WHERE kelurahan_id = 7 AND tahun = 2025')->fetch();

        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 7 AND tahun = 2025');
        $gagal = $this->jalankanProses();
        $this->assertSame('gagal', $gagal['status']);
        $this->assertSame((int) $lama['proses_id'], (int) $this->db()->query('SELECT id FROM proses_clustering WHERE is_aktif = 1')->fetchColumn());

        $this->db()->prepare('INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES (7, 2025, ?, ?)')
            ->execute([$baris['jumlah_kasus'], $baris['bulan_data']]);
        $pulih = $this->jalankanProses();

        $this->assertSame('berhasil', $pulih['status']);
        $this->assertSame((int) $pulih['proses_id'], (int) $this->db()->query('SELECT id FROM proses_clustering WHERE is_aktif = 1')->fetchColumn());
        $this->assertSame(1, $this->jumlah($this->buka($pulih['proses_id']), "//section[@id='centroid']"));
        $this->assertSame(
            $this->db()->query('SELECT cluster FROM hasil_clustering WHERE proses_id = ' . (int) $lama['proses_id'] . ' ORDER BY kelurahan_id')->fetchAll(PDO::FETCH_COLUMN),
            $this->db()->query('SELECT cluster FROM hasil_clustering WHERE proses_id = ' . (int) $pulih['proses_id'] . ' ORDER BY kelurahan_id')->fetchAll(PDO::FETCH_COLUMN)
        );
    }

    public function testPesanGalatDiEscape(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, pesan_error, is_aktif, mulai, selesai) VALUES (1, 3, 42, 'gagal', 1, '<script>x</script>', 0, NOW(), NOW())");

        [, $isi] = $this->ambil('/admin/proses?proses=1', $this->sesi);

        $this->assertStringNotContainsString('<script>x</script>', $isi);
        $this->assertStringContainsString('&lt;script&gt;x&lt;/script&gt;', $isi);
    }
}
