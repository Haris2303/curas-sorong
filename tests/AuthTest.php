<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../database/reset.php';
require_once __DIR__ . '/BacaHtml.php';
require_once __DIR__ . '/ServerUji.php';

class AuthTest extends TestCase
{
    use BacaHtml;
    use ServerUji;

    private const SANDI = 'Sementara#2026';

    private static array $cfg;
    private string $url;

    public static function setUpBeforeClass(): void
    {
        self::$cfg = config();
        self::$cfg['DB_NAME'] .= '_test';
        resetDatabase(self::$cfg);
    }

    public static function tearDownAfterClass(): void
    {
        Database::buka(self::$cfg)->exec('DROP DATABASE `' . self::$cfg['DB_NAME'] . '`');
    }

    protected function setUp(): void
    {
        $this->db()->exec('UPDATE admin SET failed_attempts = 0, locked_until = NULL');
        $this->url = $this->jalankanServer(['DB_NAME' => self::$cfg['DB_NAME']]);
    }

    private function db(): PDO
    {
        return Database::buka(self::$cfg);
    }

    private function dataAdmin(): array
    {
        return $this->db()->query(
            'SELECT failed_attempts AS gagal, locked_until AS kunci,
                    TIMESTAMPDIFF(SECOND, NOW(), locked_until) AS sisa
             FROM admin'
        )->fetch();
    }

    private function salahMasuk(int $kali): void
    {
        for ($i = 0; $i < $kali; $i++) {
            $this->masuk('admin', 'salah');
        }
    }

    // memundurkan waktu aktivitas terakhir langsung di berkas sesi
    private function diamkan(string $sesi, int $detik): void
    {
        $file = (session_save_path() ?: sys_get_temp_dir()) . '/sess_' . explode('=', $sesi)[1];
        $waktu = 'aktif|i:' . (time() - $detik) . ';';
        $isi = preg_replace('/aktif\|i:\d+;/', $waktu, file_get_contents($file), -1, $jumlah);
        $this->assertSame(1, $jumlah, 'sesi tidak mencatat waktu aktivitas');
        file_put_contents($file, $isi);
    }

    private function sisaSesi(string $sesi): int
    {
        [$status, $isi, $header] = $this->ambil('/admin/sesi', $sesi);
        $this->assertSame(200, $status);
        $this->assertStringContainsStringIgnoringCase('Content-Type: application/json', $header);

        return json_decode($isi, true)['sisa'];
    }

    private function assertDialogSesi(DOMXPath $dom): void
    {
        $dialog = "//dialog[@id='sesi-habis']";

        $this->assertSame('Sesi Anda berakhir', $this->teks($dom, "$dialog//h2"));
        $this->assertSame('Demi keamanan, Anda otomatis keluar setelah 30 menit tidak aktif. Masuk kembali untuk melanjutkan.', $this->teks($dom, "$dialog//p"));
        $this->assertSame('Masuk lagi', $this->teks($dom, "$dialog//a[@href='/admin/login']"));
        $this->assertSame(0, $this->jumlah($dom, "$dialog//button"));
        $this->assertSame(1, $this->jumlah($dom, "//script[@src='/assets/js/sesi.js']"));
    }

    private function ambil(string $path, ?string $cookie = null): array
    {
        return $this->minta($this->url . $path, cookie: $cookie);
    }

    private function kirim(string $path, array $data, ?string $cookie = null): array
    {
        return $this->minta($this->url . $path, $data, $cookie);
    }

    private function cookie(string $header): ?string
    {
        return preg_match_all('/^Set-Cookie: (curas_sesi=[^;]+)/mi', $header, $cocok) ? end($cocok[1]) : null;
    }

    private function token(string $isi): string
    {
        return $this->parse($isi)->query("//input[@name='_token']")->item(0)->getAttribute('value');
    }

    private function bukaLogin(): array
    {
        [, $isi, $header] = $this->ambil('/admin/login');

        return [$this->cookie($header), $this->token($isi)];
    }

    private function masuk(string $username = 'admin', string $sandi = self::SANDI): array
    {
        [$cookie, $token] = $this->bukaLogin();
        $respons = $this->kirim('/admin/login', ['_token' => $token, 'username' => $username, 'password' => $sandi], $cookie);

        return [...$respons, $cookie];
    }

    private function sesiMasuk(): string
    {
        [, , $header] = $this->masuk();

        return $this->cookie($header);
    }

    private function assertDialihkan(string $tujuan, array $respons): void
    {
        $this->assertSame(303, $respons[0]);
        $this->assertMatchesRegularExpression('~^Location: ' . preg_quote($tujuan, '~') . '$~m', $respons[2]);
    }

    public static function alamatAdmin(): array
    {
        return array_map(fn ($path) => [$path], ['/admin', '/admin/', '//admin', '/%61dmin', '/admin/kasus', '/admin/tidak-ada', '/admin?x=1']);
    }

    #[DataProvider('alamatAdmin')]
    public function testAdminTanpaLoginDialihkan(string $path): void
    {
        $this->assertDialihkan('/admin/login', $this->ambil($path));
    }

    public function testHalamanLoginMemuatFormDanToken(): void
    {
        [$status, $isi] = $this->ambil('/admin/login');
        $dom = $this->parse($isi);

        $this->assertSame(200, $status);
        $this->assertSame(1, $this->jumlah($dom, "//form[@method='post'][@action='/admin/login']"));
        $this->assertSame(1, $this->jumlah($dom, "//input[@name='password'][@type='password']"));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $this->token($isi));
        $this->assertSame(0, $this->jumlah($dom, "//*[@role='alert']"));
    }

    public function testHalamanLoginMenampilkanRingkasanDariDatabase(): void
    {
        $dom = $this->parse($this->ambil('/admin/login')[1]);
        $angka = [];
        foreach ($dom->query("//dl[@class='login-angka']//dd") as $nilai) {
            $angka[] = trim($nilai->textContent);
        }

        $this->assertSame(['41', '10', '129'], $angka);
    }

    public function testCookieSesiHttpOnlyDanSameSiteLax(): void
    {
        [, , $header] = $this->ambil('/admin/login');

        preg_match('/^Set-Cookie: curas_sesi=.*$/mi', $header, $cookie);
        $this->assertStringContainsStringIgnoringCase('; HttpOnly', $cookie[0]);
        $this->assertStringContainsStringIgnoringCase('; SameSite=Lax', $cookie[0]);
        $this->assertStringContainsStringIgnoringCase('; path=/', $cookie[0]);
        $this->assertStringContainsStringIgnoringCase('Cache-Control: no-store', $header);
    }

    public function testHalamanPublikTidakMembuatSesi(): void
    {
        foreach (['/health', '/', '/tidak-ada'] as $path) {
            $this->assertStringNotContainsString('Set-Cookie', $this->ambil($path)[2], $path);
        }
    }

    public function testAkunBenarMasukKeDashboard(): void
    {
        $respons = $this->masuk();

        $this->assertDialihkan('/admin', $respons);
        [$status, $isi] = $this->ambil('/admin', $this->cookie($respons[2]));
        $this->assertSame(200, $status);
        $this->assertSame('Dashboard Admin', $this->teks($this->parse($isi), '//h1'));
    }

    public function testIdSesiDigantiSaatLogin(): void
    {
        $respons = $this->masuk();
        $lama = $respons[3];
        $baru = $this->cookie($respons[2]);

        $this->assertNotNull($baru);
        $this->assertNotSame($lama, $baru);
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $lama));
    }

    public function testIdSesiBuatanPenyerangTidakDipakai(): void
    {
        $buatan = 'curas_sesi=aaaaaaaaaaaaaaaaaaaaaaaaaa';

        [, , $header] = $this->ambil('/admin/login', $buatan);

        $this->assertNotNull($this->cookie($header));
        $this->assertNotSame($buatan, $this->cookie($header));
    }

    public static function akunSalah(): array
    {
        return [
            'sandi salah' => ['admin', 'salah'],
            'sandi kosong' => ['admin', ''],
            'username tidak ada' => ['tamu', self::SANDI],
            'injeksi SQL' => ["admin' -- ", 'apa saja'],
            'isian berupa array' => [['admin'], ['x']],
        ];
    }

    #[DataProvider('akunSalah')]
    public function testAkunSalahDitolakDenganPesanSama(string|array $username, string|array $sandi): void
    {
        [$cookie, $token] = $this->bukaLogin();

        [$status, $isi, $header] = $this->kirim('/admin/login', ['_token' => $token, 'username' => $username, 'password' => $sandi], $cookie);
        $dom = $this->parse($isi);

        $this->assertSame(200, $status);
        $this->assertSame('Username atau kata sandi salah', $this->teks($dom, "//div[@role='alert']//b"));
        $this->assertSame(2, $this->jumlah($dom, "//input[@aria-invalid='true']"));
        $this->assertSame('', $dom->query("//input[@name='password']")->item(0)->getAttribute('value'));
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $this->cookie($header) ?? $cookie));
    }

    public function testUsernameTetapTerisiDanDiEscape(): void
    {
        [, $isi] = $this->masuk('"><b>x', 'salah');
        $dom = $this->parse($isi);

        $this->assertSame('"><b>x', $dom->query("//input[@name='username']")->item(0)->getAttribute('value'));
        $this->assertStringNotContainsString('"><b>x', $isi);
    }

    public static function tokenSalah(): array
    {
        return [[null], [''], ['salah'], [str_repeat('a', 64)], [['a']]];
    }

    #[DataProvider('tokenSalah')]
    public function testLoginTanpaTokenSahDitolak(string|array|null $token): void
    {
        [$cookie] = $this->bukaLogin();
        $data = ['username' => 'admin', 'password' => self::SANDI];

        [$status] = $this->kirim('/admin/login', $token === null ? $data : $data + ['_token' => $token], $cookie);

        $this->assertSame(403, $status);
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $cookie));
    }

    public function testTokenSesiLainDitolak(): void
    {
        [, $tokenLain] = $this->bukaLogin();
        [$cookie] = $this->bukaLogin();

        [$status] = $this->kirim('/admin/login', ['_token' => $tokenLain, 'username' => 'admin', 'password' => self::SANDI], $cookie);

        $this->assertSame(403, $status);
    }

    public function testSemuaPostWajibBertoken(): void
    {
        $sesi = $this->sesiMasuk();

        foreach (['/admin/logout', '/admin/kasus', '/alamat-apa-pun'] as $path) {
            $this->assertSame(403, $this->kirim($path, ['x' => '1'], $sesi)[0], $path);
        }
    }

    public function testSudahLoginTidakPerluKeHalamanLogin(): void
    {
        $this->assertDialihkan('/admin', $this->ambil('/admin/login', $this->sesiMasuk()));
    }

    public function testLogoutMengakhiriSesi(): void
    {
        $sesi = $this->sesiMasuk();
        $token = $this->token($this->ambil('/admin', $sesi)[1]);

        $this->assertSame(403, $this->kirim('/admin/logout', [], $sesi)[0]);
        $this->assertSame(200, $this->ambil('/admin', $sesi)[0]);

        $respons = $this->kirim('/admin/logout', ['_token' => $token], $sesi);

        $this->assertDialihkan('/admin/login', $respons);
        $this->assertMatchesRegularExpression('/^Set-Cookie: curas_sesi=.*(Max-Age=0|1970)/mi', $respons[2]);
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $sesi));
    }

    public function testLogoutTanpaLoginDialihkan(): void
    {
        $this->assertDialihkan('/admin/login', $this->kirim('/admin/logout', []));
    }

    public function testLogoutTidakBisaLewatGet(): void
    {
        $sesi = $this->sesiMasuk();

        $this->assertSame(404, $this->ambil('/admin/logout', $sesi)[0]);
        $this->assertSame(200, $this->ambil('/admin', $sesi)[0]);
    }

    public function testLimaKaliGagalMengunciLimaBelasMenit(): void
    {
        $this->salahMasuk(4);
        $this->assertNull($this->dataAdmin()['kunci']);

        $this->salahMasuk(1);
        $sisa = $this->dataAdmin()['sisa'];

        $this->assertGreaterThan(890, $sisa);
        $this->assertLessThanOrEqual(900, $sisa);
    }

    public function testAkunTerkunciMenolakSandiBenarDenganPesanSama(): void
    {
        $this->salahMasuk(5);

        [$status, $isi, $header, $cookie] = $this->masuk();

        $this->assertSame(200, $status);
        $this->assertSame('Username atau kata sandi salah', $this->teks($this->parse($isi), "//div[@role='alert']//b"));
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $this->cookie($header) ?? $cookie));
    }

    public function testPercobaanSaatTerkunciTidakMemperpanjangKunci(): void
    {
        $this->salahMasuk(5);
        $this->db()->exec('UPDATE admin SET locked_until = NOW() + INTERVAL 1 MINUTE');
        $sebelum = $this->dataAdmin()['kunci'];

        $this->salahMasuk(6);

        $this->assertSame($sebelum, $this->dataAdmin()['kunci']);
    }

    public function testBisaMasukSetelahKunciLewat(): void
    {
        $this->salahMasuk(5);
        $this->db()->exec('UPDATE admin SET locked_until = NOW() - INTERVAL 1 SECOND');

        $this->assertDialihkan('/admin', $this->masuk());
        $this->assertSame(['gagal' => 0, 'kunci' => null, 'sisa' => null], $this->dataAdmin());
    }

    public function testHitunganMulaiLagiSetelahKunciLewat(): void
    {
        $this->salahMasuk(5);
        $this->db()->exec('UPDATE admin SET locked_until = NOW() - INTERVAL 1 SECOND');

        $this->salahMasuk(1);

        $this->assertSame(['gagal' => 1, 'kunci' => null, 'sisa' => null], $this->dataAdmin());
    }

    public function testLoginBerhasilMenghapusHitunganGagal(): void
    {
        $this->salahMasuk(4);

        $this->assertDialihkan('/admin', $this->masuk());
        $this->assertSame(0, $this->dataAdmin()['gagal']);
    }

    public function testUsernameLainTidakMenambahHitungan(): void
    {
        $this->masuk('tamu', 'salah');

        $this->assertSame(0, $this->dataAdmin()['gagal']);
    }

    public function testSesiDiamLebihTigaPuluhMenitDiakhiri(): void
    {
        $sesi = $this->sesiMasuk();
        $this->diamkan($sesi, 1801);

        $this->assertDialihkan('/admin/login?sesi=habis', $this->ambil('/admin', $sesi));
        $this->assertDialihkan('/admin/login', $this->ambil('/admin', $sesi));
    }

    public function testPostSetelahSesiHabisTidakDijalankan(): void
    {
        $sesi = $this->sesiMasuk();
        $token = $this->token($this->ambil('/admin', $sesi)[1]);
        $this->diamkan($sesi, 1801);

        $this->assertDialihkan('/admin/login?sesi=habis', $this->kirim('/admin/logout', ['_token' => $token], $sesi));
    }

    public function testAktivitasMemperbaruiBatasSesi(): void
    {
        $sesi = $this->sesiMasuk();
        $this->diamkan($sesi, 1790);

        $this->assertSame(200, $this->ambil('/admin', $sesi)[0]);
        $this->assertGreaterThan(1790, $this->sisaSesi($sesi));
    }

    public function testMelihatSisaSesiTidakMemperpanjang(): void
    {
        $sesi = $this->sesiMasuk();
        $this->diamkan($sesi, 600);

        $this->assertLessThanOrEqual(1200, $this->sisaSesi($sesi));
        $this->assertLessThanOrEqual(1200, $this->sisaSesi($sesi));
    }

    public function testLaporanAktivitasMemperpanjangSesi(): void
    {
        $sesi = $this->sesiMasuk();
        $token = $this->token($this->ambil('/admin', $sesi)[1]);
        $this->diamkan($sesi, 600);

        $this->assertSame(403, $this->kirim('/admin/sesi', ['x' => '1'], $sesi)[0]);
        [$status, $isi] = $this->kirim('/admin/sesi', ['_token' => $token], $sesi);

        $this->assertSame(200, $status);
        $this->assertSame(1800, json_decode($isi, true)['sisa']);
    }

    public function testSisaSesiMenjawab401BilaSesiTidakAda(): void
    {
        $this->assertSame(401, $this->ambil('/admin/sesi')[0]);

        $sesi = $this->sesiMasuk();
        $this->diamkan($sesi, 1801);

        $this->assertSame(401, $this->ambil('/admin/sesi', $sesi)[0]);
    }

    public function testDialogSesiBerakhirDiDashboard(): void
    {
        $dom = $this->parse($this->ambil('/admin', $this->sesiMasuk())[1]);

        $this->assertDialogSesi($dom);
        $this->assertSame(1, $this->jumlah($dom, "//*[@data-sesi='1800']"));
    }

    public function testDialogSesiBerakhirDiHalamanLogin(): void
    {
        $dom = $this->parse($this->ambil('/admin/login?sesi=habis')[1]);

        $this->assertDialogSesi($dom);
        $this->assertSame(0, $this->jumlah($dom, '//*[@data-sesi]'));
        $this->assertSame(0, $this->jumlah($this->parse($this->ambil('/admin/login')[1]), "//dialog[@id='sesi-habis']"));
    }
}
