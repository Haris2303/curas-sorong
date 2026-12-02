<?php

class KMeans
{
    public const ITERASI_MAKS = 300;
    private const NAMA_KATEGORI = ['Rendah', 'Sedang', 'Tinggi'];

    public static function jarakKuadrat(array $a, array $b): float
    {
        $jumlah = 0.0;
        foreach ($a as $i => $nilai) {
            $jumlah += ($nilai - $b[$i]) ** 2;
        }

        return $jumlah;
    }

    public static function jarak(array $a, array $b): float
    {
        return sqrt(self::jarakKuadrat($a, $b));
    }

    // P(x) = D(x)^2 dibagi jumlah D^2, D = jarak ke pusat terdekat
    public static function peluangPusat(array $data, array $pusat): array
    {
        $d2 = array_map(fn ($titik) => self::jarakKuadrat($titik, $pusat[self::terdekat($titik, $pusat)]), $data);
        $total = array_sum($d2);

        return array_map(fn ($nilai) => $total > 0 ? $nilai / $total : 0.0, $d2);
    }

    public static function pilihPusatAwal(array $data, int $k, int $seed): array
    {
        mt_srand($seed);
        $dipilih = [mt_rand(0, count($data) - 1)];

        while (count($dipilih) < $k) {
            $pusat = array_map(fn ($i) => $data[$i], $dipilih);
            $dipilih[] = self::undiBerbobot(self::peluangPusat($data, $pusat), $dipilih);
        }

        return array_map(fn ($i) => $data[$i], $dipilih);
    }

    public static function tetapkan(array $data, array $pusat): array
    {
        return array_map(fn ($titik) => self::terdekat($titik, $pusat), $data);
    }

    public static function perbaruiPusat(array $data, array $label, array $pusat): array
    {
        $k = count($pusat);
        $jumlah = array_fill(0, $k, array_fill(0, count($data[0]), 0.0));
        $banyak = array_fill(0, $k, 0);

        foreach ($data as $i => $titik) {
            $banyak[$label[$i]]++;
            foreach ($titik as $d => $nilai) {
                $jumlah[$label[$i]][$d] += $nilai;
            }
        }

        foreach ($jumlah as $j => $baris) {
            $jumlah[$j] = $banyak[$j] > 0
                ? array_map(fn ($nilai) => $nilai / $banyak[$j], $baris)
                : $pusat[$j];
        }

        return $jumlah;
    }

    // urutkan pusat menurut jumlah keempat komponennya: terkecil Rendah, terbesar Tinggi
    public static function kategori(array $pusat): array
    {
        $skor = array_map('array_sum', $pusat);
        asort($skor);

        $hasil = [];
        foreach (array_keys($skor) as $urutan => $j) {
            $hasil[$j] = self::NAMA_KATEGORI[$urutan];
        }
        ksort($hasil);

        return $hasil;
    }

    public static function jalankan(array $data, int $k, int $seed = 42, ?array $pusatAwal = null, int $maks = self::ITERASI_MAKS): array
    {
        if ($k < 1 || $k > count($data)) {
            throw new InvalidArgumentException('K harus antara 1 dan jumlah data');
        }

        $pusat = $pusatAwal ?? self::pilihPusatAwal($data, $k, $seed);
        $label = null;
        $iterasi = 0;

        while ($iterasi < $maks) {
            $iterasi++;
            $baru = self::isiClusterKosong($data, self::tetapkan($data, $pusat), $pusat);
            if ($baru === $label) {
                break;
            }
            $label = $baru;
            $pusat = self::perbaruiPusat($data, $label, $pusat);
        }

        return [
            'label' => $label,
            'pusat' => $pusat,
            'iterasi' => $iterasi,
            'kategori' => count($pusat) === 3 ? self::kategori($pusat) : null,
        ];
    }

    private static function terdekat(array $titik, array $pusat): int
    {
        $terbaik = 0;
        $minimum = INF;
        foreach ($pusat as $j => $p) {
            $d2 = self::jarakKuadrat($titik, $p);
            if ($d2 < $minimum) {
                $minimum = $d2;
                $terbaik = $j;
            }
        }

        return $terbaik;
    }

    private static function undiBerbobot(array $peluang, array $sudahDipilih): int
    {
        $batas = mt_rand() / mt_getrandmax() * array_sum($peluang);
        $kumulatif = 0.0;
        $terakhir = 0;

        foreach ($peluang as $i => $p) {
            if ($p <= 0 || in_array($i, $sudahDipilih, true)) {
                continue;
            }
            $kumulatif += $p;
            $terakhir = $i;
            if ($kumulatif >= $batas) {
                return $i;
            }
        }

        return $terakhir;
    }

    // cluster kosong mengambil titik yang paling jauh dari pusatnya sendiri
    private static function isiClusterKosong(array $data, array $label, array $pusat): array
    {
        $banyak = array_count_values($label);

        foreach (array_keys($pusat) as $j) {
            if (isset($banyak[$j])) {
                continue;
            }
            $i = self::titikTerjauh($data, $label, $pusat, $banyak);
            $banyak[$label[$i]]--;
            $label[$i] = $j;
            $banyak[$j] = 1;
        }

        return $label;
    }

    // hanya dari cluster beranggota lebih dari satu agar cluster lain tidak jadi kosong
    private static function titikTerjauh(array $data, array $label, array $pusat, array $banyak): int
    {
        $terjauh = 0;
        $maksimum = -1.0;
        foreach ($data as $i => $titik) {
            if ($banyak[$label[$i]] < 2) {
                continue;
            }
            $d2 = self::jarakKuadrat($titik, $pusat[$label[$i]]);
            if ($d2 > $maksimum) {
                $maksimum = $d2;
                $terjauh = $i;
            }
        }

        return $terjauh;
    }
}
