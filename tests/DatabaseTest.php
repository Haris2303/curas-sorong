<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';

class DatabaseTest extends TestCase
{
    private static PDO $pdo;
    private static array $cfg;

    public static function setUpBeforeClass(): void
    {
        // database terpisah agar data pengembangan tidak terhapus
        self::$cfg = config();
        self::$cfg['DB_NAME'] .= '_test';
        self::$pdo = resetDatabase(self::$cfg);
    }

    public static function tearDownAfterClass(): void
    {
        self::$pdo->exec('DROP DATABASE `' . self::$cfg['DB_NAME'] . '`');
    }

    private function ambil(string $sql): array
    {
        return self::$pdo->query($sql)->fetchAll(PDO::FETCH_NUM);
    }

    private function nilai(string $sql): int
    {
        return (int) $this->ambil($sql)[0][0];
    }

    public function testSatuAdminDenganSandiSementara(): void
    {
        $admin = $this->ambil('SELECT username, password_hash FROM admin');

        $this->assertCount(1, $admin);
        $this->assertSame('admin', $admin[0][0]);
        $this->assertTrue(password_verify('Sementara#2026', $admin[0][1]));
    }

    public function testEmpatPuluhSatuKelurahanDiSepuluhDistrik(): void
    {
        $nama = array_column($this->ambil('SELECT nama FROM kelurahan ORDER BY kode'), 0);
        $harapan = array_map(fn ($i) => sprintf('Kelurahan Contoh %02d', $i), range(1, 41));

        $this->assertSame($harapan, $nama);
        $this->assertSame(10, $this->nilai('SELECT COUNT(DISTINCT distrik) FROM kelurahan'));
        $this->assertSame(0, $this->nilai('SELECT COUNT(*) FROM kelurahan WHERE geometry_json IS NOT NULL'));
    }

    public function testTotalKasusPerTahun(): void
    {
        $total = $this->ambil('SELECT tahun, SUM(jumlah_kasus) FROM rekap_curas GROUP BY tahun ORDER BY tahun');

        $this->assertEquals([[2023, 40], [2024, 37], [2025, 31], [2026, 21]], $total);
    }

    public function testSetiapKelurahanPunyaRekapEmpatTahun(): void
    {
        $lengkap = $this->ambil(
            'SELECT kelurahan_id FROM rekap_curas WHERE tahun BETWEEN 2023 AND 2026
             GROUP BY kelurahan_id HAVING COUNT(*) = 4'
        );

        $this->assertCount(41, $lengkap);
        $this->assertSame(164, $this->nilai('SELECT COUNT(*) FROM rekap_curas'));
    }

    public function testBulanData(): void
    {
        $this->assertSame(0, $this->nilai('SELECT COUNT(*) FROM rekap_curas WHERE tahun = 2026 AND bulan_data <> 10'));
        $this->assertSame(0, $this->nilai('SELECT COUNT(*) FROM rekap_curas WHERE tahun < 2026 AND bulan_data <> 12'));
    }

    public function testBulanDataDiLuarRentangDitolak(): void
    {
        $this->expectException(PDOException::class);
        self::$pdo->exec('INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES (1, 2022, 0, 13)');
    }

    public function testRekapGandaDitolak(): void
    {
        $this->expectException(PDOException::class);
        self::$pdo->exec('INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus) VALUES (1, 2023, 0)');
    }

    public function testResetUlangMengembalikanDataAwal(): void
    {
        self::$pdo->exec('DELETE FROM kelurahan WHERE id = 1');
        $this->assertSame(160, $this->nilai('SELECT COUNT(*) FROM rekap_curas'));

        self::$pdo = resetDatabase(self::$cfg);

        $this->assertSame(41, $this->nilai('SELECT COUNT(*) FROM kelurahan'));
        $this->assertSame(164, $this->nilai('SELECT COUNT(*) FROM rekap_curas'));
    }
}
