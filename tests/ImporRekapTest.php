<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class ImporRekapTest extends TestCase
{
    use AdminUji;

    private const KEPALA = "kode_kelurahan,tahun,jumlah_kasus,bulan_data\n";

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function formulir(): string
    {
        return $this->token($this->ambil('/admin/kasus/impor', $this->sesi)[1]);
    }

    private function unggah(string $isi, string $namaBerkas = 'rekap.csv'): array
    {
        return $this->kirimBerkas($this->url . '/admin/kasus/impor', ['_token' => $this->formulir()], 'csv', $namaBerkas, $isi, $this->sesi);
    }

    private function sidik(string $html): string
    {
        return $this->parse($html)->query("//input[@name='sidik']")->item(0)->getAttribute('value');
    }

    private function simpan(string $sidik): array
    {
        return $this->kirim('/admin/kasus/impor/simpan', ['_token' => $this->formulir(), 'sidik' => $sidik], $this->sesi);
    }

    // formulir() membuka halaman unggah yang membuang pratinjau, jadi token diambil lebih dulu
    private function unggahLaluSimpan(string $isi): array
    {
        $token = $this->formulir();
        $pratinjau = $this->kirimBerkas($this->url . '/admin/kasus/impor', ['_token' => $token], 'csv', 'rekap.csv', $isi, $this->sesi)[1];

        return $this->kirim('/admin/kasus/impor/simpan', ['_token' => $token, 'sidik' => $this->sidik($pratinjau)], $this->sesi);
    }

    private function rekap(int $kelurahan, int $tahun): ?array
    {
        $query = $this->db()->prepare('SELECT jumlah_kasus, bulan_data FROM rekap_curas WHERE kelurahan_id = ? AND tahun = ?');
        $query->execute([$kelurahan, $tahun]);

        return $query->fetch(PDO::FETCH_NUM) ?: null;
    }

    private function jumlahRekap(): int
    {
        return $this->db()->query('SELECT COUNT(*) FROM rekap_curas')->fetchColumn();
    }

    private function kolom(DOMXPath $dom, int $nomor): array
    {
        return array_map(fn ($sel) => trim(preg_replace('/\s+/', ' ', $sel->textContent)),
            iterator_to_array($dom->query("//table//tbody/tr/td[$nomor]")));
    }

    public function testTombolImporDiDataKasus(): void
    {
        $dom = $this->parse($this->ambil('/admin/kasus', $this->sesi)[1]);

        $this->assertSame('Impor CSV', $this->teks($dom, "//div[@class='kepala-halaman']//a[@href='/admin/kasus/impor']"));
        $this->assertSame('Tambah data', $this->teks($dom, "//div[@class='kepala-halaman']//button"));
    }

    public function testHalamanUnggah(): void
    {
        [$status, $isi] = $this->ambil('/admin/kasus/impor', $this->sesi);
        $dom = $this->parse($isi);

        $this->assertSame(200, $status);
        $this->assertSame('Impor CSV Rekap', $this->teks($dom, '//h1'));
        $this->assertSame('/admin/kasus', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
        $this->assertSame(1, $this->jumlah($dom, "//form[@enctype='multipart/form-data'][@data-unggah]//input[@type='file'][@name='csv']"));
        $this->assertStringContainsString('kode_kelurahan,tahun,jumlah_kasus,bulan_data', $isi);
    }

    public function testPratinjauMenandaiTiapBarisTanpaMenyimpan(): void
    {
        [$status, $isi] = $this->unggah(file_get_contents(__DIR__ . '/../database/contoh-rekap.csv'));
        $dom = $this->parse($isi);

        $this->assertSame(200, $status);
        $this->assertSame('4 baris valid, 4 baris bermasalah', $this->teks($dom, "//div[contains(@class,'alert')]//b"));
        $this->assertSame(['2', '3', '4', '5', '6', '7', '8', '9'], $this->kolom($dom, 1));
        $keterangan = $this->kolom($dom, 7);
        $this->assertSame('Mengganti data lama: 3 kasus, 12 bulan', $keterangan[0]);
        $this->assertSame('Kode kelurahan tidak ditemukan', $keterangan[4]);
        $this->assertSame('Jumlah kasus tidak boleh negatif', $keterangan[5]);
        $this->assertSame('Tahun penuh wajib 12 bulan data', $keterangan[6]);
        $this->assertSame('Sama dengan baris 5', $keterangan[7]);
        $this->assertSame(4, $this->jumlah($dom, "//table//tr[@class='bermasalah']"));
        $this->assertSame('Simpan 4 baris valid', $this->teks($dom, "//form[@action='/admin/kasus/impor/simpan']//button"));
        $this->assertSame(164, $this->jumlahRekap());
    }

    public function testHanyaBarisValidYangDisimpan(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 1 AND tahun = 2024');

        $respons = $this->unggahLaluSimpan(self::KEPALA . "9171.01,2024,7,12\n9171.01,2026,6,11\n9171.02,2026,-1,10\n9999,2026,1,10\n");

        $this->assertDialihkan('/admin/kasus', $respons);
        $this->assertSame([7, 12], $this->rekap(1, 2024));
        $this->assertSame([6, 11], $this->rekap(1, 2026));
        $this->assertSame([0, 10], $this->rekap(2, 2026));
        $this->assertSame(164, $this->jumlahRekap());
        $dom = $this->parse($this->ambil('/admin/kasus', $this->sesi)[1]);
        $this->assertSame('Impor selesai', $this->teks($dom, "//div[@class='toast']//b"));
        $this->assertSame('2 baris disimpan, 2 baris dilewati.', $this->teks($dom, "//div[@class='toast-isi']/span"));
    }

    public function testPratinjauHanyaBisaDisimpanSekali(): void
    {
        $token = $this->formulir();
        $pratinjau = $this->kirimBerkas($this->url . '/admin/kasus/impor', ['_token' => $token], 'csv', 'a.csv', self::KEPALA . "9171.01,2026,5,10\n", $this->sesi)[1];
        $data = ['_token' => $token, 'sidik' => $this->sidik($pratinjau)];
        $this->kirim('/admin/kasus/impor/simpan', $data, $this->sesi);
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 1 AND tahun = 2026');

        [$status, $isi] = $this->kirim('/admin/kasus/impor/simpan', $data, $this->sesi);

        $this->assertSame(422, $status);
        $this->assertSame('Pratinjau sudah tidak berlaku. Unggah ulang berkasnya.', $this->teks($this->parse($isi), "//div[contains(@class,'alert-galat')]//span"));
        $this->assertNull($this->rekap(1, 2026));
    }

    public function testSidikPratinjauLamaDitolak(): void
    {
        $token = $this->formulir();
        $kirim = fn (string $baris) => $this->kirimBerkas($this->url . '/admin/kasus/impor', ['_token' => $token], 'csv', 'a.csv', self::KEPALA . $baris, $this->sesi)[1];
        $lama = $this->sidik($kirim("9171.01,2026,5,10\n"));
        $kirim("9171.01,2026,8,10\n");

        $respons = $this->kirim('/admin/kasus/impor/simpan', ['_token' => $token, 'sidik' => $lama], $this->sesi);

        $this->assertSame(422, $respons[0]);
        $this->assertSame([0, 10], $this->rekap(1, 2026));
    }

    public function testSimpanTanpaPratinjauDitolak(): void
    {
        $this->assertSame(422, $this->simpan('')[0]);
        $this->assertSame(164, $this->jumlahRekap());
    }

    public function testTidakAdaBarisValid(): void
    {
        $dom = $this->parse($this->unggah(self::KEPALA . "9999,2026,1,10\n")[1]);

        $this->assertSame('0 baris valid, 1 baris bermasalah', $this->teks($dom, "//div[contains(@class,'alert')]//b"));
        $this->assertSame(1, $this->jumlah($dom, "//form[@action='/admin/kasus/impor/simpan']//button[@disabled]"));
    }

    public function testIsiBerkasDiEscapeDanKolomLainTidakDitampilkan(): void
    {
        $isi = "kode_kelurahan,tahun,jumlah_kasus,bulan_data,nama_korban\n\"<b>x\",2026,1,10,Budi Rahasia\n";

        [, $html] = $this->unggah($isi);

        $this->assertStringNotContainsString('<b>x', $html);
        $this->assertStringNotContainsString('Budi Rahasia', $html);
        $berkasSesi = (session_save_path() ?: sys_get_temp_dir()) . '/sess_' . explode('=', $this->sesi)[1];
        $this->assertStringNotContainsString('Budi Rahasia', file_get_contents($berkasSesi));
    }

    public static function berkasDitolak(): array
    {
        return [
            'ekstensi lain' => [self::KEPALA, 'rekap.xlsx', 'Berkas harus berekstensi .csv.'],
            'isi biner' => ["PK\x03\x04" . str_repeat("\0", 64), 'rekap.csv', 'Isi berkas bukan teks CSV.'],
            'kolom kurang' => ["kode_kelurahan,tahun\n1,2\n", 'rekap.csv', 'Kolom wajib tidak ada: jumlah_kasus, bulan_data. Baris pertama harus berisi: kode_kelurahan,tahun,jumlah_kasus,bulan_data.'],
            'terlalu besar' => [self::KEPALA . str_repeat(' ', 1024 * 1024), 'rekap.csv', 'Ukuran berkas melebihi 1 MB.'],
        ];
    }

    #[DataProvider('berkasDitolak')]
    public function testBerkasTidakValidDitolak(string $isi, string $namaBerkas, string $pesan): void
    {
        [$status, $html] = $this->unggah($isi, $namaBerkas);
        $dom = $this->parse($html);

        $this->assertSame(422, $status);
        $this->assertSame('Impor ditolak', $this->teks($dom, "//div[contains(@class,'alert-galat')]//b"));
        $this->assertSame($pesan, $this->teks($dom, "//div[contains(@class,'alert-galat')]//span"));
        $this->assertSame(0, $this->jumlah($dom, '//table[.//tbody/tr/td[7]]'));
    }

    public function testWajibLoginDanToken(): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil('/admin/kasus/impor'));
        $this->assertSame(403, $this->kirim('/admin/kasus/impor/simpan', ['sidik' => 'x'], $this->sesi)[0]);
        $this->assertSame(404, $this->ambil('/admin/kasus/impor/simpan', $this->sesi)[0]);
    }
}
