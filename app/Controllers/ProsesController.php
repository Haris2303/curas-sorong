<?php

class ProsesController
{
    public function index(): Response
    {
        $data = ClusteringPipeline::ambilData(Database::koneksi());
        $prasyarat = ClusteringPipeline::daftarPrasyarat($data);

        return halaman('admin/proses', [
            'judul' => 'Proses K-Means',
            'keterangan' => 'Jalankan pengelompokan untuk memperbarui peta publik',
            'menu' => '/admin/proses',
            'prasyarat' => $prasyarat,
            'siap' => !in_array('galat', array_column($prasyarat, 'status'), true),
            'jumlahKelurahan' => count($data['kelurahan']),
            'parameter' => [
                'Jumlah cluster (K)' => ClusteringPipeline::K,
                'Inisialisasi' => 'K-Means++',
                'Seed acak' => ClusteringPipeline::SEED,
                'Normalisasi' => 'Min-Max',
                'Jarak' => 'Euclidean',
                'Iterasi maksimum' => KMeans::ITERASI_MAKS,
            ],
            'langkah' => ClusteringPipeline::LANGKAH,
            'terakhir' => (int) (Proses::terakhir()['id'] ?? 0),
            'riwayat' => Proses::riwayat(),
        ], 200, 'admin');
    }

    public function jalankan(): Response
    {
        $adminId = (int) $_SESSION['admin_id'];
        // sesi dilepas agar polling status tidak menunggu proses selesai
        session_write_close();
        ignore_user_abort(true);
        set_time_limit(120);

        $hasil = ClusteringPipeline::jalankan(Database::koneksi(), $adminId);

        Auth::mulaiSesi();
        $this->beriKabar($hasil);

        return Response::json($hasil, $hasil['status'] === 'sibuk' ? 409 : 200);
    }

    public function status(): Response
    {
        session_write_close();
        $proses = Proses::terakhir();

        return Response::json([
            'status' => $proses['status'] ?? 'kosong',
            'langkah' => (int) ($proses['langkah'] ?? 0),
            'total' => count(ClusteringPipeline::LANGKAH),
            'proses_id' => (int) ($proses['id'] ?? 0),
            'pesan' => $proses['pesan_error'] ?? '',
        ]);
    }

    private function beriKabar(array $hasil): void
    {
        match ($hasil['status']) {
            'berhasil' => simpanToast('Proses selesai', 'Peta publik kini memakai hasil terbaru.'),
            'gagal' => simpanToast('Proses gagal', $hasil['pesan'], 'galat'),
            default => simpanToast('Proses ditolak', $hasil['pesan'], 'galat'),
        };
    }
}
