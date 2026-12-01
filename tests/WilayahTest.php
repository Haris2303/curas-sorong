<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class WilayahTest extends TestCase
{
    use AdminUji;

    private const BARU = ['kode' => '9171.42', 'nama' => 'Kelurahan Contoh 42', 'distrik' => 'Distrik Contoh A'];

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function daftar(array $kueri = []): DOMXPath
    {
        [$status, $isi] = $this->ambil('/admin/wilayah' . ($kueri ? '?' . http_build_query($kueri) : ''), $this->sesi);
        $this->assertSame(200, $status);

        return $this->parse($isi);
    }

    private function post(string $path, array $data): array
    {
        $token = $this->token($this->ambil('/admin/wilayah', $this->sesi)[1]);

        return $this->kirim($path, $data + ['_token' => $token], $this->sesi);
    }

    private function nama(DOMXPath $dom): array
    {
        $nama = [];
        foreach ($dom->query("//table//tbody/tr/td[1]") as $sel) {
            $nama[] = trim($sel->textContent);
        }

        return $nama;
    }

    private function nilai(string $sql, array $isian = []): mixed
    {
        $query = $this->db()->prepare($sql);
        $query->execute($isian);

        return $query->fetchColumn();
    }

    private function jumlahKelurahan(): int
    {
        return $this->nilai('SELECT COUNT(*) FROM kelurahan');
    }

    private function galat(DOMXPath $dom, string $dialog, string $isian): string
    {
        $input = "//dialog[@id='$dialog']//input[@name='$isian'][@aria-invalid='true']";
        if (!$this->jumlah($dom, $input)) {
            return '';
        }
        $id = $dom->query($input)->item(0)->getAttribute('aria-describedby');

        return $this->teks($dom, "//*[@id='$id']");
    }

    public function testHalamanSesuaiDesain(): void
    {
        $dom = $this->daftar();

        $this->assertSame('Data Wilayah', $this->teks($dom, '//h1'));
        $this->assertSame('41 kelurahan di 10 distrik Kota Sorong', $this->teks($dom, "//div[@class='kepala-teks']/p"));
        $this->assertSame('Tambah wilayah', $this->teks($dom, "//button[@data-dialog-buka='tambah']"));
        $this->assertSame('/admin/wilayah', $dom->query("//aside//a[@aria-current='page']")->item(0)->getAttribute('href'));
        $this->assertSame(1, $this->jumlah($dom, "//input[@name='q'][@placeholder='Cari kelurahan']"));
        $kepala = array_map(fn ($th) => trim($th->textContent), iterator_to_array($dom->query('//table//th')));
        $this->assertSame(['Kelurahan', 'Distrik', 'Kode', 'Geometri', 'Aksi'], $kepala);
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/wilayah.js']"));
    }

    public function testHalamanPertamaMemuatDelapanBaris(): void
    {
        $dom = $this->daftar();

        $this->assertCount(8, $this->nama($dom));
        $this->assertSame('Kelurahan Contoh 01', $this->nama($dom)[0]);
        $this->assertSame('Menampilkan 1–8 dari 41 kelurahan', $this->teks($dom, "//span[@class='pager-info']"));
        $this->assertSame(6, $this->jumlah($dom, "//nav[@class='pager-daftar']/a"));
        $this->assertSame('1', $this->teks($dom, "//nav[@class='pager-daftar']/a[@aria-current='page']"));
    }

    public function testHalamanTerakhirMemuatSisanya(): void
    {
        $dom = $this->daftar(['hal' => 6]);

        $this->assertSame(['Kelurahan Contoh 41'], $this->nama($dom));
        $this->assertSame('Menampilkan 41–41 dari 41 kelurahan', $this->teks($dom, "//span[@class='pager-info']"));
    }

    public static function nomorHalamanAneh(): array
    {
        return [['0', '1'], ['-3', '1'], ['abc', '1'], ['99', '6'], [['2'], '1']];
    }

    #[DataProvider('nomorHalamanAneh')]
    public function testNomorHalamanDiLuarBatasDibetulkan(string|array $hal, string $aktif): void
    {
        $dom = $this->daftar(['hal' => $hal]);

        $this->assertSame($aktif, $this->teks($dom, "//nav[@class='pager-daftar']/a[@aria-current='page']"));
    }

    public function testPencarianNamaDenganPager(): void
    {
        $dom = $this->daftar(['q' => 'contoh 1']);

        $this->assertSame('Menampilkan 1–8 dari 10 kelurahan', $this->teks($dom, "//span[@class='pager-info']"));
        $this->assertSame('contoh 1', $dom->query("//input[@name='q']")->item(0)->getAttribute('value'));
        $this->assertSame('/admin/wilayah?q=contoh+1&hal=2', $dom->query("//nav[@class='pager-daftar']/a[2]")->item(0)->getAttribute('href'));
        $this->assertSame(['Kelurahan Contoh 18', 'Kelurahan Contoh 19'], $this->nama($this->daftar(['q' => 'contoh 1', 'hal' => 2])));
    }

    public static function pencarianTanpaHasil(): array
    {
        return [['tidak ada'], ['%'], ['_'], ["' OR 1=1 -- "], ['"><b>x']];
    }

    #[DataProvider('pencarianTanpaHasil')]
    public function testPencarianTanpaHasil(string $cari): void
    {
        $dom = $this->daftar(['q' => $cari]);

        $this->assertSame(0, $this->jumlah($dom, '//table'));
        $this->assertSame('Tidak ada hasil', $this->teks($dom, "//div[@class='kosong']/b"));
        $this->assertSame(1, $this->jumlah($dom, "//div[@class='kosong']/a[@href='/admin/wilayah']"));
        $this->assertSame(trim($cari), $dom->query("//input[@name='q']")->item(0)->getAttribute('value'));
        $this->assertSame(0, $this->jumlah($dom, '//b[.="x"]'));
    }

    public function testBadgeDanPeringatanBatasWilayah(): void
    {
        $this->db()->exec("UPDATE kelurahan SET geometry_json = '{}' WHERE id = 1");
        $dom = $this->daftar();

        $this->assertSame('Lengkap', $this->teks($dom, '//table//tbody/tr[1]/td[4]'));
        $this->assertSame('Belum ada batas', $this->teks($dom, '//table//tbody/tr[2]/td[4]'));
        $this->assertSame('40 kelurahan belum memiliki batas wilayah', $this->teks($dom, "//div[@role='alert']//b"));
    }

    public function testTanpaPeringatanBilaSemuaBatasLengkap(): void
    {
        $this->db()->exec("UPDATE kelurahan SET geometry_json = '{}'");

        $this->assertSame(0, $this->jumlah($this->daftar(), "//div[@role='alert']"));
    }

    public function testTambahWilayah(): void
    {
        $respons = $this->post('/admin/wilayah', ['nama' => "  Kelurahan   Contoh 42 "] + self::BARU);

        $this->assertDialihkan('/admin/wilayah', $respons);
        $this->assertSame('Kelurahan Contoh 42', $this->nilai('SELECT nama FROM kelurahan WHERE kode = ?', ['9171.42']));
        $dom = $this->daftar();
        $this->assertSame('Data berhasil disimpan', $this->teks($dom, "//div[@class='toast']//b"));
        $this->assertSame('Kelurahan Contoh 42 telah ditambahkan.', $this->teks($dom, "//div[@class='toast-isi']/span"));
        $this->assertSame(0, $this->jumlah($this->daftar(), "//div[@class='toast']"));
    }

    public static function isianSalah(): array
    {
        return [
            'nama kosong' => ['nama', '   ', 'Nama kelurahan wajib diisi'],
            'distrik kosong' => ['distrik', '', 'Distrik wajib diisi'],
            'kode kosong' => ['kode', '', 'Kode wilayah wajib diisi'],
            'nama array' => ['nama', ['x'], 'Nama kelurahan wajib diisi'],
            'nama terlalu panjang' => ['nama', str_repeat('a', 101), 'Nama kelurahan maksimal 100 karakter'],
            'distrik terlalu panjang' => ['distrik', str_repeat('a', 101), 'Distrik maksimal 100 karakter'],
            'kode terlalu panjang' => ['kode', str_repeat('9', 21), 'Kode wilayah maksimal 20 karakter'],
            'kode kembar' => ['kode', '9171.01', 'Kode wilayah sudah dipakai'],
            'nama kembar di distrik sama' => ['nama', 'kelurahan contoh 01', 'Kelurahan ini sudah ada di distrik tersebut'],
        ];
    }

    #[DataProvider('isianSalah')]
    public function testTambahDenganIsianSalahDitolak(string $isian, string|array $nilai, string $pesan): void
    {
        [$status, $isi] = $this->post('/admin/wilayah', [$isian => $nilai] + self::BARU);
        $dom = $this->parse($isi);

        $this->assertSame(422, $status);
        $this->assertSame($pesan, $this->galat($dom, 'tambah', $isian));
        $this->assertSame(1, $this->jumlah($dom, "//dialog[@id='tambah']//input[@aria-invalid='true']"));
        $this->assertSame(41, $this->jumlahKelurahan());
    }

    public function testIsianYangDitolakTetapTerisiDanDiEscape(): void
    {
        [, $isi] = $this->post('/admin/wilayah', ['nama' => '"><b>x', 'kode' => ''] + self::BARU);

        $this->assertSame('"><b>x', $this->parse($isi)->query("//dialog[@id='tambah']//input[@name='nama']")->item(0)->getAttribute('value'));
        $this->assertStringNotContainsString('"><b>x', $isi);
    }

    public function testNamaSamaDiDistrikLainBoleh(): void
    {
        $respons = $this->post('/admin/wilayah', ['nama' => 'Kelurahan Contoh 01', 'distrik' => 'Distrik Baru'] + self::BARU);

        $this->assertDialihkan('/admin/wilayah', $respons);
        $this->assertSame(42, $this->jumlahKelurahan());
    }

    public function testNamaBerisiHtmlDiEscapeDiTabel(): void
    {
        $this->post('/admin/wilayah', ['nama' => '"><b>x'] + self::BARU);

        [, $isi] = $this->ambil('/admin/wilayah?q=' . urlencode('<b>'), $this->sesi);
        $dom = $this->parse($isi);

        $this->assertSame(['"><b>x'], $this->nama($dom));
        $this->assertSame('"><b>x', $dom->query("//button[@data-dialog-buka='ubah']")->item(0)->getAttribute('data-nama'));
        $this->assertStringNotContainsString('"><b>x', $isi);
    }

    public function testUbahWilayahKembaliKeHalamanSemula(): void
    {
        $respons = $this->post('/admin/wilayah/ubah', [
            'id' => '2', 'kode' => '9171.02', 'nama' => 'Remu', 'distrik' => 'Distrik Contoh A', 'q' => 'contoh 1', 'hal' => '2',
        ]);

        $this->assertDialihkan('/admin/wilayah?q=contoh+1&hal=2', $respons);
        $this->assertSame('Remu', $this->nilai('SELECT nama FROM kelurahan WHERE id = 2'));
        $this->assertSame('Perubahan disimpan', $this->teks($this->daftar(), "//div[@class='toast']//b"));
    }

    public function testUbahMemakaiKodeMilikWilayahLainDitolak(): void
    {
        [$status, $isi] = $this->post('/admin/wilayah/ubah', ['id' => '2', 'kode' => '9171.01', 'nama' => 'Remu', 'distrik' => 'A']);
        $dom = $this->parse($isi);

        $this->assertSame(422, $status);
        $this->assertSame('Kode wilayah sudah dipakai', $this->galat($dom, 'ubah', 'kode'));
        $this->assertSame('2', $dom->query("//dialog[@id='ubah']//input[@name='id']")->item(0)->getAttribute('value'));
        $this->assertSame('Kelurahan Contoh 02', $this->nilai('SELECT nama FROM kelurahan WHERE id = 2'));
    }

    public function testHapusWilayahBesertaDataKasusnya(): void
    {
        $this->assertSame(4, $this->nilai('SELECT COUNT(*) FROM rekap_curas WHERE kelurahan_id = 3'));

        $respons = $this->post('/admin/wilayah/hapus', ['id' => '3']);

        $this->assertDialihkan('/admin/wilayah', $respons);
        $this->assertSame(40, $this->jumlahKelurahan());
        $this->assertSame(0, $this->nilai('SELECT COUNT(*) FROM rekap_curas WHERE kelurahan_id = 3'));
        $this->assertSame('Wilayah dihapus', $this->teks($this->daftar(), "//div[@class='toast']//b"));
    }

    public function testDialogHapusMemakaiTombolBahaya(): void
    {
        $dom = $this->daftar();

        $this->assertSame('Hapus kelurahan ini?', $this->teks($dom, "//dialog[@id='hapus']//h2"));
        $this->assertSame('Hapus data', $this->teks($dom, "//dialog[@id='hapus']//button[contains(@class,'tombol-bahaya')]"));
        $this->assertSame(8, $this->jumlah($dom, "//table//button[@data-dialog-buka='hapus'][@data-id]"));
    }

    public static function idTidakAda(): array
    {
        return [['999'], [''], ['abc'], ['1 OR 1=1'], [['1']]];
    }

    #[DataProvider('idTidakAda')]
    public function testIdTidakDikenalDitolak(string|array $id): void
    {
        $this->assertSame(404, $this->post('/admin/wilayah/hapus', ['id' => $id])[0]);
        $this->assertSame(404, $this->post('/admin/wilayah/ubah', ['id' => $id] + self::BARU)[0]);
        $this->assertSame(41, $this->jumlahKelurahan());
    }

    public function testHapusHanyaLewatPostBertoken(): void
    {
        $this->assertSame(404, $this->ambil('/admin/wilayah/hapus?id=1', $this->sesi)[0]);
        $this->assertSame(403, $this->kirim('/admin/wilayah/hapus', ['id' => '1'], $this->sesi)[0]);
        $this->assertSame(41, $this->jumlahKelurahan());
    }

    public function testTanpaLoginTidakBisaMengubahData(): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil('/admin/wilayah'));
        $this->assertDialihkan('/admin/login', $this->kirim('/admin/wilayah/hapus', ['id' => '1']));
        $this->assertSame(41, $this->jumlahKelurahan());
    }
}
