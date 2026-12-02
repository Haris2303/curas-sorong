<?php

class Penyederhana
{
    // 0,00005 derajat sekitar 5,5 m, tidak terlihat pada peta tingkat kelurahan
    public const TOLERANSI = 0.00005;
    private const DESIMAL = 5;

    // polygon: daftar cincin (luar lalu lubang), tiap titik [x, y]
    public static function polygon(array $polygon, float $toleransi = self::TOLERANSI): array
    {
        $hasil = [];
        foreach ($polygon as $urutan => $cincin) {
            $sederhana = self::cincin($cincin, $toleransi);
            // cincin luar selalu dipertahankan, lubang yang menciut dibuang
            if ($urutan === 0 || (count($sederhana) >= 4 && !self::terlaluKecil($sederhana, $toleransi))) {
                $hasil[] = $sederhana;
            }
        }

        return $hasil;
    }

    private static function cincin(array $titik, float $toleransi): array
    {
        $bulat = array_map(fn ($t) => [round($t[0], self::DESIMAL), round($t[1], self::DESIMAL)], $titik);
        if (count($bulat) <= 4) {
            return $bulat;
        }

        $sederhana = self::douglasPeucker($bulat, $toleransi);

        return count($sederhana) >= 4 ? $sederhana : $bulat;
    }

    private static function terlaluKecil(array $cincin, float $toleransi): bool
    {
        $x = array_column($cincin, 0);
        $y = array_column($cincin, 1);

        return max($x) - min($x) <= $toleransi && max($y) - min($y) <= $toleransi;
    }

    // iteratif agar cincin dengan puluhan ribu titik tidak menghabiskan tumpukan rekursi
    private static function douglasPeucker(array $titik, float $toleransi): array
    {
        $akhir = count($titik) - 1;
        $simpan = [0 => true, $akhir => true];
        $tumpukan = [[0, $akhir]];

        while ($tumpukan) {
            [$awal, $ujung] = array_pop($tumpukan);
            $jauh = 0.0;
            $indeks = -1;
            for ($i = $awal + 1; $i < $ujung; $i++) {
                $jarak = self::jarak($titik[$i], $titik[$awal], $titik[$ujung]);
                if ($jarak > $jauh) {
                    $jauh = $jarak;
                    $indeks = $i;
                }
            }
            if ($indeks !== -1 && $jauh > $toleransi) {
                $simpan[$indeks] = true;
                $tumpukan[] = [$awal, $indeks];
                $tumpukan[] = [$indeks, $ujung];
            }
        }

        ksort($simpan);

        return array_map(fn ($i) => $titik[$i], array_keys($simpan));
    }

    // jarak titik ke ruas garis a-b
    private static function jarak(array $p, array $a, array $b): float
    {
        $dx = $b[0] - $a[0];
        $dy = $b[1] - $a[1];
        $panjang = $dx * $dx + $dy * $dy;
        if ($panjang == 0.0) {
            return hypot($p[0] - $a[0], $p[1] - $a[1]);
        }
        $t = max(0, min(1, (($p[0] - $a[0]) * $dx + ($p[1] - $a[1]) * $dy) / $panjang));

        return hypot($p[0] - ($a[0] + $t * $dx), $p[1] - ($a[1] + $t * $dy));
    }
}
