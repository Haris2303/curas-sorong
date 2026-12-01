<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class KasusHapusTest extends TestCase
{
    use AdminUji;

    private const DIALOG = "//dialog[@id='hapus-rekap']";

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

    private function hapus(array $data): array
    {
        $token = $this->token($this->ambil('/admin/kasus', $this->sesi)[1]);

        return $this->kirim('/admin/kasus/hapus', $data + ['_token' => $token], $this->sesi);
    }

    private function tahunTersimpan(int $kelurahan): array
    {
        $query = $this->db()->prepare('SELECT tahun FROM rekap_curas WHERE kelurahan_id = ? ORDER BY tahun');
        $query->execute([$kelurahan]);

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    private function jumlahRekap(): int
    {
        return $this->db()->query('SELECT COUNT(*) FROM rekap_curas')->fetchColumn();
    }

    public function testDialogSesuaiDesain(): void
    {
        $dom = $this->halaman();
        $dialog = self::DIALOG;

        $this->assertSame('Hapus data kasus ini?', $this->teks($dom, "$dialog//h2"));
        $this->assertStringEndsWith('Hasil clustering yang ada tidak berubah sampai K-Means dijalankan ulang.', $this->teks($dom, "$dialog//p"));
        $this->assertSame('Batal', $this->teks($dom, "$dialog//button[@type='button']"));
        $this->assertSame('Hapus data', $this->teks($dom, "$dialog//button[contains(@class,'tombol-bahaya')]"));
        $this->assertSame(1, $this->jumlah($dom, "$dialog/form[@method='post'][@action='/admin/kasus/hapus']//select[@name='tahun']"));
    }

    public function testTiapBarisPunyaTombolHapus(): void
    {
        $tombol = $this->halaman()->query("//table//button[@data-dialog-buka='hapus-rekap']");

        $this->assertSame(8, $tombol->length);
        $this->assertSame('8', $tombol->item(7)->getAttribute('data-id'));
        $this->assertSame('Hapus data Kelurahan Contoh 08', $tombol->item(7)->getAttribute('aria-label'));
        $this->assertSame(4, json_decode($tombol->item(7)->getAttribute('data-rekap'), true)['2024']['k']);
    }

    public function testTombolHapusMatiBilaTidakAdaData(): void
    {
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 1');
        $this->db()->exec('DELETE FROM rekap_curas WHERE kelurahan_id = 2 AND tahun = 2024');
        $mati = fn (DOMXPath $dom) => array_map(
            fn ($b) => $b->getAttribute('data-id'),
            iterator_to_array($dom->query("//table//button[@data-dialog-buka='hapus-rekap'][@disabled]"))
        );

        $this->assertSame(['1'], $mati($this->halaman()));
        $this->assertSame(['1', '2'], $mati($this->halaman('/admin/kasus?tahun=2024')));
    }

    public function testHapusSatuTahunSaja(): void
    {
        $respons = $this->hapus(['kelurahan_id' => '8', 'tahun' => '2024']);

        $this->assertDialihkan('/admin/kasus', $respons);
        $this->assertSame([2023, 2025, 2026], $this->tahunTersimpan(8));
        $this->assertSame(163, $this->jumlahRekap());
        $dom = $this->halaman();
        $this->assertSame('Data kasus dihapus', $this->teks($dom, "//div[@class='toast']//b"));
        $this->assertSame('Kelurahan Contoh 08 · 2024', $this->teks($dom, "//div[@class='toast-isi']/span"));
        $this->assertSame(0, $this->jumlah($this->halaman(), "//div[@class='toast']"));
    }

    public function testKembaliKeSaringanSemula(): void
    {
        $respons = $this->hapus(['kelurahan_id' => '8', 'tahun' => '2024', 'q' => 'contoh', 'saring' => '2024', 'hal' => '2']);

        $this->assertDialihkan('/admin/kasus?q=contoh&tahun=2024&hal=2', $respons);
    }

    public function testHasilClusteringTidakIkutTerhapus(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (id, admin_id, k, seed, status, is_aktif, mulai) VALUES (1, 1, 3, 42, 'berhasil', 1, NOW())");
        $this->db()->exec("INSERT INTO hasil_clustering (proses_id, kelurahan_id, x1, cluster, kategori) VALUES (1, 8, 3, 0, 'Tinggi')");

        $this->hapus(['kelurahan_id' => '8', 'tahun' => '2023']);

        $this->assertSame(1, $this->db()->query('SELECT COUNT(*) FROM hasil_clustering')->fetchColumn());
    }

    public static function sasaranTidakAda(): array
    {
        return [
            'kelurahan tidak ada' => [['kelurahan_id' => '999', 'tahun' => '2024']],
            'tanpa kelurahan' => [['tahun' => '2024']],
            'injeksi' => [['kelurahan_id' => '8 OR 1=1', 'tahun' => '2024']],
            'tahun tidak ada' => [['kelurahan_id' => '8', 'tahun' => '2010']],
            'tahun kosong' => [['kelurahan_id' => '8', 'tahun' => '']],
            'tahun berekor' => [['kelurahan_id' => '8', 'tahun' => '2024abc']],
            'tahun larik' => [['kelurahan_id' => '8', 'tahun' => ['2024']]],
        ];
    }

    #[DataProvider('sasaranTidakAda')]
    public function testSasaranTidakDikenalDitolak(array $data): void
    {
        $this->assertSame(404, $this->hapus($data)[0]);
        $this->assertSame(164, $this->jumlahRekap());
    }

    public function testHapusDuaKaliMenjawab404(): void
    {
        $this->hapus(['kelurahan_id' => '8', 'tahun' => '2024']);

        $this->assertSame(404, $this->hapus(['kelurahan_id' => '8', 'tahun' => '2024'])[0]);
        $this->assertSame(163, $this->jumlahRekap());
    }

    public function testHapusHanyaLewatPostBertokenDanLogin(): void
    {
        $data = ['kelurahan_id' => '8', 'tahun' => '2024'];

        $this->assertSame(404, $this->ambil('/admin/kasus/hapus?kelurahan_id=8&tahun=2024', $this->sesi)[0]);
        $this->assertSame(403, $this->kirim('/admin/kasus/hapus', $data, $this->sesi)[0]);
        $this->assertDialihkan('/admin/login', $this->kirim('/admin/kasus/hapus', $data));
        $this->assertSame(164, $this->jumlahRekap());
    }
}
