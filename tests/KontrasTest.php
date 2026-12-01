<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KontrasTest extends TestCase
{
    private function warna(string $nama): array
    {
        $token = file_get_contents(__DIR__ . '/../public/assets/css/tokens.css');
        $this->assertSame(1, preg_match("/--$nama:\s*(#[0-9A-Fa-f]{6}|rgba\([^)]+\));/", $token, $cocok), "token --$nama");

        if ($cocok[1][0] === '#') {
            return [...array_map('hexdec', str_split(substr($cocok[1], 1), 2)), 1.0];
        }

        return array_map('floatval', explode(',', substr($cocok[1], 5, -1)));
    }

    private function tumpuk(array $bawah, array $atas): array
    {
        $alfa = $atas[3];

        return [...array_map(fn ($i) => $atas[$i] * $alfa + $bawah[$i] * (1 - $alfa), [0, 1, 2]), 1.0];
    }

    private function terang(array $warna): float
    {
        $kanal = array_map(function (float $nilai): float {
            $nilai /= 255;

            return $nilai <= 0.04045 ? $nilai / 12.92 : (($nilai + 0.055) / 1.055) ** 2.4;
        }, array_slice($warna, 0, 3));

        return 0.2126 * $kanal[0] + 0.7152 * $kanal[1] + 0.0722 * $kanal[2];
    }

    // latar ditulis dari lapisan terbawah; "nama@0.6" berarti token dengan opasitas 0,6
    public static function pasanganTeks(): array
    {
        $kaca = ['app-deep', 'glass'];
        $kartuLogin = ['sea-deep', 'glass-strong'];

        return [
            'teks utama di kaca' => ['text-primary', $kaca],
            'teks sekunder di kaca' => ['text-secondary', $kaca],
            'tautan aktif di kaca' => ['primary', $kaca],
            'teks sekunder di kolom cari' => ['text-secondary', [...$kaca, 'surface']],
            'galat isian di kaca' => ['error-field-text', $kaca],
            'tombol primer' => ['on-primary', ['primary']],
            'tombol primer disorot' => ['on-primary', ['primary-hover']],
            'tombol bahaya' => ['on-primary', ['error']],
            'chip terpilih' => ['background', ['text-primary']],
            'badge tinggi' => ['tinggi-text', [...$kaca, 'tinggi-tint']],
            'badge sedang' => ['sedang-text', [...$kaca, 'sedang-tint']],
            'badge rendah' => ['rendah-text', [...$kaca, 'rendah-tint']],
            'pesan sukses' => ['success-text', ['success-bg']],
            'pesan peringatan' => ['warning-text', ['warning-bg']],
            'pesan galat' => ['error-text', ['error-bg']],
            'pesan info' => ['info-text', ['info-bg']],
            'kartu login teks sekunder' => ['text-secondary', $kartuLogin],
            'kartu login tautan' => ['primary', $kartuLogin],
            'pengantar login di atas peta' => ['on-sea-muted', ['sea-mid', 'sedang@0.62', 'veil@0.47']],
        ];
    }

    #[DataProvider('pasanganTeks')]
    public function testKontrasTeksMinimalEmpatKomaLima(string $teks, array $lapisan): void
    {
        $latar = [255, 255, 255, 1.0];
        foreach ($lapisan as $nama) {
            [$token, $opasitas] = explode('@', "$nama@");
            $warna = $this->warna($token);
            if ($opasitas !== '') {
                $warna[3] = (float) $opasitas;
            }
            $latar = $this->tumpuk($latar, $warna);
        }

        $a = $this->terang($this->tumpuk($latar, $this->warna($teks)));
        $b = $this->terang($latar);
        $rasio = (max($a, $b) + 0.05) / (min($a, $b) + 0.05);

        $this->assertGreaterThanOrEqual(4.5, $rasio, sprintf('rasio %.2f', $rasio));
    }
}
