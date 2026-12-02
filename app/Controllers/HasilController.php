<?php

class HasilController
{
    private const PER_HALAMAN = 8;
    private const KATEGORI = ['Tinggi', 'Sedang', 'Rendah'];

    public function index(): Response
    {
        $dasar = ['judul' => 'Hasil dan Evaluasi', 'menu' => '/admin/hasil'];
        $proses = Proses::aktif();
        if (!$proses) {
            return halaman('admin/hasil', $dasar + ['proses' => null, 'keterangan' => 'Evaluasi kualitas pengelompokan terakhir'], 200, 'admin');
        }

        $kategori = in_array(kueri('kategori'), self::KATEGORI, true) ? kueri('kategori') : null;
        $total = Hasil::hitung($proses['id'], $kategori);
        $hal = batasHalaman((int) kueri('hal'), $total, self::PER_HALAMAN);
        $centroid = Proses::centroid($proses);
        $elbow = json_decode($proses['elbow_json'], true);
        $silhouette = json_decode($proses['silhouette_cluster_json'], true);
        $peta = PetaHasil::hitung(Hasil::untukPeta($proses['id']));
        $jumlahKelurahan = array_sum(array_column($centroid, 'jumlah'));

        return halaman('admin/hasil', $dasar + [
            'keterangan' => 'Evaluasi kualitas pengelompokan terakhir · ' . formatWaktu($proses['mulai']),
            'proses' => $proses,
            'centroid' => $centroid,
            'elbow' => GrafikElbow::hitung($elbow),
            'silhouetteCluster' => array_map(fn ($c) => ['kategori' => $c['kategori'], 'nilai' => (float) ($silhouette[$c['cluster']] ?? 0)], $centroid),
            'peta' => $peta,
            'tanpaBatas' => $jumlahKelurahan - count($peta),
            'baris' => Hasil::daftar($proses['id'], $kategori, ($hal - 1) * self::PER_HALAMAN, self::PER_HALAMAN),
            'kategoriDipilih' => $kategori,
            'daftarKategori' => self::KATEGORI,
            'hal' => $hal,
            'total' => $total,
            'perHal' => self::PER_HALAMAN,
        ], 200, 'admin');
    }
}
