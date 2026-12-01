<?php

class Unggahan
{
    // memeriksa satu berkas dari $_FILES lalu mengembalikan isinya
    public static function baca(mixed $berkas, int $maks, string $jenis, array $ekstensi, array $tipe): string
    {
        $galat = is_array($berkas) && is_int($berkas['error']) ? $berkas['error'] : UPLOAD_ERR_NO_FILE;
        if ($galat === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException("Pilih berkas $jenis terlebih dahulu.");
        }
        if ($galat === UPLOAD_ERR_INI_SIZE || $galat === UPLOAD_ERR_FORM_SIZE || $berkas['size'] > $maks) {
            throw new InvalidArgumentException('Ukuran berkas melebihi ' . intdiv($maks, 1024 * 1024) . ' MB.');
        }
        if ($galat !== UPLOAD_ERR_OK || !is_uploaded_file($berkas['tmp_name'])) {
            throw new InvalidArgumentException('Berkas gagal diunggah. Coba lagi.');
        }
        if (!in_array(strtolower(pathinfo($berkas['name'], PATHINFO_EXTENSION)), $ekstensi, true)) {
            throw new InvalidArgumentException('Berkas harus berekstensi .' . implode(' atau .', $ekstensi) . '.');
        }
        if (!in_array(mime_content_type($berkas['tmp_name']), $tipe, true)) {
            throw new InvalidArgumentException("Isi berkas bukan teks $jenis.");
        }

        return file_get_contents($berkas['tmp_name']);
    }
}
