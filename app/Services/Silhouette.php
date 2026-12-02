<?php

class Silhouette
{
    public static function hitung(array $data, array $label): array
    {
        if (count($data) !== count($label)) {
            throw new InvalidArgumentException('jumlah label harus sama dengan jumlah data');
        }

        $banyak = array_count_values($label);
        if (count($banyak) < 2) {
            throw new InvalidArgumentException('Silhouette butuh minimal 2 cluster');
        }

        $objek = [];
        foreach ($data as $i => $titik) {
            $objek[$i] = self::nilaiObjek($i, $data, $label, $banyak);
        }

        return [
            'objek' => $objek,
            'cluster' => self::rataPerCluster($objek, $label),
            'rata' => array_sum($objek) / count($objek),
        ];
    }

    // s(i) = (b - a) / max(a, b); cluster satu objek bernilai 0
    private static function nilaiObjek(int $i, array $data, array $label, array $banyak): float
    {
        if ($banyak[$label[$i]] === 1) {
            return 0.0;
        }

        $jumlah = array_fill_keys(array_keys($banyak), 0.0);
        foreach ($data as $j => $titik) {
            if ($j !== $i) {
                $jumlah[$label[$j]] += KMeans::jarak($data[$i], $titik);
            }
        }

        $a = $jumlah[$label[$i]] / ($banyak[$label[$i]] - 1);
        $b = INF;
        foreach ($jumlah as $c => $total) {
            if ($c !== $label[$i]) {
                $b = min($b, $total / $banyak[$c]);
            }
        }

        $penyebut = max($a, $b);

        return $penyebut > 0 ? ($b - $a) / $penyebut : 0.0;
    }

    private static function rataPerCluster(array $objek, array $label): array
    {
        $jumlah = [];
        $banyak = [];
        foreach ($objek as $i => $s) {
            $jumlah[$label[$i]] = ($jumlah[$label[$i]] ?? 0.0) + $s;
            $banyak[$label[$i]] = ($banyak[$label[$i]] ?? 0) + 1;
        }
        ksort($jumlah);

        $rata = [];
        foreach ($jumlah as $c => $total) {
            $rata[$c] = $total / $banyak[$c];
        }

        return $rata;
    }
}
