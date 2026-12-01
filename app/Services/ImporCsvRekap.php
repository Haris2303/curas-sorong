<?php

class ImporCsvRekap
{
    public const UKURAN_MAKS = 1024 * 1024;
    public const TIPE_BERKAS = ['text/csv', 'text/plain', 'application/csv'];
    private const KOLOM = ['kode_kelurahan', 'tahun', 'jumlah_kasus', 'bulan_data'];
    private const BARIS_MAKS = 2000;

    // hanya empat kolom yang diambil; kolom lain tidak pernah disimpan
    public static function baca(string $isi): array
    {
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', mb_scrub($isi, 'UTF-8'));
        // Excel berbahasa Indonesia memakai titik koma sebagai pemisah
        $judul = (string) strtok($isi, "\r\n");
        $pemisah = substr_count($judul, ';') > substr_count($judul, ',') ? ';' : ',';

        $berkas = fopen('php://temp', 'r+');
        fwrite($berkas, $isi);
        rewind($berkas);
        $letak = self::letakKolom(fgetcsv($berkas, null, $pemisah, '"', '') ?: []);

        $hasil = [];
        for ($nomor = 2; ($sel = fgetcsv($berkas, null, $pemisah, '"', '')) !== false; $nomor++) {
            if (trim(implode('', $sel)) === '') {
                continue;
            }
            if (count($hasil) === self::BARIS_MAKS) {
                throw new InvalidArgumentException('Berkas berisi lebih dari ' . self::BARIS_MAKS . ' baris data.');
            }
            $data = ['baris' => $nomor];
            foreach (self::KOLOM as $kolom) {
                $data[$kolom] = trim($sel[$letak[$kolom]] ?? '');
            }
            $hasil[] = $data;
        }
        fclose($berkas);

        if (!$hasil) {
            throw new InvalidArgumentException('Berkas tidak berisi baris data.');
        }

        return $hasil;
    }

    // menambahkan wilayah, data lama yang akan diganti, dan daftar galat pada tiap baris
    public static function periksa(array $daftar, array $wilayahPerKode, array $rekap, int $tahunKini): array
    {
        $terpakai = [];
        $hasil = [];
        foreach ($daftar as $data) {
            $wilayah = $wilayahPerKode[$data['kode_kelurahan']] ?? null;
            $galat = [];
            if ($data['kode_kelurahan'] === '') {
                $galat[] = 'Kode kelurahan wajib diisi';
            } elseif (!$wilayah) {
                $galat[] = 'Kode kelurahan tidak ditemukan';
            }
            array_push($galat, ...array_values(ValidasiRekap::periksa($data, $tahunKini)));

            $lama = null;
            if (!$galat) {
                $tahun = (int) $data['tahun'];
                $kunci = "{$wilayah['id']}|$tahun";
                if (isset($terpakai[$kunci])) {
                    $galat[] = "Sama dengan baris {$terpakai[$kunci]}";
                } else {
                    $terpakai[$kunci] = $data['baris'];
                    $lama = $rekap[$wilayah['id']][$tahun] ?? null;
                }
            }

            $hasil[] = $data + [
                'kelurahan_id' => $wilayah['id'] ?? null,
                'nama' => $wilayah['nama'] ?? '',
                'lama' => $lama,
                'galat' => $galat,
            ];
        }

        return $hasil;
    }

    private static function letakKolom(array $judul): array
    {
        $letak = [];
        foreach ($judul as $urutan => $nama) {
            $letak[strtolower(trim((string) $nama))] ??= $urutan;
        }
        $hilang = array_diff(self::KOLOM, array_keys($letak));
        if ($hilang) {
            throw new InvalidArgumentException('Kolom wajib tidak ada: ' . implode(', ', $hilang)
                . '. Baris pertama harus berisi: ' . implode(',', self::KOLOM) . '.');
        }

        return $letak;
    }
}
