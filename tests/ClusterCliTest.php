<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';
require_once __DIR__ . '/../app/bootstrap.php';

class ClusterCliTest extends TestCase
{
    private static array $cfg;

    public static function setUpBeforeClass(): void
    {
        self::$cfg = config();
        self::$cfg['DB_NAME'] .= '_test';
        resetDatabase(self::$cfg);
    }

    public static function tearDownAfterClass(): void
    {
        Database::buka(self::$cfg, false)->exec('DROP DATABASE `' . self::$cfg['DB_NAME'] . '`');
    }

    // hasil: [kode keluar, keluaran gabungan stdout dan stderr]
    private function cluster(array $argumen): array
    {
        $proses = proc_open(
            [PHP_BINARY, __DIR__ . '/../bin/cluster.php', ...$argumen],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipa,
            null,
            array_merge(getenv(), ['DB_NAME' => self::$cfg['DB_NAME']])
        );
        $keluaran = stream_get_contents($pipa[1]) . stream_get_contents($pipa[2]);
        fclose($pipa[1]);
        fclose($pipa[2]);

        return [proc_close($proses), $keluaran];
    }

    public function testSampelDuaKaliJalanIdentik(): void
    {
        [$kode1, $a] = $this->cluster(['--sampel', '--k=3', '--seed=42']);
        [$kode2, $b] = $this->cluster(['--sampel', '--k=3', '--seed=42']);

        $this->assertSame(0, $kode1);
        $this->assertSame(0, $kode2);
        $this->assertSame($a, $b);
        $this->assertNotSame('', $a);
    }

    public function testSampelSesuaiPerhitunganTanganProposal(): void
    {
        [, $keluaran] = $this->cluster(['--sampel']);

        // kategori akhir pada teks proposal setelah Tabel 3.8
        $this->assertMatchesRegularExpression('/Kelurahan A\b.*\bTinggi\b/', $keluaran);
        $this->assertMatchesRegularExpression('/Kelurahan B\b.*\bTinggi\b/', $keluaran);
        $this->assertMatchesRegularExpression('/Kelurahan C\b.*\bRendah\b/', $keluaran);
        $this->assertMatchesRegularExpression('/Kelurahan D\b.*\bRendah\b/', $keluaran);
        $this->assertMatchesRegularExpression('/Kelurahan E\b.*\bSedang\b/', $keluaran);

        // normalisasi Tabel 3.4 pada baris Kelurahan B
        $this->assertMatchesRegularExpression('/Kelurahan B\s.*0\.7500\s+1\.0000\s+0\.6667\s+0\.6667/', $keluaran);

        // centroid Tabel 3.8: cluster 1 (C, D), cluster 2 (A, B), cluster 3 (E)
        $this->assertMatchesRegularExpression('/Rendah\s+2\s+0\.1250\s+0\.0000\s+0\.1667\s+0\.1667/', $keluaran);
        $this->assertMatchesRegularExpression('/Tinggi\s+2\s+0\.8750\s+1\.0000\s+0\.8333\s+0\.8333/', $keluaran);
        $this->assertMatchesRegularExpression('/Sedang\s+1\s+0\.5000\s+0\.5000\s+0\.3333\s+0\.6667/', $keluaran);
        $this->assertStringContainsString('Iterasi', $keluaran);
    }

    public function testDatabaseDuaKaliJalanIdentikDanSamaDenganPipeline(): void
    {
        $pdo = Database::buka(self::$cfg);
        $adminId = (int) $pdo->query('SELECT id FROM admin LIMIT 1')->fetchColumn();
        $hasil = ClusteringPipeline::jalankan($pdo, $adminId, 42);
        $silhouette = $pdo->query('SELECT silhouette FROM proses_clustering WHERE id = ' . (int) $hasil['proses_id'])->fetchColumn();

        [$kode1, $a] = $this->cluster(['--k=3', '--seed=42']);
        [$kode2, $b] = $this->cluster(['--k=3', '--seed=42']);

        $this->assertSame(0, $kode1);
        $this->assertSame($a, $b);
        $this->assertStringContainsString('Kelurahan  : 41', $a);
        $this->assertStringContainsString(sprintf('Silhouette keseluruhan : %.4f', $silhouette), $a);
    }

    public function testKDuaTanpaKategori(): void
    {
        [$kode, $keluaran] = $this->cluster(['--sampel', '--k=2']);

        $this->assertSame(0, $kode);
        $this->assertStringNotContainsString('Rendah', $keluaran);
    }

    public function testArgumenSalahDitolak(): void
    {
        foreach ([['--k=abc'], ['--k=7'], ['--k=0'], ['--seed=x'], ['--tidakada']] as $argumen) {
            [$kode, $keluaran] = $this->cluster($argumen);

            $this->assertSame(2, $kode, implode(' ', $argumen));
            $this->assertStringContainsString('Pemakaian', $keluaran);
        }
    }

    public function testKSatuDitolakKarenaSilhouette(): void
    {
        [$kode, $keluaran] = $this->cluster(['--sampel', '--k=1']);

        $this->assertSame(1, $kode);
        $this->assertStringContainsString('Silhouette', $keluaran);
    }

    public function testDataKosongGagalDenganPesan(): void
    {
        Database::buka(self::$cfg)->exec('DELETE FROM rekap_curas');

        try {
            [$kode, $keluaran] = $this->cluster([]);
        } finally {
            resetDatabase(self::$cfg);
        }

        $this->assertSame(1, $kode);
        $this->assertStringContainsString('2026', $keluaran);
    }
}
