<?php

class ProsesController
{
    public function index(): Response
    {
        $prasyarat = ClusteringPipeline::daftarPrasyarat(ClusteringPipeline::ambilData(Database::koneksi()));

        return halaman('admin/proses', [
            'judul' => 'Proses K-Means',
            'keterangan' => 'Jalankan pengelompokan untuk memperbarui peta publik',
            'menu' => '/admin/proses',
            'prasyarat' => $prasyarat,
            'siap' => !in_array('galat', array_column($prasyarat, 'status'), true),
            'parameter' => [
                'Jumlah cluster (K)' => ClusteringPipeline::K,
                'Inisialisasi' => 'K-Means++',
                'Seed acak' => ClusteringPipeline::SEED,
                'Normalisasi' => 'Min-Max',
                'Jarak' => 'Euclidean',
                'Iterasi maksimum' => KMeans::ITERASI_MAKS,
            ],
            'riwayat' => Proses::riwayat(),
        ], 200, 'admin');
    }
}
