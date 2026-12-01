<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class KasusFormTest extends TestCase
{
    use AdminUji;

    private const PANEL = "//aside[@id='panel-rekap']";

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function halaman(string $path = '/admin/kasus'): DOMXPath
    {
        return $this->parse($this->ambil($path, $this->sesi)[1]);
    }

    private function post(string $path, array $data): array
    {
        $token = $this->token($this->ambil('/admin/kasus', $this->sesi)[1]);

        return $this->kirim($path, $data + ['_token' => $token], $this->sesi);
    }

    private function isian(array $ganti = []): array
    {
        return $ganti + ['kelurahan_id' => '1', 'tahun' => '2026', 'jumlah_kasus' => '3', 'bulan_data' => '10'];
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

    private function galat(DOMXPath $dom, string $isian): string
    {
        $simpul = $dom->query(self::PANEL . "//*[@name='$isian'][@aria-invalid='true']")->item(0);

        return $simpul ? $this->teks($dom, "//*[@id='{$simpul->getAttribute('aria-describedby')}']") : '';
    }

    private function nilai(DOMXPath $dom, string $isian): string
    {
        return $dom->query(self::PANEL . "//input[@name='$isian']")->item(0)->getAttribute('value');
    }

    public function testPanelSesuaiDesainDanTersembunyiDiAwal(): void
    {
        $dom = $this->halaman();
        $panel = self::PANEL;

        $this->assertSame(1, $this->jumlah($dom, "{$panel}[@hidden]"));
        $this->assertSame('Tambah data', $this->teks($dom, "//button[@data-panel-buka='tambah']"));
        $this->assertSame(['Tahun', 'Jumlah kasus', 'Jumlah bulan data'], array_map(
            fn ($label) => trim($label->firstChild->textContent),
            iterator_to_array($dom->query("$panel//label[input]"))
        ));
        $this->assertSame(41, $this->jumlah($dom, "$panel//select[@name='kelurahan_id']/option[@value!='']"));
        $this->assertSame('Dipakai untuk annualisasi variabel X4.', $this->teks($dom, "$panel//span[@class='bantuan']"));
        $this->assertSame('Perkiraan X4 = (kasus ÷ bulan data) × 12. Belum dihitung sampai nilai valid.', $this->teks($dom, "$panel//*[@data-x4]"));
        $this->assertSame('Batal', $this->teks($dom, "$panel//button[@type='button']"));
        $this->assertSame('Simpan', $this->teks($dom, "$panel//button[not(@type)]"));
        $this->assertSame(1, $this->jumlah($dom, "$panel//form[@method='post'][@novalidate][@data-tahun-awal='2023'][@data-tahun-kini='" . date('Y') . "']"));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/rekap.js']"));
    }

    public function testTiapBarisPunyaTombolUbahBerisiRekapnya(): void
    {
        $dom = $this->halaman();
        $tombol = $dom->query("//table//button[@data-panel-buka='ubah']");

        $this->assertSame(8, $tombol->length);
        $this->assertSame('8', $tombol->item(7)->getAttribute('data-id'));
        $this->assertSame('Kelurahan Contoh 08', $tombol->item(7)->getAttribute('data-nama'));
        $this->assertSame(['k' => 4, 'b' => 10], json_decode($tombol->item(7)->getAttribute('data-rekap'), true)['2026']);
    }

    public function testTambahRekapBaru(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 1 AND tahun = 2026');

        $respons = $this->post('/admin/kasus', $this->isian());

        $this->assertDialihkan('/admin/kasus', $respons);
        $this->assertSame([3, 10], $this->rekap(1, 2026));
        $dom = $this->halaman();
        $this->assertSame('Data berhasil disimpan', $this->teks($dom, "//div[@class='toast']//b"));
        $this->assertSame('Rekap Kelurahan Contoh 01 tahun 2026 telah ditambahkan.', $this->teks($dom, "//div[@class='toast-isi']/span"));
    }

    public function testTambahDataYangSudahAdaDitolak(): void
    {
        [$status, $isi] = $this->post('/admin/kasus', $this->isian(['jumlah_kasus' => '9']));

        $this->assertSame(422, $status);
        $this->assertSame('Data tahun ini sudah ada. Gunakan tombol Ubah.', $this->galat($this->parse($isi), 'tahun'));
        $this->assertSame([0, 10], $this->rekap(1, 2026));
    }

    public function testUbahRekapDanKembaliKeSaringanSemula(): void
    {
        $respons = $this->post('/admin/kasus/ubah', $this->isian(['q' => 'contoh 0', 'saring' => '2026', 'hal' => '2']));

        $this->assertDialihkan('/admin/kasus?q=contoh+0&tahun=2026&hal=2', $respons);
        $this->assertSame([3, 10], $this->rekap(1, 2026));
        $this->assertSame(164, $this->jumlahRekap());
        $this->assertSame('Rekap Kelurahan Contoh 01 tahun 2026 telah diperbarui.', $this->teks($this->halaman(), "//div[@class='toast-isi']/span"));
    }

    public function testUbahTahunYangBelumAdaMembuatRekap(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 1 AND tahun = 2024');

        $this->post('/admin/kasus/ubah', $this->isian(['tahun' => '2024', 'bulan_data' => '12']));

        $this->assertSame([3, 12], $this->rekap(1, 2024));
        $this->assertSame(164, $this->jumlahRekap());
    }

    public static function isianSalah(): array
    {
        return [
            'negatif' => ['jumlah_kasus', '-2', 'Jumlah kasus tidak boleh negatif'],
            'pecahan' => ['jumlah_kasus', '1.5', 'Jumlah kasus harus bilangan bulat'],
            'larik' => ['jumlah_kasus', ['1'], 'Jumlah kasus wajib diisi'],
            'tahun sebelum 2023' => ['tahun', '2022', 'Tahun harus antara 2023 dan ' . date('Y')],
            'tahun depan' => ['tahun', (string) (date('Y') + 1), 'Tahun harus antara 2023 dan ' . date('Y')],
            'bulan lebih' => ['bulan_data', '13', 'Bulan data harus antara 1 dan 12'],
        ];
    }

    #[DataProvider('isianSalah')]
    public function testIsianSalahDitolakServer(string $isian, string|array $nilai, string $pesan): void
    {
        foreach (['/admin/kasus', '/admin/kasus/ubah'] as $path) {
            [$status, $isi] = $this->post($path, [$isian => $nilai] + $this->isian());
            $dom = $this->parse($isi);

            $this->assertSame(422, $status, $path);
            $this->assertSame($pesan, $this->galat($dom, $isian), $path);
            $this->assertSame(0, $this->jumlah($dom, self::PANEL . '[@hidden]'), $path);
        }
        $this->assertSame([0, 10], $this->rekap(1, 2026));
        $this->assertSame(164, $this->jumlahRekap());
    }

    public function testTahunPenuhDitolakBilaBukanDuaBelasBulan(): void
    {
        [$status, $isi] = $this->post('/admin/kasus/ubah', $this->isian(['tahun' => '2024', 'bulan_data' => '6']));

        $this->assertSame(422, $status);
        $this->assertSame('Tahun penuh wajib 12 bulan data', $this->galat($this->parse($isi), 'bulan_data'));
        $this->assertSame([0, 12], $this->rekap(1, 2024));
    }

    public function testPanelUbahYangDitolakTetapTerisi(): void
    {
        [, $isi] = $this->post('/admin/kasus/ubah', $this->isian(['kelurahan_id' => '8', 'jumlah_kasus' => '-2']));
        $dom = $this->parse($isi);
        $panel = self::PANEL;

        $this->assertSame('Ubah data rekap', $this->teks($dom, "$panel//h2"));
        $this->assertSame('Kelurahan Contoh 08 · 2026', $this->teks($dom, "$panel//*[@data-subjudul]"));
        $this->assertSame('-2', $this->nilai($dom, 'jumlah_kasus'));
        $this->assertSame('8', $dom->query("$panel//option[@selected]")->item(0)->getAttribute('value'));
        $this->assertSame(1, $this->jumlah($dom, "$panel//form[@action='/admin/kasus/ubah']//label[@hidden]/select"));
    }

    public function testIsianYangDitolakDiEscape(): void
    {
        [, $isi] = $this->post('/admin/kasus', $this->isian(['jumlah_kasus' => '"><b>x']));

        $this->assertSame('"><b>x', $this->nilai($this->parse($isi), 'jumlah_kasus'));
        $this->assertStringNotContainsString('"><b>x', $isi);
    }

    public static function kelurahanTidakAda(): array
    {
        return [[''], ['999'], ['abc'], [['1']]];
    }

    #[DataProvider('kelurahanTidakAda')]
    public function testKelurahanTidakDikenal(string|array $id): void
    {
        [$status, $isi] = $this->post('/admin/kasus', $this->isian(['kelurahan_id' => $id]));

        $this->assertSame(422, $status);
        $this->assertSame('Pilih kelurahan', $this->galat($this->parse($isi), 'kelurahan_id'));
        $this->assertSame(404, $this->post('/admin/kasus/ubah', $this->isian(['kelurahan_id' => $id]))[0]);
        $this->assertSame(164, $this->jumlahRekap());
    }

    public function testSimpanWajibLoginDanToken(): void
    {
        $this->assertSame(403, $this->kirim('/admin/kasus', $this->isian(), $this->sesi)[0]);
        $this->assertDialihkan('/admin/login', $this->kirim('/admin/kasus/ubah', $this->isian()));
        $this->assertSame([0, 10], $this->rekap(1, 2026));
    }

    public function testPanelTetapAdaSaatBelumAdaRekap(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas');
        $dom = $this->halaman();

        $this->assertSame('Tambahkan data kasus pertama untuk mulai analisis.', $this->teks($dom, "//div[@class='kosong']/span[last()]"));
        $this->assertSame(1, $this->jumlah($dom, self::PANEL));
    }
}
