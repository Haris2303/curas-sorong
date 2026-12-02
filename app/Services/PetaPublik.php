<?php

class PetaPublik
{
    private const KATEGORI = ['Tinggi', 'Sedang', 'Rendah'];

    // baris: id, nama, distrik, kategori, geometri; rekap: baris rekap_curas; tahun: tahun dan bulan data
    public static function susun(array $baris, array $rekap, array $tahun, bool $adaHasil): array
    {
        $tahun = array_values($tahun);
        $perKelurahan = [];
        foreach ($rekap as $r) {
            $perKelurahan[$r['kelurahan_id']][$r['tahun']] = $r;
        }

        $ringkasan = array_fill_keys(self::KATEGORI, 0) + ['total' => count($baris)];
        $fitur = [];
        foreach ($baris as $b) {
            if (isset($ringkasan[$b['kategori']])) {
                $ringkasan[$b['kategori']]++;
            }
            $geometri = self::bacaGeometri($b['geometri']);
            if ($geometri) {
                $fitur[] = [
                    'type' => 'Feature',
                    'geometry' => $geometri,
                    'properties' => [
                        'nama' => $b['nama'],
                        'distrik' => $b['distrik'],
                        'kategori' => $b['kategori'],
                        'kasus' => self::kasusPerTahun($perKelurahan[$b['id']] ?? [], $tahun),
                    ],
                ];
            }
        }

        return [
            'type' => 'FeatureCollection',
            'ada_hasil' => $adaHasil,
            'tahun' => array_map(fn ($t) => ['tahun' => $t['tahun'], 'berjalan' => $t['bulan'] < 12], $tahun),
            'ringkasan' => $ringkasan,
            'features' => $fitur,
        ];
    }

    private static function kasusPerTahun(array $rekapKelurahan, array $tahun): array
    {
        return array_map(function ($t) use ($rekapKelurahan) {
            $r = $rekapKelurahan[$t['tahun']] ?? null;
            $jumlah = (int) ($r['jumlah_kasus'] ?? 0);
            $bulan = (int) ($r['bulan_data'] ?? $t['bulan']);

            return [
                'tahun' => $t['tahun'],
                'jumlah' => $jumlah,
                'berjalan' => $bulan < 12,
                'setaraTahun' => round(Annualizer::hitung($jumlah, $bulan), 2),
            ];
        }, $tahun);
    }

    private static function bacaGeometri(?string $json): ?array
    {
        $geometri = $json === null ? null : json_decode($json, true);
        $sah = is_array($geometri)
            && in_array($geometri['type'] ?? null, ['Polygon', 'MultiPolygon'], true)
            && !empty($geometri['coordinates']);

        return $sah ? $geometri : null;
    }
}
