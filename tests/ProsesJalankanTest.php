<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/AdminUji.php';

class ProsesJalankanTest extends TestCase
{
    use AdminUji;

    private string $sesi;

    protected function setUp(): void
    {
        resetDatabase(self::$cfg);
        $this->jalankanAplikasi();
        $this->sesi = $this->sesiMasuk();
    }

    private function tokenSesi(): string
    {
        [, $isi] = $this->ambil('/admin/proses', $this->sesi);

        return $this->token($isi);
    }

    private function jalankanProses(?string $token = null): array
    {
        [$status, $isi] = $this->kirim('/admin/proses/jalankan', ['_token' => $token ?? $this->tokenSesi()], $this->sesi);

        return [$status, json_decode($isi, true)];
    }

    private function statusProses(): array
    {
        [$status, $isi] = $this->ambil('/admin/proses/status', $this->sesi);
        $this->assertSame(200, $status);

        return json_decode($isi, true);
    }

    private function toast(): array
    {
        [, $isi] = $this->ambil('/admin/proses', $this->sesi);
        $dom = $this->parse($isi);

        return [$this->teks($dom, "//div[@class='toast-area']//b"), $this->teks($dom, "//div[@class='toast-area']//div[@class='toast-isi']/span")];
    }

    private function nilai(string $sql): mixed
    {
        return $this->db()->query($sql)->fetchColumn();
    }

    public function testStatusKosongBilaBelumPernahJalan(): void
    {
        $this->assertSame(
            ['status' => 'kosong', 'langkah' => 0, 'total' => 5, 'proses_id' => 0, 'pesan' => ''],
            $this->statusProses()
        );
    }

    public function testStatusMengikutiProsesTerakhir(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, is_aktif, mulai) VALUES (1, 3, 42, 'berjalan', 3, 0, NOW())");

        $status = $this->statusProses();

        $this->assertSame('berjalan', $status['status']);
        $this->assertSame(3, $status['langkah']);
        $this->assertSame(5, $status['total']);
        $this->assertSame(1, $status['proses_id']);
    }

    public function testStatusGagalMemuatPesan(): void
    {
        $this->db()->exec("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, pesan_error, is_aktif, mulai) VALUES (1, 3, 42, 'gagal', 1, 'Data tahun 2026 belum ada', 0, NOW())");

        $status = $this->statusProses();

        $this->assertSame(['gagal', 'Data tahun 2026 belum ada'], [$status['status'], $status['pesan']]);
    }

    public function testStatusDanJalankanButuhLoginDanMembalasJson(): void
    {
        [$status, $isi] = $this->ambil('/admin/proses/status');
        $this->assertSame(401, $status);
        $this->assertNotNull(json_decode($isi, true));

        [$status, $isi] = $this->kirim('/admin/proses/jalankan', []);
        $this->assertSame(401, $status);
        $this->assertNotNull(json_decode($isi, true));
    }

    public function testJalankanTanpaTokenDitolak(): void
    {
        [$status] = $this->kirim('/admin/proses/jalankan', [], $this->sesi);

        $this->assertSame(403, $status);
        $this->assertSame(0, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering'));
    }

    public function testJalankanBerhasilMenyimpanDanMengaktifkan(): void
    {
        [$status, $hasil] = $this->jalankanProses();

        $this->assertSame(200, $status);
        $this->assertSame('berhasil', $hasil['status']);
        $this->assertSame((int) $hasil['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertSame(41, (int) $this->nilai('SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = ' . (int) $hasil['proses_id']));
        $this->assertSame('berhasil', $this->statusProses()['status']);
        $this->assertSame(5, $this->statusProses()['langkah']);
    }

    public function testJalankanBerhasilMemunculkanToastSekali(): void
    {
        $this->jalankanProses();

        $this->assertSame(['Proses selesai', 'Peta publik kini memakai hasil terbaru.'], $this->toast());
        $this->assertSame(['', ''], $this->toast());
    }

    public function testJalankanDataKosongGagalDanHasilLamaTetap(): void
    {
        [, $lama] = $this->jalankanProses();
        $this->db()->exec('DELETE FROM rekap_curas');

        [$status, $hasil] = $this->jalankanProses();

        $this->assertSame(200, $status);
        $this->assertSame('gagal', $hasil['status']);
        $this->assertStringContainsString('2026', $hasil['pesan']);
        $this->assertSame((int) $lama['proses_id'], (int) $this->nilai('SELECT id FROM proses_clustering WHERE is_aktif = 1'));
        $this->assertSame('gagal', $this->statusProses()['status']);
        [$judul, $pesan] = $this->toast();
        $this->assertSame('Proses gagal', $judul);
        $this->assertStringContainsString('2026', $pesan);
    }

    public function testJalankanSaatProsesLainBerjalanDitolak(): void
    {
        $token = $this->tokenSesi();
        $penahan = $this->db();
        $penahan->query("SELECT GET_LOCK('curas_proses', 0)")->fetchColumn();

        [$status, $hasil] = $this->jalankanProses($token);

        $this->assertSame(409, $status);
        $this->assertSame('sibuk', $hasil['status']);
        $this->assertSame(0, (int) $this->nilai('SELECT COUNT(*) FROM proses_clustering'));
    }

    public function testStatusDapatDibacaSaatProsesLainMemegangKunci(): void
    {
        $penahan = $this->db();
        $penahan->query("SELECT GET_LOCK('curas_proses', 0)")->fetchColumn();

        $this->assertSame('kosong', $this->statusProses()['status']);
    }
}
