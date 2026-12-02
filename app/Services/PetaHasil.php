<?php

class PetaHasil
{
    public const LEBAR = 1000;
    public const TINGGI = 700;
    public const PINGGIR = 24;

    // wilayah: nama, kategori, geometri (JSON Polygon atau MultiPolygon); hasil: nama, kategori, d untuk path SVG
    public static function hitung(array $wilayah): array
    {
        $daftar = [];
        foreach ($wilayah as $w) {
            $poligon = self::bacaPoligon($w['geometri']);
            if ($poligon) {
                $daftar[] = ['nama' => $w['nama'], 'kategori' => $w['kategori'], 'poligon' => $poligon];
            }
        }
        if (!$daftar) {
            return [];
        }

        $proyeksi = self::buatProyeksi($daftar);

        return array_map(fn ($w) => [
            'nama' => $w['nama'],
            'kategori' => $w['kategori'],
            'd' => self::path($w['poligon'], $proyeksi),
        ], $daftar);
    }

    // daftar cincin; null bila bukan Polygon atau MultiPolygon yang sah
    private static function bacaPoligon(string $json): ?array
    {
        $geometri = json_decode($json, true);
        $tipe = $geometri['type'] ?? null;
        $koordinat = $geometri['coordinates'] ?? null;
        if (!is_array($koordinat) || !in_array($tipe, ['Polygon', 'MultiPolygon'], true)) {
            return null;
        }

        $cincin = [];
        foreach ($tipe === 'Polygon' ? [$koordinat] : $koordinat as $poligon) {
            foreach ($poligon as $lingkar) {
                if (self::sahCincin($lingkar)) {
                    $cincin[] = $lingkar;
                }
            }
        }

        return $cincin ?: null;
    }

    private static function sahCincin(mixed $lingkar): bool
    {
        if (!is_array($lingkar) || count($lingkar) < 3) {
            return false;
        }
        foreach ($lingkar as $titik) {
            if (!is_array($titik) || !isset($titik[0], $titik[1]) || !is_numeric($titik[0]) || !is_numeric($titik[1])) {
                return false;
            }
        }

        return true;
    }

    private static function buatProyeksi(array $daftar): array
    {
        $bujur = [];
        $lintang = [];
        foreach ($daftar as $w) {
            foreach ($w['poligon'] as $lingkar) {
                $bujur = array_merge($bujur, array_column($lingkar, 0));
                $lintang = array_merge($lintang, array_column($lingkar, 1));
            }
        }

        $minX = min($bujur);
        $maksY = max($lintang);
        $kosinus = cos(deg2rad((min($lintang) + $maksY) / 2));
        $lebar = max((max($bujur) - $minX) * $kosinus, 1e-9);
        $tinggi = max($maksY - min($lintang), 1e-9);
        $skala = min((self::LEBAR - 2 * self::PINGGIR) / $lebar, (self::TINGGI - 2 * self::PINGGIR) / $tinggi);

        return [
            'minX' => $minX, 'maksY' => $maksY, 'kosinus' => $kosinus, 'skala' => $skala,
            'geserX' => (self::LEBAR - $lebar * $skala) / 2,
            'geserY' => (self::TINGGI - $tinggi * $skala) / 2,
        ];
    }

    private static function path(array $cincin, array $p): string
    {
        $d = '';
        foreach ($cincin as $lingkar) {
            $titik = array_map(
                fn ($t) => round($p['geserX'] + ($t[0] - $p['minX']) * $p['kosinus'] * $p['skala'], 1)
                    . ',' . round($p['geserY'] + ($p['maksY'] - $t[1]) * $p['skala'], 1),
                $lingkar
            );
            $d .= 'M' . implode('L', $titik) . 'Z';
        }

        return $d;
    }
}
