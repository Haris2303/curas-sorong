<?php

class KasusController
{
    private const PER_HALAMAN = 8;

    public function index(): Response
    {
        return $this->halamanDaftar(kueri('q'), (int) kueri('tahun'), (int) kueri('hal'));
    }

    public function tambah(): Response
    {
        $data = $this->bacaIsian();
        $wilayah = $this->wilayahDipilih();
        $galat = ValidasiRekap::periksa($data, tahunKini());
        if (!$wilayah) {
            $galat['kelurahan_id'] = 'Pilih kelurahan';
        }
        if (!$galat && Rekap::ada($wilayah['id'], (int) $data['tahun'])) {
            $galat['tahun'] = 'Data tahun ini sudah ada. Gunakan tombol Ubah.';
        }
        if ($galat) {
            return $this->tolak('tambah', $wilayah, $data, $galat);
        }

        return $this->simpan($wilayah, $data, 'ditambahkan');
    }

    public function ubah(): Response
    {
        $wilayah = $this->wilayahDipilih();
        if (!$wilayah) {
            return halamanGalat(404);
        }
        $data = $this->bacaIsian();
        $galat = ValidasiRekap::periksa($data, tahunKini());
        if ($galat) {
            return $this->tolak('ubah', $wilayah, $data, $galat);
        }

        return $this->simpan($wilayah, $data, 'diperbarui');
    }

    public function hapus(): Response
    {
        $wilayah = $this->wilayahDipilih();
        $tahun = input('tahun');
        if (!$wilayah || !ctype_digit($tahun) || !Rekap::hapus($wilayah['id'], (int) $tahun)) {
            return halamanGalat(404);
        }
        simpanToast('Data kasus dihapus', "{$wilayah['nama']} · $tahun");

        return $this->kembali();
    }

    private function wilayahDipilih(): ?array
    {
        $id = input('kelurahan_id');

        return ctype_digit($id) ? Kelurahan::cari((int) $id) : null;
    }

    private function bacaIsian(): array
    {
        return [
            'tahun' => trim(input('tahun')),
            'jumlah_kasus' => trim(input('jumlah_kasus')),
            'bulan_data' => trim(input('bulan_data')),
        ];
    }

    private function simpan(array $wilayah, array $data, string $aksi): Response
    {
        Rekap::simpan($wilayah['id'], $data);
        simpanToast('Data berhasil disimpan', "Rekap {$wilayah['nama']} tahun {$data['tahun']} telah $aksi.");

        return $this->kembali();
    }

    // kembali ke pencarian, saringan tahun, dan halaman yang sedang dibuka
    private function kembali(): Response
    {
        return Response::alihkan(alamat('/admin/kasus', [
            'q' => rapikan(input('q')),
            'tahun' => (int) input('saring') ?: '',
            'hal' => (int) input('hal') > 1 ? (int) input('hal') : '',
        ]));
    }

    private function tolak(string $mode, ?array $wilayah, array $data, array $galat): Response
    {
        $form = compact('mode', 'wilayah', 'data', 'galat');

        return $this->halamanDaftar(input('q'), (int) input('saring'), (int) input('hal'), $form);
    }

    private function halamanDaftar(string $cari, int $tahun, int $hal, array $form = []): Response
    {
        $cari = rapikan($cari);
        $daftarTahun = Rekap::daftarTahun();
        // tahun yang tidak ada di data dianggap "Semua tahun"
        $tahun = isset($daftarTahun[$tahun]) ? $tahun : null;

        $total = Kelurahan::hitung($cari);
        $hal = batasHalaman($hal, $total, self::PER_HALAMAN);
        $baris = Kelurahan::daftar($cari, ($hal - 1) * self::PER_HALAMAN, self::PER_HALAMAN);

        return halaman('admin/kasus', [
            'judul' => 'Data Kasus CURAS',
            'keterangan' => 'Rekap jumlah kasus per kelurahan dan tahun, sumber Polresta Sorong Kota',
            'menu' => '/admin/kasus',
            'aksi' => [
                ['label' => 'Impor CSV', 'href' => '/admin/kasus/impor', 'ikon' => 'database'],
                ['label' => 'Tambah data', 'panel' => 'tambah', 'gaya' => 'primer', 'ikon' => 'tambah'],
            ],
            'baris' => $baris,
            'rekap' => Rekap::untukKelurahan(array_column($baris, 'id')),
            'daftarTahun' => $daftarTahun,
            'tahun' => $tahun,
            'tahunKini' => tahunKini(),
            'pilihan' => Kelurahan::semua(),
            'cari' => $cari,
            'hal' => $hal,
            'total' => $total,
            'perHal' => self::PER_HALAMAN,
            'form' => $form,
        ], $form ? 422 : 200, 'admin');
    }
}
