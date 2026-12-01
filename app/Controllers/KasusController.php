<?php

class KasusController
{
    private const PER_HALAMAN = 8;

    public function index(): Response
    {
        $cari = rapikan(kueri('q'));
        $daftarTahun = Rekap::daftarTahun();
        // tahun yang tidak ada di data dianggap "Semua tahun"
        $tahun = isset($daftarTahun[(int) kueri('tahun')]) ? (int) kueri('tahun') : null;

        $total = Kelurahan::hitung($cari);
        $hal = batasHalaman((int) kueri('hal'), $total, self::PER_HALAMAN);
        $baris = Kelurahan::daftar($cari, ($hal - 1) * self::PER_HALAMAN, self::PER_HALAMAN);

        return halaman('admin/kasus', [
            'judul' => 'Data Kasus CURAS',
            'keterangan' => 'Rekap jumlah kasus per kelurahan dan tahun, sumber Polresta Sorong Kota',
            'menu' => '/admin/kasus',
            'baris' => $baris,
            'rekap' => Rekap::untukKelurahan(array_column($baris, 'id')),
            'daftarTahun' => $daftarTahun,
            'tahun' => $tahun,
            'cari' => $cari,
            'hal' => $hal,
            'total' => $total,
            'perHal' => self::PER_HALAMAN,
        ], 200, 'admin');
    }
}
