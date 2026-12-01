<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class ImporCsvRekapTest extends TestCase
{
    private const KEPALA = "kode_kelurahan,tahun,jumlah_kasus,bulan_data\n";
    private const WILAYAH = [
        '9171.01' => ['id' => 1, 'kode' => '9171.01', 'nama' => 'Remu'],
        '9171.02' => ['id' => 2, 'kode' => '9171.02', 'nama' => 'Klasaman'],
    ];

    private function periksa(string $isi, array $rekap = []): array
    {
        return ImporCsvRekap::periksa(ImporCsvRekap::baca(self::KEPALA . $isi), self::WILAYAH, $rekap, 2026);
    }

    public function testBarisDibacaBesertaNomornya(): void
    {
        $baris = ImporCsvRekap::baca(self::KEPALA . "9171.01,2026,3,10\n\n 9171.02 , 2025 ,0,12\n");

        $this->assertSame(
            ['baris' => 2, 'kode_kelurahan' => '9171.01', 'tahun' => '2026', 'jumlah_kasus' => '3', 'bulan_data' => '10'],
            $baris[0]
        );
        $this->assertSame([4, '9171.02', '2025'], [$baris[1]['baris'], $baris[1]['kode_kelurahan'], $baris[1]['tahun']]);
        $this->assertCount(2, $baris);
    }

    public static function bentukBerkas(): array
    {
        return [
            'titik koma' => ["kode_kelurahan;tahun;jumlah_kasus;bulan_data\r\n9171.01;2026;3;10\r\n"],
            'bom dan huruf besar' => ["\xEF\xBB\xBFKODE_KELURAHAN,Tahun,Jumlah_Kasus,BULAN_DATA\n9171.01,2026,3,10"],
            'urutan kolom lain dan kolom tambahan' => ["bulan_data,catatan,jumlah_kasus,tahun,kode_kelurahan\n10,rahasia,3,2026,9171.01\n"],
            'tanda kutip' => ["\"kode_kelurahan\",\"tahun\",\"jumlah_kasus\",\"bulan_data\"\n\"9171.01\",\"2026\",\"3\",\"10\"\n"],
        ];
    }

    #[DataProvider('bentukBerkas')]
    public function testBentukCsvYangUmumDiterima(string $isi): void
    {
        $this->assertSame(
            [['baris' => 2, 'kode_kelurahan' => '9171.01', 'tahun' => '2026', 'jumlah_kasus' => '3', 'bulan_data' => '10']],
            ImporCsvRekap::baca($isi)
        );
    }

    public static function berkasDitolak(): array
    {
        $wajib = ' Baris pertama harus berisi: kode_kelurahan,tahun,jumlah_kasus,bulan_data.';

        return [
            'kosong' => ['', 'Kolom wajib tidak ada: kode_kelurahan, tahun, jumlah_kasus, bulan_data.' . $wajib],
            'tanpa judul kolom' => ["9171.01,2026,3,10\n", 'Kolom wajib tidak ada: kode_kelurahan, tahun, jumlah_kasus, bulan_data.' . $wajib],
            'satu kolom hilang' => ["kode_kelurahan,tahun,jumlah_kasus\n1,2,3\n", 'Kolom wajib tidak ada: bulan_data.' . $wajib],
            'tanpa data' => [self::KEPALA . "\n\n", 'Berkas tidak berisi baris data.'],
            'terlalu banyak' => [self::KEPALA . str_repeat("9171.01,2026,1,10\n", 2001), 'Berkas berisi lebih dari 2000 baris data.'],
        ];
    }

    #[DataProvider('berkasDitolak')]
    public function testBerkasDitolak(string $isi, string $pesan): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($pesan);

        ImporCsvRekap::baca($isi);
    }

    public function testBarisValidMendapatWilayah(): void
    {
        [$baris] = $this->periksa("9171.02,2026,3,10\n");

        $this->assertSame([], $baris['galat']);
        $this->assertSame([2, 'Klasaman', null], [$baris['kelurahan_id'], $baris['nama'], $baris['lama']]);
    }

    public function testBarisYangMenggantiDataLamaDiberiTahu(): void
    {
        [$baris] = $this->periksa("9171.01,2026,3,10\n", [1 => [2026 => ['jumlah_kasus' => 5, 'bulan_data' => 9]]]);

        $this->assertSame(['jumlah_kasus' => 5, 'bulan_data' => 9], $baris['lama']);
    }

    public static function barisSalah(): array
    {
        return [
            ['9999,2026,3,10', ['Kode kelurahan tidak ditemukan']],
            [',2026,3,10', ['Kode kelurahan wajib diisi']],
            ['9171.01,2026,-1,10', ['Jumlah kasus tidak boleh negatif']],
            ['9171.01,2026,1.5,10', ['Jumlah kasus harus bilangan bulat']],
            ['9171.01,2022,1,12', ['Tahun harus antara 2023 dan 2026']],
            ['9171.01,2025,1,10', ['Tahun penuh wajib 12 bulan data']],
            ['9171.01,2026,1,13', ['Bulan data harus antara 1 dan 12']],
            ['9171.01,2026', ['Jumlah kasus wajib diisi', 'Jumlah bulan data wajib diisi']],
            ['x,,-1,', ['Kode kelurahan tidak ditemukan', 'Tahun wajib diisi', 'Jumlah kasus tidak boleh negatif', 'Jumlah bulan data wajib diisi']],
        ];
    }

    #[DataProvider('barisSalah')]
    public function testGalatPerBaris(string $isi, array $galat): void
    {
        $this->assertSame($galat, $this->periksa("$isi\n")[0]['galat']);
    }

    public function testBarisKembarSetelahYangPertamaDitolak(): void
    {
        $hasil = $this->periksa("9171.01,2026,3,10\n9171.02,2026,1,10\n9171.01,02026,4,10\n");

        $this->assertSame([[], [], ['Sama dengan baris 2']], array_column($hasil, 'galat'));
    }

    public function testBarisSalahTidakMenghalangiPenggantinya(): void
    {
        $hasil = $this->periksa("9171.01,2026,-3,10\n9171.01,2026,3,10\n");

        $this->assertSame([], $hasil[1]['galat']);
    }
}
