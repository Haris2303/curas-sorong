<?php

class PublicController
{
    public function health(): Response
    {
        try {
            Database::koneksi()->query('SELECT 1');
        } catch (PDOException $galat) {
            error_log($galat->getMessage());
            return new Response('Database tidak terhubung', 503, 'text/plain');
        }

        return new Response('OK', 200, 'text/plain');
    }

    public function beranda(): Response
    {
        return halaman('public/peta', [
            'contohCari' => Peta::contoh(),
            'daftarKelurahan' => Peta::daftarTeks(Proses::aktif()['id'] ?? null),
            'rentang' => $this->rentangTahun('–', 'yang tersedia'),
            'judul' => 'Peta Kerawanan',
            'menu' => '/',
            'css' => ['/assets/vendor/leaflet/leaflet.css', 'peta'],
            'skrip' => ['/assets/vendor/leaflet/leaflet.js'],
            'modul' => ['/assets/js/cari.js', '/assets/js/peta.js'],
        ]);
    }

    public function tentang(): Response
    {
        return halaman('public/tentang', [
            'contohCari' => Peta::contoh(),
            'rentang' => $this->rentangTahun(' sampai ', 'yang tersedia'),
            'judul' => 'Tentang',
            'menu' => '/tentang',
            'css' => ['tentang'],
        ]);
    }

    private function rentangTahun(string $pemisah, string $kosong): string
    {
        $r = Rekap::ringkasan();

        return $r['awal'] ? $r['awal'] . $pemisah . $r['akhir'] : $kosong;
    }

    public function apiPeta(): Response
    {
        $versi = Peta::versi();

        return Response::jsonCache($versi, fn () => CachePeta::ambil($versi, fn () => json_encode($this->dataPeta())));
    }

    private function dataPeta(): array
    {
        $aktif = Proses::aktif();
        $total = Rekap::totalPerTahun();
        $tahun = array_map(
            fn ($t, $d) => ['tahun' => (int) $t, 'bulan' => (int) $d['bulan']],
            array_keys($total),
            $total
        );

        return PetaPublik::susun(Peta::kelurahan($aktif['id'] ?? null), Peta::rekap(), $tahun, (bool) $aktif);
    }

    public function apiCari(): Response
    {
        $kata = mb_substr(rapikan(kueri('q')), 0, 100);
        if ($kata === '') {
            return Response::json(['hasil' => [], 'total' => 0]);
        }

        [$hasil, $total] = Peta::cari($kata, Proses::aktif()['id'] ?? null, 8);

        return Response::json(['hasil' => $hasil, 'total' => $total]);
    }
}
