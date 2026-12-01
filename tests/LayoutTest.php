<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/BacaHtml.php';

class LayoutTest extends TestCase
{
    use BacaHtml;

    private const MENU = [
        '/admin' => 'Dashboard',
        '/admin/kasus' => 'Data Kasus CURAS',
        '/admin/wilayah' => 'Data Wilayah',
        '/admin/proses' => 'Proses K-Means',
        '/admin/hasil' => 'Hasil dan Evaluasi',
        '/' => 'Lihat Peta',
    ];

    private function halamanUji(string $layout, array $data = []): DOMXPath
    {
        $respons = halaman('components/skeleton', $data + ['judul' => 'Judul Uji'], 200, $layout);

        return $this->parse($respons->isi);
    }

    private function admin(array $data = []): DOMXPath
    {
        return $this->halamanUji('admin', $data + ['menu' => '/admin', 'keterangan' => 'Keterangan uji']);
    }

    public function testSidebarMemuatMenuSesuaiRute(): void
    {
        $menu = [];
        foreach ($this->admin()->query("//aside[@id='sidebar']//nav//a") as $tautan) {
            $menu[$tautan->getAttribute('href')] = trim($tautan->textContent);
        }

        $this->assertSame(self::MENU, $menu);
    }

    public static function menuAktif(): array
    {
        return array_map(fn (string $path) => [$path], ['/admin', '/admin/kasus', '/admin/wilayah', '/admin/proses', '/admin/hasil']);
    }

    #[DataProvider('menuAktif')]
    public function testHanyaMenuAktifYangDitandai(string $path): void
    {
        $aktif = $this->admin(['menu' => $path])->query("//aside//a[@aria-current='page']");

        $this->assertSame(1, $aktif->length);
        $this->assertSame($path, $aktif->item(0)->getAttribute('href'));
    }

    public function testTombolKeluarMembukaDialogKonfirmasi(): void
    {
        $dom = $this->admin();

        $this->assertSame('Keluar', $this->teks($dom, "//aside//button[@type='button'][@data-dialog-buka='keluar']"));
        $this->assertSame('Keluar dari akun admin?', $this->teks($dom, "//dialog[@id='keluar']//h2"));
        $this->assertSame(1, $this->jumlah($dom, "//dialog[@id='keluar']/form[@method='post'][@action='/admin/logout']"));
    }

    public function testHeaderHalaman(): void
    {
        $dom = $this->admin(['aksi' => ['label' => 'Jalankan K-Means', 'href' => '/admin/proses', 'gaya' => 'primer', 'ikon' => 'putar']]);

        $this->assertSame('Judul Uji', $this->teks($dom, '//main//h1'));
        $this->assertSame('Keterangan uji', $this->teks($dom, "//main//div[@class='kepala-teks']/p"));
        $this->assertSame('Jalankan K-Means', $this->teks($dom, "//main//a[@href='/admin/proses']"));
        $this->assertStringStartsWith('Judul Uji', $this->teks($dom, '//title'));
    }

    public function testHeaderHalamanTanpaAksi(): void
    {
        $this->assertSame(0, $this->jumlah($this->admin(), "//div[@class='kepala-halaman']//a"));
    }

    public function testTombolMenuUntukPonsel(): void
    {
        $dom = $this->admin();

        $this->assertSame(1, $this->jumlah($dom, "//button[@data-menu-buka][@aria-controls='sidebar'][@aria-expanded='false'][@aria-label='Buka menu']"));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/shell.js']"));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/komponen.js']"));
    }

    public function testHeaderPublik(): void
    {
        $dom = $this->halamanUji('utama');

        $this->assertSame(1, $this->jumlah($dom, "//header/a[@class='merek'][@href='/']"));
        $this->assertSame(1, $this->jumlah($dom, "//header/form[@role='search'][@action='/']//input[@name='q'][@aria-label='Cari kelurahan']"));
        $this->assertSame('Tentang', $this->teks($dom, "//header//a[@href='/tentang']"));
        $this->assertSame('Masuk Admin', $this->teks($dom, "//header//a[@href='/admin/login']"));
        $this->assertSame(0, $this->jumlah($dom, '//header//a[@aria-current]'));
        $this->assertSame(0, $this->jumlah($dom, '//aside'));
    }

    public function testHeaderPublikMenandaiHalamanTentangDanMenyimpanKataCari(): void
    {
        $dom = $this->halamanUji('utama', ['menu' => '/tentang', 'q' => 'a"b']);

        $this->assertSame(1, $this->jumlah($dom, "//a[@href='/tentang'][@aria-current='page']"));
        $this->assertSame('a"b', $dom->query("//input[@name='q']")->item(0)->getAttribute('value'));
    }

    public static function semuaLayout(): array
    {
        return [['utama'], ['admin']];
    }

    #[DataProvider('semuaLayout')]
    public function testSemuaBerkasCssDanJsTersedia(string $layout): void
    {
        $dom = $this->halamanUji($layout, ['menu' => '/admin']);
        $berkas = $dom->query('//link/@href | //script/@src');

        $this->assertGreaterThan(3, $berkas->length);
        foreach ($berkas as $alamat) {
            $this->assertFileExists(__DIR__ . '/../public' . $alamat->value);
        }
    }

    #[DataProvider('semuaLayout')]
    public function testTeksLayoutDiEscape(string $layout): void
    {
        $jahat = '"><script>alert(1)</script>';
        $respons = halaman('components/skeleton', ['judul' => $jahat, 'keterangan' => $jahat, 'menu' => '/admin', 'q' => $jahat], 200, $layout);

        $this->assertStringNotContainsString('<script>alert', $respons->isi);
    }
}
