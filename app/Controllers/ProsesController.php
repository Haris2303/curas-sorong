<?php

class ProsesController
{
    // hasil proses tertentu dibuka lewat ?proses=<id>; selain itu tampil keadaan siap
    public function index(): Response
    {
        $proses = Proses::cari((int) kueri('proses'));

        return match ($proses['status'] ?? null) {
            'berhasil' => $this->berhasil($proses),
            'gagal' => $this->gagal($proses),
            default => $this->siap(),
        };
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

    private function siap(): Response
    {
        return $this->halamanProses('admin/proses', $this->dataSiap());
    }

    private function berhasil(array $proses): Response
    {
        $centroid = json_decode($proses['centroid_json'], true);
        $urutan = array_flip(['Tinggi', 'Sedang', 'Rendah']);
        usort($centroid, fn ($a, $b) => $urutan[$a['kategori']] <=> $urutan[$b['kategori']]);

        return $this->halamanProses('admin/proses-berhasil', [
            'proses' => $proses,
            'centroid' => $centroid,
            'jumlahKelurahan' => array_sum(array_column($centroid, 'jumlah')),
        ]);
    }

    private function gagal(array $proses): Response
    {
        $aktif = Proses::aktif();
        $data = $this->dataSiap();
        $langkah = max(1, min((int) $proses['langkah'], count(ClusteringPipeline::LANGKAH)));
        $keadaan = array_map(
            fn ($nomor) => $nomor < $langkah ? 'selesai' : ($nomor === $langkah ? 'gagal' : 'menunggu'),
            range(1, count(ClusteringPipeline::LANGKAH))
        );
        $akhir = $aktif ? 'Hasil sebelumnya tetap dipakai di peta publik.' : 'Belum ada hasil sebelumnya, peta publik belum berwarna.';

        return $this->halamanProses('admin/proses-gagal', $data + [
            'proses' => $proses,
            'aktif' => $aktif,
            'keadaan' => $keadaan,
            'tahap' => ClusteringPipeline::LANGKAH_SINGKAT[$langkah - 1],
            'pesanGalat' => rtrim((string) $proses['pesan_error'], '. ') . ". Lengkapi data lalu jalankan ulang. $akhir",
        ]);
    }

    private function dataSiap(): array
    {
        $data = ClusteringPipeline::ambilData(Database::koneksi());
        $prasyarat = ClusteringPipeline::daftarPrasyarat($data);

        return [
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
        ];
    }

    private function halamanProses(string $view, array $data): Response
    {
        return halaman($view, $data + [
            'judul' => 'Proses K-Means',
            'keterangan' => 'Jalankan pengelompokan untuk memperbarui peta publik',
            'menu' => '/admin/proses',
        ], 200, 'admin');
    }

    private function beriKabar(array $hasil): void
    {
        match ($hasil['status']) {
            'berhasil' => simpanToast('Proses K-Means selesai', 'Peta publik sudah diperbarui dengan hasil terbaru.'),
            'sibuk' => simpanToast('Proses ditolak', $hasil['pesan'], 'galat'),
            default => null,
        };
    }
}
