<?php

class WilayahController
{
    private const PER_HALAMAN = 8;
    private const MAKS_NAMA_LAPORAN = 10;
    private const ISIAN = [
        'nama' => ['Nama kelurahan', 100],
        'distrik' => ['Distrik', 100],
        'kode' => ['Kode wilayah', 20],
    ];

    public function index(): Response
    {
        $laporan = $_SESSION['laporan'] ?? null;
        unset($_SESSION['laporan']);

        return $this->halamanDaftar(kueri('q'), (int) kueri('hal'), laporan: $laporan);
    }

    public function impor(): Response
    {
        // berkas 10 MB bisa memakan ratusan MB saat diurai
        ini_set('memory_limit', '512M');
        try {
            $isi = Unggahan::baca($_FILES['geojson'] ?? null, ImporGeoJson::UKURAN_MAKS, 'GeoJSON', ImporGeoJson::EKSTENSI, ImporGeoJson::TIPE_BERKAS);
            $fitur = ImporGeoJson::baca($isi);
            ['geometri' => $geometri, 'tidakCocok' => $tidakCocok] = ImporGeoJson::cocokkan($fitur, Kelurahan::semua());
            if (!$geometri) {
                throw new InvalidArgumentException('Tidak ada nama kelurahan di berkas yang cocok dengan data wilayah.');
            }
        } catch (InvalidArgumentException $galat) {
            return $this->halamanDaftar('', 1, laporan: ['jenis' => 'galat', 'judul' => 'Impor ditolak', 'pesan' => $galat->getMessage()]);
        }
        Kelurahan::simpanBatas($geometri);
        $_SESSION['laporan'] = $this->laporanImpor(count($geometri), $tidakCocok);

        return Response::alihkan('/admin/wilayah');
    }

    private function laporanImpor(int $berhasil, array $tidakCocok): array
    {
        $jumlah = count($tidakCocok);
        $pesan = 'Batas wilayah sudah disimpan.';
        if ($jumlah) {
            $pesan = 'Tidak cocok: ' . implode(', ', array_slice($tidakCocok, 0, self::MAKS_NAMA_LAPORAN));
            $sisa = $jumlah - self::MAKS_NAMA_LAPORAN;
            $pesan .= $sisa > 0 ? ", dan $sisa lainnya" : '';
        }

        return ['jenis' => $jumlah ? 'peringatan' : 'sukses', 'judul' => "$berhasil berhasil, $jumlah tidak cocok", 'pesan' => $pesan];
    }

    public function tambah(): Response
    {
        $data = $this->bacaIsian();
        $galat = $this->periksa($data);
        if ($galat) {
            return $this->tolak('tambah', $data, $galat);
        }
        Kelurahan::tambah($data);

        return $this->selesai('Data berhasil disimpan', "{$data['nama']} telah ditambahkan.");
    }

    public function ubah(): Response
    {
        $lama = $this->wilayahDipilih();
        if (!$lama) {
            return halamanGalat(404);
        }
        $data = $this->bacaIsian();
        $galat = $this->periksa($data, $lama['id']);
        if ($galat) {
            return $this->tolak('ubah', $data + ['id' => $lama['id']], $galat);
        }
        Kelurahan::ubah($lama['id'], $data);

        return $this->selesai('Perubahan disimpan', "Data {$data['nama']} diperbarui.");
    }

    public function hapus(): Response
    {
        $wilayah = $this->wilayahDipilih();
        if (!$wilayah) {
            return halamanGalat(404);
        }
        Kelurahan::hapus($wilayah['id']);

        return $this->selesai('Wilayah dihapus', $wilayah['nama']);
    }

    private function wilayahDipilih(): ?array
    {
        $id = input('id');

        return ctype_digit($id) ? Kelurahan::cari((int) $id) : null;
    }

    private function bacaIsian(): array
    {
        $data = [];
        foreach (array_keys(self::ISIAN) as $nama) {
            $data[$nama] = rapikan(input($nama));
        }

        return $data;
    }

    private function periksa(array $data, int $id = 0): array
    {
        $galat = [];
        foreach (self::ISIAN as $nama => [$label, $maks]) {
            if ($data[$nama] === '') {
                $galat[$nama] = "$label wajib diisi";
            } elseif (mb_strlen($data[$nama]) > $maks) {
                $galat[$nama] = "$label maksimal $maks karakter";
            }
        }
        if ($galat) {
            return $galat;
        }

        $kembar = Kelurahan::cekKembar($data, $id);
        if ($kembar['kode']) {
            $galat['kode'] = 'Kode wilayah sudah dipakai';
        }
        if ($kembar['nama']) {
            $galat['nama'] = 'Kelurahan ini sudah ada di distrik tersebut';
        }

        return $galat;
    }

    private function tolak(string $dialog, array $data, array $galat): Response
    {
        return $this->halamanDaftar(input('q'), (int) input('hal'), compact('dialog', 'data', 'galat'));
    }

    // kembali ke pencarian dan halaman yang sedang dibuka
    private function selesai(string $judul, string $pesan): Response
    {
        simpanToast($judul, $pesan);

        return Response::alihkan(alamat('/admin/wilayah', [
            'q' => rapikan(input('q')),
            'hal' => (int) input('hal') > 1 ? (int) input('hal') : '',
        ]));
    }

    private function halamanDaftar(string $cari, int $hal, array $form = [], ?array $laporan = null): Response
    {
        $ditolak = $form || ($laporan['jenis'] ?? '') === 'galat';
        $cari = rapikan($cari);
        $total = Kelurahan::hitung($cari);
        $hal = batasHalaman($hal, $total, self::PER_HALAMAN);
        $ringkasan = Kelurahan::ringkasan();

        return halaman('admin/wilayah', [
            'judul' => 'Data Wilayah',
            'keterangan' => "{$ringkasan['total']} kelurahan di {$ringkasan['distrik']} distrik Kota Sorong",
            'menu' => '/admin/wilayah',
            'aksi' => ['label' => 'Tambah wilayah', 'dialog' => 'tambah', 'gaya' => 'primer', 'ikon' => 'tambah'],
            'tanpaBatas' => $ringkasan['tanpa_batas'],
            'baris' => Kelurahan::daftar($cari, ($hal - 1) * self::PER_HALAMAN, self::PER_HALAMAN),
            'distrik' => Kelurahan::daftarDistrik(),
            'cari' => $cari,
            'hal' => $hal,
            'total' => $total,
            'perHal' => self::PER_HALAMAN,
            'form' => $form,
            'laporan' => $laporan,
        ], $ditolak ? 422 : 200, 'admin');
    }
}
