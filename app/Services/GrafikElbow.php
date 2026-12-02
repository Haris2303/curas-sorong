<?php

class GrafikElbow
{
    private const X_AWAL = 64;
    private const JARAK_X = 78;
    private const Y_NOL = 212;
    private const Y_ATAS = 40;

    // koordinat SVG (viewBox 520 x 280) untuk titik, garis, dan tick sumbu WCSS
    public static function hitung(array $elbow): array
    {
        if (!$elbow) {
            return ['tick' => [], 'titik' => [], 'garis' => ''];
        }

        $maks = max($elbow);
        $langkah = self::langkahBulat($maks / 3);
        $jumlahTick = max(1, (int) ceil(round($maks / $langkah, 9)));
        $atas = $jumlahTick * $langkah;
        $yDari = fn (float $nilai) => round(self::Y_NOL - $nilai / $atas * (self::Y_NOL - self::Y_ATAS), 1);

        $tick = [];
        for ($i = 0; $i <= $jumlahTick; $i++) {
            $nilai = round($i * $langkah, 10);
            $tick[] = ['nilai' => $nilai, 'y' => $yDari($nilai)];
        }

        $titik = [];
        $urutan = 0;
        foreach ($elbow as $k => $nilai) {
            $titik[] = ['k' => (int) $k, 'nilai' => (float) $nilai, 'x' => (float) (self::X_AWAL + $urutan++ * self::JARAK_X), 'y' => $yDari($nilai)];
        }

        return [
            'tick' => $tick,
            'titik' => $titik,
            'garis' => implode(' ', array_map(fn ($t) => $t['x'] . ',' . $t['y'], $titik)),
        ];
    }

    // 1, 2, 5, atau 10 dikali pangkat sepuluh
    private static function langkahBulat(float $mentah): float
    {
        if ($mentah <= 0) {
            return 1.0;
        }

        $pangkat = 10 ** floor(log10($mentah));
        $f = $mentah / $pangkat;
        $bagus = $f <= 1 ? 1 : ($f <= 2 ? 2 : ($f <= 5 ? 5 : 10));

        return $bagus * $pangkat;
    }
}
