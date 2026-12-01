<?php

class ImporRekapController
{
    public function form(): Response
    {
        unset($_SESSION['impor_rekap']);

        return $this->halamanImpor();
    }

    public function pratinjau(): Response
    {
        try {
            $isi = Unggahan::baca($_FILES['csv'] ?? null, ImporCsvRekap::UKURAN_MAKS, 'CSV', ['csv'], ImporCsvRekap::TIPE_BERKAS);
            $baris = ImporCsvRekap::baca($isi);
        } catch (InvalidArgumentException $galat) {
            return $this->tolak($galat->getMessage());
        }
        $sidik = sha1(json_encode($baris));
        $_SESSION['impor_rekap'] = compact('sidik', 'baris');

        return $this->halamanImpor(['pratinjau' => $this->periksa($baris), 'sidik' => $sidik]);
    }

    public function simpan(): Response
    {
        $simpanan = $_SESSION['impor_rekap'] ?? null;
        // sidik memastikan yang disimpan sama dengan pratinjau yang sedang dilihat
        if (!$simpanan || !hash_equals($simpanan['sidik'], input('sidik'))) {
            return $this->tolak('Pratinjau sudah tidak berlaku. Unggah ulang berkasnya.');
        }
        // diperiksa ulang karena data bisa berubah sejak pratinjau
        $hasil = $this->periksa($simpanan['baris']);
        $valid = array_filter($hasil, fn ($baris) => !$baris['galat']);
        if (!$valid) {
            return $this->tolak('Tidak ada baris valid untuk disimpan.');
        }
        Rekap::gantiBanyak(array_values($valid));
        unset($_SESSION['impor_rekap']);
        $dilewati = count($hasil) - count($valid);
        simpanToast('Impor selesai', count($valid) . " baris disimpan, $dilewati baris dilewati.");

        return Response::alihkan('/admin/kasus');
    }

    private function periksa(array $baris): array
    {
        $wilayah = array_column(Kelurahan::semua(), null, 'kode');
        $disebut = array_intersect_key($wilayah, array_flip(array_column($baris, 'kode_kelurahan')));
        $rekap = Rekap::untukKelurahan(array_column($disebut, 'id'));

        return ImporCsvRekap::periksa($baris, $wilayah, $rekap, tahunKini());
    }

    private function tolak(string $pesan): Response
    {
        return $this->halamanImpor(['galat' => $pesan], 422);
    }

    private function halamanImpor(array $data = [], int $status = 200): Response
    {
        return halaman('admin/impor-rekap', $data + [
            'judul' => 'Impor CSV Rekap',
            'keterangan' => 'Periksa pratinjau sebelum menyimpan ke Data Kasus CURAS',
            'menu' => '/admin/kasus',
            'aksi' => ['label' => 'Kembali ke Data Kasus', 'href' => '/admin/kasus'],
            'pratinjau' => null,
            'sidik' => '',
            'galat' => '',
        ], $status, 'admin');
    }
}
