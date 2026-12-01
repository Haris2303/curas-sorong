<?php

class ImporGeoJson
{
    public const UKURAN_MAKS = 10 * 1024 * 1024;

    // nama properti yang lazim pada berkas BPS, BIG, dan hasil konversi QGIS
    private const KUNCI_NAMA = ['wadmkd', 'nmdesa', 'kelurahan', 'nama_kelurahan', 'desa', 'nama', 'name', 'namobj'];
    private const KUNCI_DISTRIK = ['distrik', 'wadmkc', 'nmkec', 'kecamatan'];
    private const TIPE_BERKAS = ['application/json', 'application/geo+json', 'text/plain'];

    public static function bacaUnggahan(mixed $berkas): string
    {
        $galat = is_array($berkas) && is_int($berkas['error']) ? $berkas['error'] : UPLOAD_ERR_NO_FILE;
        if ($galat === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException('Pilih berkas GeoJSON terlebih dahulu.');
        }
        if ($galat === UPLOAD_ERR_INI_SIZE || $galat === UPLOAD_ERR_FORM_SIZE || $berkas['size'] > self::UKURAN_MAKS) {
            throw new InvalidArgumentException('Ukuran berkas melebihi 10 MB.');
        }
        if ($galat !== UPLOAD_ERR_OK || !is_uploaded_file($berkas['tmp_name'])) {
            throw new InvalidArgumentException('Berkas gagal diunggah. Coba lagi.');
        }
        if (!in_array(strtolower(pathinfo($berkas['name'], PATHINFO_EXTENSION)), ['geojson', 'json'], true)) {
            throw new InvalidArgumentException('Berkas harus berekstensi .geojson atau .json.');
        }
        if (!in_array(mime_content_type($berkas['tmp_name']), self::TIPE_BERKAS, true)) {
            throw new InvalidArgumentException('Isi berkas bukan teks GeoJSON.');
        }

        return file_get_contents($berkas['tmp_name']);
    }

    // hasil: daftar nama, distrik, dan polygon tiap fitur; satu fitur salah menolak seluruh berkas
    public static function baca(string $isi): array
    {
        $data = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $isi), true, 64);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Berkas bukan JSON yang valid.');
        }
        if (!is_array($data) || ($data['type'] ?? '') !== 'FeatureCollection'
            || !is_array($data['features'] ?? null) || !$data['features']) {
            throw new InvalidArgumentException('Berkas harus berupa GeoJSON FeatureCollection yang berisi wilayah.');
        }

        $hasil = [];
        foreach (array_values($data['features']) as $urutan => $fitur) {
            $properti = array_change_key_case(is_array($fitur['properties'] ?? null) ? $fitur['properties'] : []);
            $hasil[] = [
                'nama' => self::ambilProperti($properti, self::KUNCI_NAMA),
                'distrik' => self::ambilProperti($properti, self::KUNCI_DISTRIK),
                'polygon' => self::ambilPolygon($fitur['geometry'] ?? null, $urutan + 1),
            ];
        }

        return $hasil;
    }

    // hasil: geometri (id kelurahan => JSON) dan daftar nama yang tidak cocok
    public static function cocokkan(array $fitur, array $wilayah): array
    {
        $perNama = [];
        foreach ($wilayah as $baris) {
            $perNama[self::kunci($baris['nama'])][] = $baris;
        }

        $polygon = [];
        $tidakCocok = [];
        foreach ($fitur as $data) {
            $calon = $perNama[self::kunci($data['nama'])] ?? [];
            // nama yang sama di beberapa distrik dibedakan lewat properti distrik
            if (count($calon) > 1) {
                $calon = array_values(array_filter($calon, fn ($baris) => self::kunci($baris['distrik']) === self::kunci($data['distrik'])));
            }
            if (count($calon) !== 1) {
                $tidakCocok[] = $data['nama'] ?: '(tanpa nama)';
                continue;
            }
            $id = $calon[0]['id'];
            $polygon[$id] = array_merge($polygon[$id] ?? [], $data['polygon']);
        }

        $geometri = array_map(fn ($daftar) => json_encode(count($daftar) === 1
            ? ['type' => 'Polygon', 'coordinates' => $daftar[0]]
            : ['type' => 'MultiPolygon', 'coordinates' => $daftar]), $polygon);

        return ['geometri' => $geometri, 'tidakCocok' => array_values(array_unique($tidakCocok))];
    }

    private static function kunci(string $nama): string
    {
        return preg_replace('/^(kelurahan|distrik|kecamatan) /', '', mb_strtolower(rapikan($nama)));
    }

    private static function ambilProperti(array $properti, array $daftarKunci): string
    {
        foreach ($daftarKunci as $kunci) {
            $nilai = $properti[$kunci] ?? null;
            if (is_string($nilai) && rapikan($nilai) !== '') {
                return rapikan($nilai);
            }
        }

        return '';
    }

    // Polygon dan MultiPolygon disamakan menjadi daftar polygon
    private static function ambilPolygon(mixed $geometri, int $nomor): array
    {
        $tipe = is_string($geometri['type'] ?? null) ? mb_substr($geometri['type'], 0, 30) : 'kosong';
        if ($tipe !== 'Polygon' && $tipe !== 'MultiPolygon') {
            throw new InvalidArgumentException("Fitur ke-$nomor bertipe $tipe. Hanya Polygon atau MultiPolygon yang diterima.");
        }
        $koordinat = $geometri['coordinates'] ?? null;
        $daftar = self::wajibDaftar($tipe === 'Polygon' ? [$koordinat] : $koordinat, $nomor);

        return array_map(fn ($polygon) => array_map(
            fn ($cincin) => self::periksaCincin($cincin, $nomor),
            self::wajibDaftar($polygon, $nomor)
        ), $daftar);
    }

    private static function periksaCincin(mixed $cincin, int $nomor): array
    {
        $titik = array_map(fn ($t) => self::periksaTitik($t, $nomor), self::wajibDaftar($cincin, $nomor));
        if (count($titik) < 4 || $titik[0] != end($titik)) {
            self::tolakBentuk($nomor);
        }

        return $titik;
    }

    // ketinggian (angka ketiga) dibuang karena peta hanya memakai bujur dan lintang
    private static function periksaTitik(mixed $titik, int $nomor): array
    {
        $bujur = $titik[0] ?? null;
        $lintang = $titik[1] ?? null;
        if (!(is_int($bujur) || is_float($bujur)) || !(is_int($lintang) || is_float($lintang))) {
            self::tolakBentuk($nomor);
        }
        if (abs($bujur) > 180 || abs($lintang) > 90) {
            throw new InvalidArgumentException("Koordinat fitur ke-$nomor di luar rentang derajat. Simpan berkas dalam sistem koordinat WGS 84.");
        }

        return [$bujur, $lintang];
    }

    private static function wajibDaftar(mixed $nilai, int $nomor): array
    {
        if (!is_array($nilai) || !$nilai || !array_is_list($nilai)) {
            self::tolakBentuk($nomor);
        }

        return $nilai;
    }

    private static function tolakBentuk(int $nomor): never
    {
        throw new InvalidArgumentException("Koordinat fitur ke-$nomor tidak membentuk poligon yang utuh.");
    }
}
