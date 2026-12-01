<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class ValidasiRekapTest extends TestCase
{
    private const SAH = ['tahun' => '2026', 'jumlah_kasus' => '3', 'bulan_data' => '10'];

    private function periksa(array $isian): array
    {
        return ValidasiRekap::periksa($isian + self::SAH, 2026);
    }

    public static function isianSah(): array
    {
        return [
            'tahun berjalan belum penuh' => [[]],
            'tahun berjalan satu bulan' => [['bulan_data' => '1']],
            'tahun berjalan penuh' => [['bulan_data' => '12']],
            'tahun awal' => [['tahun' => '2023', 'bulan_data' => '12']],
            'nol kasus' => [['jumlah_kasus' => '0']],
            'kasus terbesar' => [['jumlah_kasus' => '100000']],
        ];
    }

    #[DataProvider('isianSah')]
    public function testIsianSah(array $isian): void
    {
        $this->assertSame([], $this->periksa($isian));
    }

    public static function isianSalah(): array
    {
        $rentang = 'Tahun harus antara 2023 dan 2026';
        $bulat = 'Jumlah kasus harus bilangan bulat';
        $negatif = 'Jumlah kasus tidak boleh negatif';
        $bulan = 'Bulan data harus antara 1 dan 12';

        return [
            ['tahun', '', 'Tahun wajib diisi'],
            ['tahun', 'dua ribu', 'Tahun harus berupa angka'],
            ['tahun', '2025.5', 'Tahun harus berupa angka'],
            ['tahun', '2022', $rentang],
            ['tahun', '2027', $rentang],
            ['jumlah_kasus', '', 'Jumlah kasus wajib diisi'],
            ['jumlah_kasus', '-2', $negatif],
            ['jumlah_kasus', '-0', $negatif],
            ['jumlah_kasus', '-1,5', $negatif],
            ['jumlah_kasus', '1.5', $bulat],
            ['jumlah_kasus', '1,5', $bulat],
            ['jumlah_kasus', '1e3', $bulat],
            ['jumlah_kasus', 'tiga', $bulat],
            ['jumlah_kasus', "3\n", $bulat],
            ['jumlah_kasus', '100001', 'Jumlah kasus maksimal 100000'],
            ['jumlah_kasus', str_repeat('9', 30), 'Jumlah kasus maksimal 100000'],
            ['bulan_data', '', 'Jumlah bulan data wajib diisi'],
            ['bulan_data', '0', $bulan],
            ['bulan_data', '13', $bulan],
            ['bulan_data', '-1', $bulan],
            ['bulan_data', '1.5', $bulan],
        ];
    }

    #[DataProvider('isianSalah')]
    public function testIsianSalah(string $isian, string $nilai, string $pesan): void
    {
        $this->assertSame([$isian => $pesan], $this->periksa([$isian => $nilai]));
    }

    public function testTahunPenuhWajibDuaBelasBulan(): void
    {
        $this->assertSame(['bulan_data' => 'Tahun penuh wajib 12 bulan data'], $this->periksa(['tahun' => '2025', 'bulan_data' => '11']));
        $this->assertSame([], $this->periksa(['tahun' => '2025', 'bulan_data' => '12']));
    }

    public function testBatasTahunMengikutiTahunBerjalan(): void
    {
        $this->assertSame([], ValidasiRekap::periksa(['tahun' => '2027'] + self::SAH, 2027));
        $this->assertArrayHasKey('bulan_data', ValidasiRekap::periksa(self::SAH, 2027));
    }

    public function testSemuaGalatDilaporkanSekaligus(): void
    {
        $galat = ValidasiRekap::periksa(['tahun' => '', 'jumlah_kasus' => '-1', 'bulan_data' => '20'], 2026);

        $this->assertSame(['tahun', 'jumlah_kasus', 'bulan_data'], array_keys($galat));
    }
}
