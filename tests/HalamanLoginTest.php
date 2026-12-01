<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/BacaHtml.php';

class HalamanLoginTest extends TestCase
{
    use BacaHtml;

    private function login(bool $gagal = false): DOMXPath
    {
        $respons = halaman('admin/login', [
            'judul' => 'Login Admin', 'css' => ['login'], 'username' => $gagal ? 'admin' : '', 'gagal' => $gagal,
        ], 200, 'polos');

        return $this->parse($respons->isi);
    }

    public function testPanelPengantarSesuaiDesain(): void
    {
        $dom = $this->login();
        $panel = "//div[@class='login-panel']";

        $this->assertSame('Atlas Kerawanan Sorong', $this->teks($dom, "$panel//span[@class='merek-nama']"));
        $this->assertSame('Peta kerawanan begal per kelurahan, Kota Sorong', $this->teks($dom, "$panel//h2"));
        $this->assertSame('Kelola data kasus CURAS dari Polresta Sorong Kota dan jalankan pengelompokan K-Means untuk memperbarui peta publik.', $this->teks($dom, "$panel//p"));
        $this->assertSame(1, $this->jumlah($dom, "//link[@href='/assets/css/login.css']"));
    }

    public function testPetaIlustrasiEmpatPuluhSatuPoligon(): void
    {
        $dom = $this->login();
        $peta = "//*[local-name()='svg'][@role='img'][@aria-label='Peta ilustrasi tingkat kerawanan 41 kelurahan']";

        $this->assertSame(1, $this->jumlah($dom, $peta));
        foreach (['peta-rendah' => 19, 'peta-sedang' => 14, 'peta-tinggi' => 8, 'peta-sorot' => 1] as $kelas => $jumlah) {
            $this->assertSame($jumlah, $this->jumlah($dom, "$peta/*[local-name()='polygon'][@class='$kelas']"), $kelas);
        }
    }

    public function testFormSesuaiDesain(): void
    {
        $dom = $this->login();

        $this->assertSame('Masuk Admin', $this->teks($dom, '//form//h1'));
        $this->assertSame('Hanya untuk pengelola data sistem.', $this->teks($dom, '//form//p'));
        $this->assertSame(1, $this->jumlah($dom, "//input[@name='username'][@placeholder='Masukkan username']"));
        $this->assertSame(1, $this->jumlah($dom, "//input[@name='password'][@placeholder='Masukkan kata sandi']"));
        $this->assertSame('Masuk', $this->teks($dom, '//form//button'));
        $this->assertSame('Kembali ke peta', $this->teks($dom, "//form//a[@href='/']"));
        $this->assertSame(0, $this->jumlah($dom, "//*[@aria-invalid] | //*[@role='alert']"));
    }

    public function testKeadaanGagalSesuaiDesain(): void
    {
        $dom = $this->login(true);

        $this->assertSame('Username atau kata sandi salah', $this->teks($dom, "//form//div[@role='alert']//b"));
        $this->assertSame('Periksa kembali data Anda. Setelah 5 kali gagal, akun dikunci selama 15 menit.', $this->teks($dom, "//div[@class='alert-isi']/span"));
        $this->assertSame(2, $this->jumlah($dom, "//input[@aria-invalid='true'][@aria-describedby='pesan-login']"));
        $this->assertSame(1, $this->jumlah($dom, "//div[@id='pesan-login']/div[@role='alert']"));
        $this->assertSame('admin', $dom->query("//input[@name='username']")->item(0)->getAttribute('value'));
    }
}
