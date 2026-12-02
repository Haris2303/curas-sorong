<?php

// php bin/cluster.php [--k=3] [--seed=42] [--sampel]
require_once __DIR__ . '/../app/bootstrap.php';

const PEMAKAIAN = "Pemakaian: php bin/cluster.php [--k=3] [--seed=42] [--sampel]\n"
    . "  --k       jumlah cluster, 1 sampai 6 (bawaan 3)\n"
    . "  --seed    benih K-Means++ (bawaan 42)\n"
    . "  --sampel  pakai 5 kelurahan contoh Tabel 3.3 proposal, bukan database\n";

function bacaArgumen(array $argv): ?array
{
    $opsi = ['k' => 3, 'seed' => 42, 'sampel' => false];

    foreach (array_slice($argv, 1) as $arg) {
        if ($arg === '--sampel') {
            $opsi['sampel'] = true;
        } elseif (preg_match('/^--k=(\d+)$/', $arg, $cocok) && $cocok[1] >= 1 && $cocok[1] <= Elbow::K_MAKS) {
            $opsi['k'] = (int) $cocok[1];
        } elseif (preg_match('/^--seed=(-?\d+)$/', $arg, $cocok)) {
            $opsi['seed'] = (int) $cocok[1];
        } else {
            return null;
        }
    }

    return $opsi;
}

// Tabel 3.3: X1 sampai X3 apa adanya, X4 dari kasus 2026 dalam 10 bulan
function dataSampel(): array
{
    $tabel = [
        'Kelurahan A' => [4, 3, 3, 3],
        'Kelurahan B' => [3, 3, 2, 2],
        'Kelurahan C' => [1, 1, 1, 1],
        'Kelurahan D' => [0, 1, 0, 0],
        'Kelurahan E' => [2, 2, 1, 2],
    ];

    $data = ['kelurahan' => [], 'rekap' => []];
    $id = 0;
    foreach ($tabel as $nama => $kasus) {
        $id++;
        $data['kelurahan'][$id] = ['nama' => $nama, 'ada_batas' => 1];
        foreach ([2023, 2024, 2025, 2026] as $i => $tahun) {
            $data['rekap'][$id][$tahun] = ['jumlah_kasus' => $kasus[$i], 'bulan_data' => $tahun === 2026 ? 10 : 12];
        }
    }

    return $data;
}

function angka(float $nilai): string
{
    return rtrim(rtrim(sprintf('%.4f', $nilai), '0'), '.');
}

function cetakRingkasan(array $data, array $h, array $opsi): void
{
    $km = $h['km'];
    $kategori = fn (int $j) => $km['kategori'][$j] ?? '-';

    echo "Ringkasan clustering CURAS Kota Sorong\n";
    printf("%-10s : %s\n", 'Sumber', $opsi['sampel'] ? 'sampel Tabel 3.3 proposal' : 'database');
    printf("%-10s : %d\n", 'K', $opsi['k']);
    printf("%-10s : %d\n", 'Seed', $opsi['seed']);
    printf("%-10s : %d\n", 'Kelurahan', count($data['kelurahan']));
    printf("%-10s : %d\n", 'Iterasi', $km['iterasi']);
    printf("Silhouette keseluruhan : %.4f\n\n", $h['sil']['rata']);

    echo "Centroid ternormalisasi\n";
    printf("%-8s %-9s %-7s %-7s %-7s %-7s %-7s\n", 'Cluster', 'Kategori', 'Jumlah', 'N1', 'N2', 'N3', 'N4');
    $jumlah = array_count_values($km['label']);
    foreach ($km['pusat'] as $j => $pusat) {
        printf("%-8d %-9s %-7d %s\n", $j + 1, $kategori($j), $jumlah[$j] ?? 0, implode(' ', array_map(fn ($n) => sprintf('%-7.4f', $n), $pusat)));
    }

    echo "\nElbow (WCSS)\n";
    foreach ($h['elbow'] as $k => $wcss) {
        printf("K=%d  %.4f\n", $k, $wcss);
    }

    echo "\nSilhouette per cluster\n";
    foreach ($h['sil']['cluster'] as $j => $s) {
        printf("Cluster %d  %.4f\n", $j + 1, $s);
    }

    cetakTabelKelurahan($data, $h, $kategori);
}

function cetakTabelKelurahan(array $data, array $h, callable $kategori): void
{
    echo "\nHasil per kelurahan\n";
    $lebar = max(array_map(fn ($kel) => strlen($kel['nama']), $data['kelurahan']));
    printf("%-{$lebar}s %-6s %-6s %-6s %-6s %-6s %-6s %-6s %-6s %-7s %-9s %s\n", 'Kelurahan', 'X1', 'X2', 'X3', 'X4', 'N1', 'N2', 'N3', 'N4', 'Cluster', 'Kategori', 'Silhouette');

    foreach ($h['id'] as $i => $id) {
        $j = $h['km']['label'][$i];
        printf(
            "%-{$lebar}s %s %s %-7d %-9s %.4f\n",
            $data['kelurahan'][$id]['nama'],
            implode(' ', array_map(fn ($x) => sprintf('%-6s', angka($x)), $h['mentah'][$i])),
            implode(' ', array_map(fn ($n) => sprintf('%-6.4f', $n), $h['norm'][$i])),
            $j + 1,
            $kategori($j),
            $h['sil']['objek'][$i]
        );
    }
}

$opsi = bacaArgumen($argv);
if ($opsi === null) {
    fwrite(STDERR, PEMAKAIAN);
    exit(2);
}

try {
    $data = $opsi['sampel'] ? dataSampel() : ClusteringPipeline::ambilData(Database::koneksi());

    $cek = ClusteringPipeline::periksaData($data);
    foreach ($cek['peringatan'] as $pesan) {
        echo "Peringatan : $pesan\n";
    }
    if ($cek['galat']) {
        fwrite(STDERR, 'Galat: ' . implode("\nGalat: ", $cek['galat']) . "\n");
        exit(1);
    }

    cetakRingkasan($data, ClusteringPipeline::hitung($data, $opsi['seed'], $opsi['k']), $opsi);
} catch (Throwable $e) {
    fwrite(STDERR, 'Galat: ' . $e->getMessage() . "\n");
    exit(1);
}
