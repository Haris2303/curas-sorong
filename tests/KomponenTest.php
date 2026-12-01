<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/BacaHtml.php';

class KomponenTest extends TestCase
{
    use BacaHtml;

    private const JAHAT = '<script>"x"</script>';

    private function dom(string $view, array $data): DOMXPath
    {
        return $this->parse(render("components/$view", $data));
    }

    private function dialog(array $data = []): DOMXPath
    {
        return $this->dom('dialog', $data + [
            'id' => 'hapus', 'jenis' => 'galat', 'judul' => 'Hapus data?', 'pesan' => 'Akan dihapus.', 'label' => 'Hapus data',
        ]);
    }

    public static function jenisAlert(): array
    {
        return [['info', 'status'], ['sukses', 'status'], ['peringatan', 'alert'], ['galat', 'alert']];
    }

    #[DataProvider('jenisAlert')]
    public function testAlertPerJenis(string $jenis, string $peran): void
    {
        $dom = $this->dom('alert', ['jenis' => $jenis, 'judul' => 'Judul', 'pesan' => 'Isi pesan']);

        $this->assertSame(1, $this->jumlah($dom, "//div[@class='alert alert-$jenis'][@role='$peran']"));
        $this->assertSame('Judul', $this->teks($dom, '//b'));
        $this->assertSame('Isi pesan', $this->teks($dom, "//div[@class='alert-isi']/span"));
        $this->assertSame(1, $this->jumlah($dom, "//*[local-name()='svg'][@aria-hidden='true']"));
        $this->assertSame(0, $this->jumlah($dom, '//a'));
    }

    public function testAlertDenganAksi(): void
    {
        $dom = $this->dom('alert', ['jenis' => 'peringatan', 'judul' => 'J', 'pesan' => 'P',
            'aksi' => ['label' => 'Buka Data Wilayah', 'href' => '/admin/wilayah']]);

        $this->assertSame('Buka Data Wilayah', $this->teks($dom, "//a[@href='/admin/wilayah'][contains(@class,'tombol-sekunder')]"));
    }

    public function testDialogBeratributModal(): void
    {
        $dom = $this->dialog();

        $this->assertSame(1, $this->jumlah($dom, "//dialog[@id='hapus'][@role='dialog'][@aria-modal='true'][@aria-labelledby='hapus-judul'][@aria-describedby='hapus-pesan']"));
        $this->assertSame('Hapus data?', $this->teks($dom, "//h2[@id='hapus-judul']"));
        $this->assertSame('Akan dihapus.', $this->teks($dom, "//p[@id='hapus-pesan']"));
    }

    public function testDialogTanpaAksiMengembalikanNilaiKeJavaScript(): void
    {
        $dom = $this->dialog(['gaya' => 'bahaya']);

        $this->assertSame(1, $this->jumlah($dom, "//form[@method='dialog']"));
        $this->assertSame(0, $this->jumlah($dom, "//input[@name='_token']"));
        $this->assertSame('Batal', $this->teks($dom, "//button[@type='button'][@data-dialog-tutup][@autofocus]"));
        $this->assertSame('Hapus data', $this->teks($dom, "//button[@value='ya'][contains(@class,'tombol-bahaya')]"));
    }

    public function testDialogDenganAksiMengirimPost(): void
    {
        $dom = $this->dialog(['aksi' => '/admin/kasus/hapus', 'isian' => ['id' => 5, 'csrf' => 'a"b']]);

        $this->assertSame(1, $this->jumlah($dom, "//form[@method='post'][@action='/admin/kasus/hapus']"));
        $this->assertSame(1, $this->jumlah($dom, "//input[@type='hidden'][@name='id'][@value='5']"));
        $this->assertSame('a"b', $dom->query("//input[@name='csrf']")->item(0)->getAttribute('value'));
        $this->assertSame(Auth::token(), $dom->query("//input[@name='_token']")->item(0)->getAttribute('value'));
    }

    public function testDialogTautanTanpaBatal(): void
    {
        $dom = $this->dialog(['href' => '/admin/login', 'label' => 'Masuk lagi', 'batal' => false]);

        $this->assertSame('Masuk lagi', $this->teks($dom, "//a[@href='/admin/login'][contains(@class,'tombol-primer')]"));
        $this->assertSame(0, $this->jumlah($dom, '//button'));
    }

    public function testDialogTampilDiHalamanTidakModal(): void
    {
        $dom = $this->dialog(['tampil' => true]);

        $this->assertSame(1, $this->jumlah($dom, "//dialog[@open][@role='dialog'][not(@aria-modal)]"));
        $this->assertSame(0, $this->jumlah($dom, '//*[@autofocus]'));
    }

    public function testDialogLebarDenganIsiTambahan(): void
    {
        $dom = $this->dialog(['lebar' => true, 'badan' => '<input name="nama">']);

        $this->assertSame(1, $this->jumlah($dom, "//dialog[@class='dialog dialog-lebar']//input[@name='nama']"));
    }

    public function testToastTetapTidakTertutupSendiri(): void
    {
        $dom = $this->dom('toast', ['jenis' => 'sukses', 'judul' => 'J', 'pesan' => 'P', 'tetap' => true]);

        $this->assertSame(0, $this->jumlah($dom, '//div[@data-otomatis]'));
    }

    public function testAreaUnggah(): void
    {
        $dom = $this->dom('unggah', ['judul' => 'Seret berkas ke sini', 'keterangan' => '<b>10 MB</b>']);

        $this->assertSame('Seret berkas ke sini', $this->teks($dom, "//div[@class='unggah']/b"));
        $this->assertSame('<b>10 MB</b>', $this->teks($dom, "//div[@class='unggah']/span"));
    }

    public static function jenisToast(): array
    {
        return [['sukses', 'status', 1], ['info', 'status', 1], ['peringatan', 'status', 0], ['galat', 'alert', 0]];
    }

    #[DataProvider('jenisToast')]
    public function testToastHanyaSuksesDanInfoYangTertutupSendiri(string $jenis, string $peran, int $otomatis): void
    {
        $dom = $this->dom('toast', ['jenis' => $jenis, 'judul' => 'Judul', 'pesan' => 'Isi']);

        $this->assertSame(1, $this->jumlah($dom, "//div[@class='toast'][@role='$peran']"));
        $this->assertSame($otomatis, $this->jumlah($dom, '//div[@data-otomatis]'));
        $this->assertSame(1, $this->jumlah($dom, "//button[@type='button'][@aria-label='Tutup'][@data-toast-tutup]"));
    }

    public function testKeadaanKosong(): void
    {
        $dom = $this->dom('empty-state', ['ikon' => 'database', 'judul' => 'Belum ada data kasus', 'pesan' => 'Tambahkan data.',
            'aksi' => ['label' => 'Tambah data', 'href' => '/admin/kasus', 'gaya' => 'primer', 'ikon' => 'tambah']]);

        $this->assertSame('Belum ada data kasus', $this->teks($dom, '//b'));
        $this->assertSame('Tambah data', $this->teks($dom, "//a[contains(@class,'tombol-primer')]"));
        $this->assertSame(2, $this->jumlah($dom, "//*[local-name()='svg']"));
    }

    public function testKeadaanKosongTanpaAksi(): void
    {
        $dom = $this->dom('empty-state', ['ikon' => 'cari', 'judul' => 'Tidak ada hasil', 'pesan' => 'Coba lagi.']);

        $this->assertSame(0, $this->jumlah($dom, '//a'));
    }

    public function testSkeleton(): void
    {
        $dom = $this->dom('skeleton', []);

        $this->assertSame(1, $this->jumlah($dom, "//div[@class='skeleton'][@role='status']"));
        $this->assertSame('Memuat data', $this->teks($dom, "//span[@class='skeleton-judul']"));
        $this->assertSame(4, $this->jumlah($dom, "//div[@aria-hidden='true']/span"));
        $this->assertSame(2, $this->jumlah($this->dom('skeleton', ['baris' => 2]), "//div[@aria-hidden='true']/span"));
    }

    public static function semuaPartial(): array
    {
        $isi = ['jenis' => 'info', 'judul' => self::JAHAT, 'pesan' => self::JAHAT];
        $aksi = ['label' => self::JAHAT, 'href' => '/"><script>'];

        return [
            'alert' => ['alert', $isi + ['aksi' => $aksi]],
            'dialog' => ['dialog', $isi + ['id' => 'd', 'label' => self::JAHAT, 'isian' => ['"><script>' => self::JAHAT]]],
            'toast' => ['toast', $isi],
            'empty-state' => ['empty-state', $isi + ['ikon' => 'cari', 'aksi' => $aksi]],
            'skeleton' => ['skeleton', ['judul' => self::JAHAT]],
        ];
    }

    #[DataProvider('semuaPartial')]
    public function testTeksSelaluDiEscape(string $view, array $data): void
    {
        $this->assertStringNotContainsString('<script', render("components/$view", $data));
    }
}
