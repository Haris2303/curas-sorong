<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class RouterTest extends TestCase
{
    private Router $router;
    private string $log;
    private string $logAsal;

    protected function setUp(): void
    {
        $this->log = tempnam(sys_get_temp_dir(), 'log');
        $this->logAsal = ini_set('error_log', $this->log);

        $this->router = new Router();
        $this->router->get('/', fn () => new Response('beranda'));
        $this->router->get('/admin', fn () => new Response('dashboard'));
        $this->router->post('/admin/logout', fn () => new Response('keluar'));
        $this->router->get('/rusak', function () {
            render('components/galat', ['kode' => 500, 'judul' => 'sebagian', 'pesan' => '']);
            throw new RuntimeException('sandi basis data bocor');
        });
    }

    protected function tearDown(): void
    {
        ini_set('error_log', $this->logAsal);
        unlink($this->log);
    }

    public static function ruteCocok(): array
    {
        return [
            'beranda' => ['GET', '/', 'beranda'],
            'query string diabaikan' => ['GET', '/?q=remu', 'beranda'],
            'garis miring di akhir' => ['GET', '/admin/', 'dashboard'],
            'HEAD seperti GET' => ['HEAD', '/admin', 'dashboard'],
            'POST' => ['POST', '/admin/logout', 'keluar'],
        ];
    }

    #[DataProvider('ruteCocok')]
    public function testRuteCocokMenjalankanAksi(string $metode, string $uri, string $isi): void
    {
        $respons = $this->router->jalankan($metode, $uri);

        $this->assertSame(200, $respons->status);
        $this->assertSame($isi, $respons->isi);
    }

    public static function ruteTidakAda(): array
    {
        return [
            'alamat asing' => ['GET', '/tidak-ada'],
            'metode salah' => ['GET', '/admin/logout'],
        ];
    }

    #[DataProvider('ruteTidakAda')]
    public function testRuteTidakAdaMenghasilkan404(string $metode, string $uri): void
    {
        $respons = $this->router->jalankan($metode, $uri);

        $this->assertSame(404, $respons->status);
        $this->assertStringContainsString('Halaman tidak ditemukan', $respons->isi);
        $this->assertStringContainsString('/assets/css/tokens.css', $respons->isi);
        $this->assertStringContainsString('/assets/css/components.css', $respons->isi);
    }

    public function testExceptionMenghasilkan500TanpaMembocorkanRincian(): void
    {
        $level = ob_get_level();

        $respons = $this->router->jalankan('GET', '/rusak');

        $this->assertSame(500, $respons->status);
        $this->assertStringContainsString('Terjadi kesalahan', $respons->isi);
        $this->assertStringNotContainsString('sandi basis data bocor', $respons->isi);
        $this->assertStringContainsString('sandi basis data bocor', file_get_contents($this->log));
        $this->assertSame($level, ob_get_level());
    }

    public function testViewGagalTidakMenyisakanBuffer(): void
    {
        $level = ob_get_level();

        try {
            // judul berupa array membuat view melempar TypeError di tengah jalan
            render('components/galat', ['kode' => 500, 'judul' => [], 'pesan' => '']);
            $this->fail('View seharusnya gagal');
        } catch (TypeError) {
        }

        $this->assertSame($level, ob_get_level());
    }

    public function testPenjagaBisaMenghentikanPermintaan(): void
    {
        $dilihat = [];
        $router = new Router(function (string $metode, string $path) use (&$dilihat): ?Response {
            $dilihat[] = "$metode $path";
            return $path === '/tutup' ? new Response('ditahan', 403) : null;
        });
        $router->get('/tutup', fn () => new Response('rahasia'));
        $router->get('/buka', fn () => new Response('boleh'));

        $this->assertSame('ditahan', $router->jalankan('HEAD', '//%74utup/?a=1')->isi);
        $this->assertSame('boleh', $router->jalankan('GET', '/buka')->isi);
        $this->assertSame(['GET /tutup', 'GET /buka'], $dilihat);
    }

    public function testPenjagaYangGagalMenghasilkan500(): void
    {
        $router = new Router(fn () => throw new RuntimeException('sesi rusak'));

        $this->assertSame(500, $router->jalankan('GET', '/')->status);
    }

    public function testAlihkan(): void
    {
        $respons = Response::alihkan('/admin');

        $this->assertSame(303, $respons->status);
        $this->assertSame(['Location' => '/admin'], $respons->header);
    }

    public function testEscapeHtml(): void
    {
        $this->assertSame('&lt;b a=&quot;1&quot;&gt;&#039;&amp;', e('<b a="1">\'&'));
    }
}
