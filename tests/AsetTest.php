<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AsetTest extends TestCase
{
    private const AKAR = __DIR__ . '/..';
    private const LEAFLET = self::AKAR . '/public/assets/vendor/leaflet';

    // hash SRI resmi dari halaman unduhan Leaflet 1.9.4
    public static function berkasLeaflet(): array
    {
        return [
            ['leaflet.js', '20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo='],
            ['leaflet.css', 'p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY='],
        ];
    }

    #[DataProvider('berkasLeaflet')]
    public function testLeafletAsliVersi194(string $nama, string $hash): void
    {
        $file = self::LEAFLET . "/$nama";

        $this->assertFileExists($file);
        $this->assertSame($hash, base64_encode(hash_file('sha256', $file, true)));
    }

    public function testGambarLeafletLengkap(): void
    {
        foreach (['layers', 'layers-2x', 'marker-icon', 'marker-icon-2x', 'marker-shadow'] as $gambar) {
            $this->assertFileExists(self::LEAFLET . "/images/$gambar.png");
        }
        $this->assertFileExists(self::LEAFLET . '/LICENSE');
    }

    public static function berkasFont(): array
    {
        return [
            ['roboto-latin-400-normal.woff2'],
            ['roboto-latin-500-normal.woff2'],
            ['roboto-latin-700-normal.woff2'],
            ['roboto-mono-latin-400-normal.woff2'],
        ];
    }

    #[DataProvider('berkasFont')]
    public function testFontLokalDipakaiToken(string $nama): void
    {
        $file = self::AKAR . "/public/assets/fonts/$nama";

        $this->assertFileExists($file);
        $this->assertSame('wOF2', file_get_contents($file, false, null, 0, 4));
        $this->assertStringContainsString(
            "url('../fonts/$nama')",
            file_get_contents(self::AKAR . '/public/assets/css/tokens.css')
        );
    }

    public function testTidakAdaAsetDariCdn(): void
    {
        $berkas = array_merge(
            glob(self::AKAR . '/app/Views/*/*.php'),
            glob(self::AKAR . '/public/assets/css/*.css'),
            glob(self::AKAR . '/public/assets/js/*.js')
        );
        $this->assertNotEmpty($berkas);

        foreach ($berkas as $file) {
            $this->assertDoesNotMatchRegularExpression(
                '~(src=|href=|url\(|@import\s|from\s|import\()\s*["\']?(https?:)?//~i',
                file_get_contents($file),
                basename($file) . ' memuat aset dari luar'
            );
        }
    }
}
