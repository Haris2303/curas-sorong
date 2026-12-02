<?php

class MinMaxNormalizer
{
    // tiap kolom: (x - min) / (max - min); kolom konstan menjadi 0
    public static function minMax(array $baris): array
    {
        if ($baris === []) {
            return [];
        }

        $jumlahKolom = count($baris[0]);
        $hasil = $baris;

        for ($j = 0; $j < $jumlahKolom; $j++) {
            $kolom = array_column($baris, $j);
            $min = min($kolom);
            $selisih = max($kolom) - $min;

            foreach ($baris as $i => $isi) {
                $hasil[$i][$j] = $selisih == 0 ? 0.0 : ($isi[$j] - $min) / $selisih;
            }
        }

        return $hasil;
    }
}
