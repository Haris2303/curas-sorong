<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';
require_once __DIR__ . '/../app/bootstrap.php';

class ClusteringPipelineTest extends TestCase
{
    private static array $cfg;
    private PDO $pdo;
    private int $adminId;

    public static function setUpBeforeClass(): void
    {
        self::$cfg = config();
        self::$cfg['DB_NAME'] .= '_test';
    }

    public static function tearDownAfterClass(): void
    {
        Database::buka(self::$cfg, false)->exec('DROP DATABASE `' . self::$cfg['DB_NAME'] . '`');
    }

    protected function setUp(): void
    {
        $this->pdo = resetDatabase(self::$cfg);
        $this->adminId = (int) $this->pdo->query('SELECT id FROM admin LIMIT 1')->fetchColumn();
    }

    private function nilai(string $sql): mixed
    {
        return $this->pdo->query($sql)->fetchColumn();
    }

    private function jalankan(): array
    {
        return ClusteringPipeline::jalankan($this->pdo, $this->adminId, 42);
    }

    private function labelAktif(): array
    {
        return $this->pdo->query(
            'SELECT h.kelurahan_id, h.cluster FROM hasil_clustering h
             JOIN proses_clustering p ON p.id = h.proses_id WHERE p.is_aktif = 1 ORDER BY h.kelurahan_id'
        )->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function testPrasyaratDataSeedLengkap(): void
    {
        $hasil = ClusteringPipeline::prasyarat($this->pdo);

        $this->assertSame([], $hasil['galat']);
        $this->assertCount(1, $hasil['peringatan']);
        $this->assertStringContainsString('41', $hasil['peringatan'][0]);
    }

    public function testPrasyaratDataKosong(): void
    {
        $this->pdo->exec('DELETE FROM rekap_curas');

        $galat = ClusteringPipeline::prasyarat($this->pdo)['galat'];

        $this->assertNotSame([], $galat);
        foreach ([2023, 2024, 2025, 2026] as $tahun) {
            $this->assertStringContainsString((string) $tahun, implode(' ', $galat));
        }
    }

    public function testPrasyaratKelurahanKurangDariTiga(): void
    {
        $this->pdo->exec('DELETE FROM kelurahan WHERE id > 2');

        $galat = ClusteringPipeline::prasyarat($this->pdo)['galat'];

        $this->assertStringContainsString('3', implode(' ', $galat));
    }

    public function testBerhasilMenyimpanSemuaHasil(): void
    {
        $hasil = $this->jalankan();

        $this->assertSame('berhasil', $hasil['status']);
        $proses = $this->pdo->query('SELECT * FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id'])->fetch();
        $this->assertSame(3, (int) $proses['k']);
        $this->assertSame(42, (int) $proses['seed']);
        $this->assertSame($this->adminId, (int) $proses['admin_id']);
        $this->assertSame(1, (int) $proses['is_aktif']);
        $this->assertNotNull($proses['selesai']);
        $this->assertGreaterThanOrEqual(-1, (float) $proses['silhouette']);
        $this->assertLessThanOrEqual(1, (float) $proses['silhouette']);
        $this->assertSame([1, 2, 3, 4, 5, 6], array_keys(json_decode($proses['elbow_json'], true)));
        $this->assertCount(3, json_decode($proses['centroid_json'], true));
        $this->assertCount(3, json_decode($proses['silhouette_cluster_json'], true));
        $this->assertSame(41, (int) $this->nilai('SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = ' . (int) $hasil['proses_id']));
    }

    public function testHasilMemuatNilaiAsliDanTernormalisasi(): void
    {
        $hasil = $this->jalankan();

        // kelurahan 3: kasus 2, 1, 2 dan 1 kasus dalam 10 bulan, X4 = 1,2
        $baris = $this->pdo->query(
            'SELECT x1, x2, x3, x4, n1, n2, n3, n4 FROM hasil_clustering WHERE kelurahan_id = 3 AND proses_id = ' . (int) $hasil['proses_id']
        )->fetch();

        $this->assertEquals([2, 1, 2, 1.2], [(float) $baris['x1'], (float) $baris['x2'], (float) $baris['x3'], (float) $baris['x4']]);
        foreach (['n1', 'n2', 'n3', 'n4'] as $n) {
            $this->assertGreaterThanOrEqual(0, (float) $baris[$n]);
            $this->assertLessThanOrEqual(1, (float) $baris[$n]);
        }
    }

    public function testSemuaKategoriTerpakaiDanSesuaiUrutanSkor(): void
    {
        $hasil = $this->jalankan();

        $rata = $this->pdo->query(
            'SELECT kategori, AVG(n1 + n2 + n3 + n4) FROM hasil_clustering WHERE proses_id = ' . (int) $hasil['proses_id'] . ' GROUP BY kategori'
        )->fetchAll(PDO::FETCH_KEY_PAIR);

        $this->assertCount(3, $rata);
        $this->assertLessThan((float) $rata['Sedang'], (float) $rata['Rendah']);
        $this->assertLessThan((float) $rata['Tinggi'], (float) $rata['Sedang']);
    }

    public function testDuaKaliJalanHasilSamaDanHanyaSatuAktif(): void
    {
        $pertama = $this->jalankan();
        $labelPertama = $this->labelAktif();
        $kedua = $this->jalankan();

        $this->assertSame($labelPertama, $this->labelAktif());
        $this->assertSame(1, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertSame((int) $kedua['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertNotSame($pertama['proses_id'], $kedua['proses_id']);
    }

    public function testDataKosongMenggagalkanProsesDanHasilAktifLamaTetap(): void
    {
        $lama = $this->jalankan();
        $labelLama = $this->labelAktif();
        $this->pdo->exec('DELETE FROM rekap_curas');

        $hasil = $this->jalankan();

        $this->assertSame('gagal', $hasil['status']);
        $this->assertNotSame('', $hasil['pesan']);
        $gagal = $this->pdo->query('SELECT status, is_aktif, pesan_error, selesai FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id'])->fetch();
        $this->assertSame('gagal', $gagal['status']);
        $this->assertSame(0, (int) $gagal['is_aktif']);
        $this->assertNotEmpty($gagal['pesan_error']);
        $this->assertNotNull($gagal['selesai']);
        $this->assertSame((int) $lama['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertSame($labelLama, $this->labelAktif());
        $this->assertSame(0, (int) $this->nilai('SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = ' . (int) $hasil['proses_id']));
    }

    public function testDataTidakLengkapDitolakDenganPesanTahun(): void
    {
        $this->pdo->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 5 AND tahun = 2026');

        $hasil = $this->jalankan();

        $this->assertSame('gagal', $hasil['status']);
        $this->assertStringContainsString('2026', $hasil['pesan']);
        $this->assertSame(0, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering WHERE is_aktif = 1'));
    }

    public function testKegagalanDiTengahPenyimpananDibatalkanSemua(): void
    {
        $lama = $this->jalankan();
        $labelLama = $this->labelAktif();
        $this->pdo->exec(
            "CREATE TRIGGER tolak_hasil BEFORE INSERT ON hasil_clustering
             FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'gagal uji'"
        );

        try {
            $hasil = $this->jalankan();
        } finally {
            $this->pdo->exec('DROP TRIGGER tolak_hasil');
        }

        $this->assertSame('gagal', $hasil['status']);
        $this->assertStringContainsString('gagal uji', $hasil['pesan']);
        $this->assertSame((int) $lama['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertSame($labelLama, $this->labelAktif());
        $this->assertSame(0, (int) $this->nilai("SELECT COUNT(*) FROM proses_clustering WHERE status = 'berhasil' AND id <> " . (int) $lama['proses_id']));
        $this->assertSame(1, (int) $this->nilai("SELECT COUNT(*) FROM proses_clustering WHERE status = 'gagal'"));
        $this->assertFalse($this->pdo->inTransaction());
    }

    private function itemPrasyarat(): array
    {
        return ClusteringPipeline::daftarPrasyarat(ClusteringPipeline::ambilData($this->pdo));
    }

    public function testDaftarPrasyaratSeedEmpatItem(): void
    {
        $item = $this->itemPrasyarat();

        $this->assertSame(
            ['Data kasus 41 kelurahan lengkap', 'Tahun 2023 sampai 2026 terisi', 'Jumlah bulan data 2026 valid (10 bulan)', 'Batas wilayah 0 dari 41 tersedia'],
            array_column($item, 'teks')
        );
        $this->assertSame(['ok', 'ok', 'ok', 'peringatan'], array_column($item, 'status'));
    }

    public function testDaftarPrasyaratBatasWilayahLengkapMenjadiOk(): void
    {
        $this->pdo->exec("UPDATE kelurahan SET geometry_json = '{}'");

        $this->assertSame('ok', $this->itemPrasyarat()[3]['status']);
        $this->assertSame('Batas wilayah 41 dari 41 tersedia', $this->itemPrasyarat()[3]['teks']);
    }

    public function testDaftarPrasyaratKelurahanTanpaTahunDitandai(): void
    {
        $this->pdo->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 5 AND tahun IN (2024, 2026)');

        $item = $this->itemPrasyarat();

        $this->assertSame('galat', $item[0]['status']);
        $this->assertStringContainsString('Kelurahan Contoh 05 (2024, 2026)', $item[0]['teks']);
        $this->assertSame(['ok', 'ok'], [$item[1]['status'], $item[2]['status']]);
    }

    public function testDaftarPrasyaratTahunTanpaDataSamaSekali(): void
    {
        $this->pdo->exec('DELETE FROM rekap_curas WHERE tahun = 2026');

        $item = $this->itemPrasyarat();

        $this->assertSame('galat', $item[1]['status']);
        $this->assertStringContainsString('2026', $item[1]['teks']);
        $this->assertSame('galat', $item[2]['status']);
    }

    public function testSiapBilaTidakAdaItemGalatDanSamaDenganPeriksaData(): void
    {
        $data = ClusteringPipeline::ambilData($this->pdo);
        $this->assertSame([], ClusteringPipeline::periksaData($data)['galat']);
        $this->assertNotContains('galat', array_column(ClusteringPipeline::daftarPrasyarat($data), 'status'));

        $this->pdo->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 5 AND tahun = 2026');
        $data = ClusteringPipeline::ambilData($this->pdo);
        $this->assertNotSame([], ClusteringPipeline::periksaData($data)['galat']);
        $this->assertContains('galat', array_column(ClusteringPipeline::daftarPrasyarat($data), 'status'));
    }

    public function testDaftarPrasyaratBulanBervariasi(): void
    {
        $this->pdo->exec('UPDATE rekap_curas SET bulan_data = 8 WHERE kelurahan_id = 1 AND tahun = 2026');

        $this->assertSame('Jumlah bulan data 2026 valid (8 sampai 10 bulan)', $this->itemPrasyarat()[2]['teks']);
    }

    public function testBerhasilMencatatLangkahLimaDanTidakAdaBerjalanTersisa(): void
    {
        $hasil = $this->jalankan();

        $this->assertSame(5, (int) $this->nilai('SELECT langkah FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id']));
        $this->assertSame(0, (int) $this->nilai("SELECT COUNT(*) FROM proses_clustering WHERE status = 'berjalan'"));
        $this->assertSame(1, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering'));
    }

    public function testGagalValidasiBerhentiDiLangkahSatu(): void
    {
        $this->pdo->exec('DELETE FROM rekap_curas');

        $hasil = $this->jalankan();

        $this->assertSame(1, (int) $this->nilai('SELECT langkah FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id']));
    }

    public function testHitungMelaporkanLangkahDuaSampaiEmpat(): void
    {
        $dilapor = [];
        ClusteringPipeline::hitung(ClusteringPipeline::ambilData($this->pdo), 42, 3, function (int $langkah) use (&$dilapor) {
            $dilapor[] = $langkah;
        });

        $this->assertSame([2, 3, 4], $dilapor);
    }

    public function testBaruSampaiLangkahLimaBilaPenyimpananGagal(): void
    {
        $this->pdo->exec(
            "CREATE TRIGGER tolak_hasil BEFORE INSERT ON hasil_clustering
             FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'gagal uji'"
        );

        try {
            $hasil = $this->jalankan();
        } finally {
            $this->pdo->exec('DROP TRIGGER tolak_hasil');
        }

        $baris = $this->pdo->query('SELECT status, langkah FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id'])->fetch();
        $this->assertSame(['gagal', 5], [$baris['status'], (int) $baris['langkah']]);
    }

    public function testProsesLainSedangBerjalanDitolak(): void
    {
        $lama = $this->jalankan();
        $penahan = Database::buka(self::$cfg);
        $penahan->query("SELECT GET_LOCK('curas_proses', 0)")->fetchColumn();

        $hasil = $this->jalankan();

        $this->assertSame('sibuk', $hasil['status']);
        $this->assertSame(1, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering'));
        $this->assertSame((int) $lama['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
    }

    public function testKunciDilepasSetelahSelesai(): void
    {
        $this->jalankan();
        $lain = Database::buka(self::$cfg);

        $this->assertSame(1, (int) $lain->query("SELECT GET_LOCK('curas_proses', 0)")->fetchColumn());
    }

    public function testBarisBerjalanYangMacetDitandaiGagal(): void
    {
        $this->pdo->exec(
            "INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, is_aktif, mulai) VALUES ({$this->adminId}, 3, 42, 'berjalan', 3, 0, '2026-01-01 00:00:00')"
        );
        $macet = (int) $this->pdo->lastInsertId();

        $hasil = $this->jalankan();

        $this->assertSame('berhasil', $hasil['status']);
        $baris = $this->pdo->query("SELECT status, pesan_error, selesai FROM proses_clustering WHERE id = $macet")->fetch();
        $this->assertSame('gagal', $baris['status']);
        $this->assertStringContainsString('terhenti', $baris['pesan_error']);
        $this->assertNotNull($baris['selesai']);
    }
}
