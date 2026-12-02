<?php

class ClusteringPipeline
{
    public const K = 3;
    public const SEED = 42;
    public const LANGKAH = ['Validasi data', 'Normalisasi Min-Max', 'Iterasi K-Means', 'Hitung Silhouette', 'Simpan hasil dan perbarui peta'];
    public const LANGKAH_SINGKAT = ['validasi data', 'normalisasi', 'iterasi', 'silhouette', 'penyimpanan'];
    private const KUNCI = 'curas_proses';
    private const TAHUN = [2023, 2024, 2025, 2026];

    public static function prasyarat(PDO $pdo): array
    {
        return self::periksaData(self::ambilData($pdo));
    }

    // hasil: status berhasil, gagal, atau sibuk; hasil aktif lama tidak berubah bila gagal
    public static function jalankan(PDO $pdo, int $adminId, int $seed = self::SEED): array
    {
        if (!$pdo->query("SELECT GET_LOCK('" . self::KUNCI . "', 0)")->fetchColumn()) {
            return ['status' => 'sibuk', 'proses_id' => 0, 'pesan' => 'Proses lain sedang berjalan.'];
        }

        try {
            return self::jalankanTerkunci($pdo, $adminId, $seed);
        } finally {
            $pdo->query("SELECT RELEASE_LOCK('" . self::KUNCI . "')")->fetchColumn();
        }
    }

    private static function jalankanTerkunci(PDO $pdo, int $adminId, int $seed): array
    {
        // kunci dipegang, jadi baris berjalan yang tersisa pasti macet
        $pdo->prepare("UPDATE proses_clustering SET status = 'gagal', pesan_error = ?, selesai = ? WHERE status = 'berjalan'")
            ->execute(['Proses terhenti sebelum selesai', date('Y-m-d H:i:s')]);
        $pdo->prepare("INSERT INTO proses_clustering (admin_id, k, seed, status, langkah, is_aktif, mulai) VALUES (?, ?, ?, 'berjalan', 1, 0, ?)")
            ->execute([$adminId, self::K, $seed, date('Y-m-d H:i:s')]);
        $id = (int) $pdo->lastInsertId();
        $tandai = fn (int $langkah) => $pdo->prepare('UPDATE proses_clustering SET langkah = ? WHERE id = ?')->execute([$langkah, $id]);

        try {
            $data = self::ambilData($pdo);
            $galat = self::periksaData($data)['galat'];
            if ($galat) {
                throw new RuntimeException(implode('; ', $galat));
            }

            $hasil = self::hitung($data, $seed, self::K, $tandai);
            $tandai(5);
            self::simpan($pdo, $id, $hasil);

            return ['status' => 'berhasil', 'proses_id' => $id, 'pesan' => ''];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return self::catatGagal($pdo, $id, $e->getMessage());
        }
    }

    public static function ambilData(PDO $pdo): array
    {
        $kelurahan = $pdo->query(
            'SELECT id, nama, geometry_json IS NOT NULL AS ada_batas FROM kelurahan ORDER BY id'
        )->fetchAll(PDO::FETCH_UNIQUE);

        $tanda = implode(', ', array_fill(0, count(self::TAHUN), '?'));
        $query = $pdo->prepare("SELECT kelurahan_id, tahun, jumlah_kasus, bulan_data FROM rekap_curas WHERE tahun IN ($tanda)");
        $query->execute(self::TAHUN);

        $rekap = [];
        foreach ($query as $baris) {
            $rekap[$baris['kelurahan_id']][$baris['tahun']] = $baris;
        }

        return ['kelurahan' => $kelurahan, 'rekap' => $rekap];
    }

    public static function periksaData(array $data): array
    {
        $galat = [];
        $peringatan = [];
        foreach (self::daftarPrasyarat($data) as $item) {
            if ($item['status'] === 'galat') {
                $galat[] = $item['teks'];
            } elseif ($item['status'] === 'peringatan') {
                $peringatan[] = $item['teks'] . '. Kelurahan tanpa batas tampil abu-abu di peta.';
            }
        }

        return ['galat' => $galat, 'peringatan' => $peringatan];
    }

    // empat butir prasyarat; status: ok, peringatan (tidak menghalangi), atau galat
    public static function daftarPrasyarat(array $data): array
    {
        return [
            self::itemKelurahan($data),
            self::itemTahun($data),
            self::itemBulan($data),
            self::itemBatas($data),
        ];
    }

    private static function itemKelurahan(array $data): array
    {
        $jumlah = count($data['kelurahan']);
        $kurang = [];
        foreach ($data['kelurahan'] as $id => $kel) {
            $hilang = array_values(array_filter(self::TAHUN, fn ($tahun) => !isset($data['rekap'][$id][$tahun])));
            if ($hilang) {
                $kurang[] = $kel['nama'] . ' (' . implode(', ', $hilang) . ')';
            }
        }

        $galat = [];
        if ($jumlah < self::K) {
            $galat[] = "Kelurahan hanya $jumlah, K-Means dengan K = " . self::K . ' butuh minimal ' . self::K;
        }
        if ($kurang) {
            $galat[] = 'Data belum lengkap untuk ' . count($kurang) . ' kelurahan: ' . self::ringkasNama($kurang);
        }

        return self::item($galat, "Data kasus $jumlah kelurahan lengkap");
    }

    private static function itemTahun(array $data): array
    {
        $terisi = [];
        foreach ($data['rekap'] as $perTahun) {
            $terisi += array_fill_keys(array_keys($perTahun), true);
        }
        $kosong = array_values(array_filter(self::TAHUN, fn ($tahun) => !isset($terisi[$tahun])));

        return self::item(
            $kosong ? ['Belum ada data tahun ' . implode(', ', $kosong)] : [],
            'Tahun ' . min(self::TAHUN) . ' sampai ' . max(self::TAHUN) . ' terisi'
        );
    }

    private static function itemBulan(array $data): array
    {
        $tahun = max(self::TAHUN);
        $bulan = [];
        $negatif = false;
        foreach ($data['rekap'] as $perTahun) {
            foreach ($perTahun as $t => $baris) {
                $negatif = $negatif || $baris['jumlah_kasus'] < 0;
                if ($t === $tahun) {
                    $bulan[] = $baris['bulan_data'];
                }
            }
        }

        $galat = array_filter([
            $bulan ? null : "Bulan data $tahun belum ada",
            $bulan && (min($bulan) < 1 || max($bulan) > 12) ? "Bulan data $tahun harus 1 sampai 12" : null,
            $negatif ? 'Ada jumlah kasus bernilai negatif' : null,
        ]);
        $rentang = $bulan && min($bulan) !== max($bulan) ? min($bulan) . ' sampai ' . max($bulan) : ($bulan ? min($bulan) : '');

        return self::item($galat, "Jumlah bulan data $tahun valid ($rentang bulan)");
    }

    private static function itemBatas(array $data): array
    {
        $jumlah = count($data['kelurahan']);
        $ada = count(array_filter($data['kelurahan'], fn ($kel) => $kel['ada_batas']));

        return [
            'status' => $ada < $jumlah ? 'peringatan' : 'ok',
            'teks' => "Batas wilayah $ada dari $jumlah tersedia",
        ];
    }

    private static function item(array $galat, string $teksOk): array
    {
        return $galat
            ? ['status' => 'galat', 'teks' => implode('. ', $galat)]
            : ['status' => 'ok', 'teks' => $teksOk];
    }

    private static function ringkasNama(array $nama): string
    {
        $tampil = implode(', ', array_slice($nama, 0, 3));

        return count($nama) > 3 ? "$tampil, dan lainnya" : $tampil;
    }

    // $tandai(langkah) dipanggil di awal langkah 2, 3, dan 4
    public static function hitung(array $data, int $seed, int $k = self::K, ?callable $tandai = null): array
    {
        $tandai ??= fn (int $langkah) => null;
        $tandai(2);
        $mentah = [];
        foreach ($data['kelurahan'] as $id => $kel) {
            $rekap = $data['rekap'][$id];
            $mentah[$id] = [
                (float) $rekap[2023]['jumlah_kasus'],
                (float) $rekap[2024]['jumlah_kasus'],
                (float) $rekap[2025]['jumlah_kasus'],
                Annualizer::hitung($rekap[2026]['jumlah_kasus'], $rekap[2026]['bulan_data']),
            ];
        }

        $id = array_keys($mentah);
        $norm = MinMaxNormalizer::minMax(array_values($mentah));
        $tandai(3);
        $km = KMeans::jalankan($norm, $k, $seed);
        $elbow = Elbow::hitung($norm, $seed);
        $tandai(4);

        return [
            'id' => $id,
            'mentah' => array_values($mentah),
            'norm' => $norm,
            'km' => $km,
            'elbow' => $elbow,
            'sil' => Silhouette::hitung($norm, $km['label']),
        ];
    }

    private static function simpan(PDO $pdo, int $prosesId, array $h): void
    {
        $pdo->beginTransaction();

        $pdo->exec('UPDATE proses_clustering SET is_aktif = 0 WHERE is_aktif = 1');
        $pdo->prepare(
            "UPDATE proses_clustering SET status = 'berhasil', silhouette = ?, wcss = ?, iterasi = ?, elbow_json = ?,
             centroid_json = ?, silhouette_cluster_json = ?, is_aktif = 1, selesai = ? WHERE id = ?"
        )->execute([
            $h['sil']['rata'], $h['elbow'][self::K], $h['km']['iterasi'],
            json_encode($h['elbow']), json_encode(self::infoCentroid($h)),
            json_encode($h['sil']['cluster'], JSON_FORCE_OBJECT), date('Y-m-d H:i:s'), $prosesId,
        ]);

        self::simpanHasil($pdo, $prosesId, $h);
        $pdo->commit();
    }

    private static function infoCentroid(array $h): array
    {
        $jumlah = array_count_values($h['km']['label']);
        $info = [];
        foreach ($h['km']['pusat'] as $j => $pusat) {
            $info[] = [
                'cluster' => $j,
                'kategori' => $h['km']['kategori'][$j],
                'jumlah' => $jumlah[$j] ?? 0,
                'pusat' => $pusat,
            ];
        }

        return $info;
    }

    private static function simpanHasil(PDO $pdo, int $prosesId, array $h): void
    {
        $isian = [];
        foreach ($h['id'] as $i => $kelurahanId) {
            $cluster = $h['km']['label'][$i];
            $isian = array_merge($isian, [$prosesId, $kelurahanId], $h['mentah'][$i], $h['norm'][$i], [
                $cluster, $h['km']['kategori'][$cluster], $h['sil']['objek'][$i],
            ]);
        }

        $tanda = implode(', ', array_fill(0, count($h['id']), '(' . implode(', ', array_fill(0, 13, '?')) . ')'));
        $pdo->prepare(
            "INSERT INTO hasil_clustering
             (proses_id, kelurahan_id, x1, x2, x3, x4, n1, n2, n3, n4, cluster, kategori, silhouette)
             VALUES $tanda"
        )->execute($isian);
    }

    private static function catatGagal(PDO $pdo, int $prosesId, string $pesan): array
    {
        $pesan = mb_substr($pesan, 0, 255);
        $pdo->prepare("UPDATE proses_clustering SET status = 'gagal', pesan_error = ?, selesai = ? WHERE id = ?")
            ->execute([$pesan, date('Y-m-d H:i:s'), $prosesId]);

        return ['status' => 'gagal', 'proses_id' => $prosesId, 'pesan' => $pesan];
    }
}
