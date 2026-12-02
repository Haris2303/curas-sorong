<?php

class DashboardController
{
    private const KATEGORI = ['Tinggi', 'Sedang', 'Rendah'];
    private const BARIS_TABEL = 7;

    public function index(): Response
    {
        $aktif = Proses::aktif();
        $terakhir = Proses::terakhir();
        $data = [
            'judul' => 'Dashboard Admin',
            'keterangan' => 'Ringkasan data CURAS dan hasil pengelompokan K-Means',
            'menu' => '/admin',
            'aksi' => ['label' => 'Jalankan K-Means', 'href' => '/admin/proses', 'gaya' => 'primer', 'ikon' => 'putar'],
            'ringkasan' => Rekap::ringkasan(),
            'tahunan' => Rekap::totalPerTahun(),
            'aktif' => $aktif,
            'proses' => $terakhir ? Proses::cari($terakhir['id']) : null,
        ];

        return halaman('admin/dashboard', $data + ($aktif ? $this->dataHasil($aktif) : []), 200, 'admin');
    }

    private function dataHasil(array $aktif): array
    {
        $jumlah = Hasil::jumlahKategori($aktif['id']);
        $peta = PetaHasil::hitung(Hasil::untukPeta($aktif['id']));
        $total = array_sum($jumlah);

        return [
            'elbow' => GrafikElbow::hitung(json_decode($aktif['elbow_json'], true)),
            'jumlahKategori' => array_map(fn ($k) => $jumlah[$k] ?? 0, array_combine(self::KATEGORI, self::KATEGORI)),
            'totalKelurahan' => $total,
            'peta' => $peta,
            'tanpaBatas' => $total - count($peta),
            'baris' => Hasil::ringkas($aktif['id'], self::BARIS_TABEL),
        ];
    }
}
