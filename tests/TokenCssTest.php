<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TokenCssTest extends TestCase
{
    private const AKAR = __DIR__ . '/..';
    private const TOKEN = self::AKAR . '/public/assets/css/tokens.css';

    private const PROPERTI_WARNA = '/^(color|background(-color|-image)?|border(-(top|right|bottom|left))?(-color)?'
        . '|outline(-color)?|fill|stroke|box-shadow|text-shadow|caret-color|accent-color|text-decoration-color)$/';

    private const KATA_BOLEH = ['transparent', 'currentcolor', 'inherit', 'initial', 'unset', 'none',
        'solid', 'dashed', 'dotted', 'inset', 'color-mix', 'in', 'srgb'];

    private function pelanggaran(string $css): array
    {
        $css = preg_replace('~/\*.*?\*/~s', '', $css);
        preg_match_all('/([\w-]+)\s*:\s*([^;{}]+)(?=[;}])/', $css, $deklarasi, PREG_SET_ORDER);

        $salah = [];
        foreach ($deklarasi as [, $properti, $nilai]) {
            $nilai = strtolower(trim($nilai));
            $warnaLiteral = preg_match('/#[0-9a-f]{3,8}\b|\b(rgba?|hsla?|hwb|lab|lch|oklab|oklch)\(/', $nilai);

            if (in_array($properti, ['font', 'font-family'], true)) {
                $warnaLiteral = !preg_match('/^(var\(--[\w-]+\)|inherit)$/', $nilai);
            } elseif (preg_match(self::PROPERTI_WARNA, $properti)) {
                $sisa = preg_replace('/var\(--[\w-]+\)|-?\d*\.?\d+(px|em|rem|%)?/', ' ', $nilai);
                preg_match_all('/[a-z][a-z-]*/', $sisa, $kata);
                $warnaLiteral = $warnaLiteral || array_diff($kata[0], self::KATA_BOLEH);
            }

            if ($warnaLiteral) {
                $salah[] = "$properti: $nilai";
            }
        }

        return $salah;
    }

    public static function cssTerlarang(): array
    {
        return [
            ['a { color: #fff; }'],
            ['a { color: white }'],
            ['a { background: rgb(0, 0, 0); }'],
            ['a { border-bottom: 1px solid red; }'],
            ['a { box-shadow: 0 1px 2px hsl(0 0% 0%); }'],
            ['a { color: var(--primary, blue); }'],
            ['a { --lokal: #123456; }'],
            ['a { font-family: Arial; }'],
            ['a { font: 400 14px/20px Roboto, sans-serif; }'],
        ];
    }

    #[DataProvider('cssTerlarang')]
    public function testPemeriksaMenangkapNilaiLiteral(string $css): void
    {
        $this->assertCount(1, $this->pelanggaran($css));
    }

    public function testPemeriksaMeloloskanVariabel(): void
    {
        $css = 'a:hover, a:focus { color: var(--primary); background: color-mix(in srgb, var(--error) 10%, var(--background)); }
            @media (max-width: 640px) { b { border: 1px solid var(--border); font: var(--type-body); font-family: inherit } }
            /* color: red; */ c { outline: none; box-shadow: var(--elevation-1); border-radius: 50% }';

        $this->assertSame([], $this->pelanggaran($css));
    }

    public function testCssSelainTokenTanpaWarnaDanFontLiteral(): void
    {
        $berkas = array_diff(glob(self::AKAR . '/public/assets/css/*.css'), [self::AKAR . '/public/assets/css/tokens.css']);
        $this->assertNotEmpty($berkas);

        foreach ($berkas as $file) {
            $this->assertSame([], $this->pelanggaran(file_get_contents($file)), basename($file));
        }
    }

    public function testViewTanpaStyleInlineDanWarnaLiteral(): void
    {
        foreach (glob(self::AKAR . '/app/Views/*/*.php') as $file) {
            $this->assertDoesNotMatchRegularExpression(
                '/<style|\sstyle\s*=|\s(fill|stroke|color|bgcolor)="(?!none"|currentColor")|#[0-9a-fA-F]{6}\b/',
                file_get_contents($file),
                basename($file)
            );
        }
    }

    public function testSemuaVariabelYangDipakaiTerdefinisi(): void
    {
        preg_match_all('/(--[\w-]+)\s*:/', file_get_contents(self::TOKEN), $ada);

        foreach (glob(self::AKAR . '/public/assets/css/*.css') as $file) {
            preg_match_all('/var\((--[\w-]+)/', file_get_contents($file), $dipakai);
            $this->assertSame([], array_values(array_diff($dipakai[1], $ada[1])), basename($file));
        }
    }

    public function testSemuaWarnaDesignAdaDiToken(): void
    {
        preg_match_all('/#[0-9A-F]{6}\b/i', file_get_contents(self::AKAR . '/DESIGN.md'), $desain);
        preg_match_all('/#[0-9A-F]{6}\b/i', file_get_contents(self::TOKEN), $token);

        $hilang = array_diff(array_map('strtoupper', $desain[0]), array_map('strtoupper', $token[0]));

        $this->assertSame([], array_values(array_unique($hilang)));
    }
}
