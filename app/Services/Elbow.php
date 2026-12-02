<?php

class Elbow
{
    public const K_MAKS = 6;

    // WCSS = jumlah kuadrat jarak tiap data ke centroid clusternya, untuk K = 1..6
    public static function hitung(array $data, int $seed = 42): array
    {
        $hasil = [];

        for ($k = 1; $k <= min(self::K_MAKS, count($data)); $k++) {
            $km = KMeans::jalankan($data, $k, $seed);
            $hasil[$k] = self::wcss($data, $km['label'], $km['pusat']);
        }

        return $hasil;
    }

    private static function wcss(array $data, array $label, array $pusat): float
    {
        $jumlah = 0.0;
        foreach ($data as $i => $titik) {
            $jumlah += KMeans::jarakKuadrat($titik, $pusat[$label[$i]]);
        }

        return $jumlah;
    }
}
