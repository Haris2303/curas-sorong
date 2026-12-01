<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/BacaHtml.php';

class HalamanLoginTest extends TestCase
{
    use BacaHtml;

    private const RINGKASAN = ['kelurahan' => 41, 'distrik' => 10, 'kasus' => 129, 'awal' => 2023, 'akhir' => 2026];

    private function login(bool $gagal = false, array $ringkasan = self::RINGKASAN): DOMXPath
    {
        $respons = halaman('admin/login', [
            'judul' => 'Login Admin', 'css' => ['login'], 'username' => $gagal ? 'admin' : '', 'gagal' => $gagal,
            'ringkasan' => $ringkasan,
        ], 200, 'polos');

        return $this->parse($respons->isi);
    }

    private function angka(DOMXPath $dom): array
    {
        $angka = [];
        foreach ($dom->query("//dl[@class='login-angka']/div") as $butir) {
            $angka[trim($dom->query('dt', $butir)->item(0)->textContent)] = trim($dom->query('dd', $butir)->item(0)->textContent);
        }

        return $angka;
    }

    public function testPanelPengantarSesuaiDesain(): void
    {
        $dom = $this->login();
        $panel = "//div[@class='login-pengantar']";

        $this->assertSame('Atlas Kerawanan Sorong', $this->teks($dom, "$panel//span[@class='merek-nama']"));
        $this->assertSame('Riwayat kasus begal, terbaca per kelurahan.', $this->teks($dom, "$panel//h2"));
        $this->assertSame('Kelola data CURAS dan perbarui peta publik Kota Sorong dengan pengelompokan K-Means.', $this->teks($dom, "$panel//p"));
        $this->assertSame(1, $this->jumlah($dom, "//link[@href='/assets/css/login.css']"));
    }

    public function testAngkaRingkasanDariData(): void
    {
        $this->assertSame(['Kelurahan' => '41', 'Distrik' => '10', 'Kasus 2023–2026' => '129'], $this->angka($this->login()));
    }

    public function testRingkasanSaatBelumAdaRekap(): void
    {
        $dom = $this->login(false, ['kelurahan' => 0, 'distrik' => 0, 'kasus' => 0, 'awal' => null, 'akhir' => null]);

        $this->assertSame(['Kelurahan' => '0', 'Distrik' => '0', 'Kasus tercatat' => '0'], $this->angka($dom));
    }

    public function testPetaIlustrasiBerlapisKedalamanLaut(): void
    {
        $dom = $this->login();
        $peta = "//*[local-name()='svg'][@role='img'][@aria-label='Peta ilustrasi tingkat kerawanan 41 kelurahan']";
        $poligon = "*[local-name()='polygon']";

        $this->assertSame(1, $this->jumlah($dom, $peta));
        foreach (['peta-rendah' => 19, 'peta-sedang' => 14, 'peta-tinggi' => 8] as $kelas => $jumlah) {
            $this->assertSame($jumlah, $this->jumlah($dom, "$peta//$poligon" . "[@class='$kelas']"), $kelas);
        }
        foreach (range(1, 4) as $lapis) {
            $this->assertSame(41, $this->jumlah($dom, "$peta/*[@class='pita pita-$lapis']/$poligon"), "pita $lapis");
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
