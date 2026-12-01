<?php

// aturan yang sama diperiksa juga di rekap.js agar galat langsung terlihat
class ValidasiRekap
{
    public const TAHUN_AWAL = 2023;
    public const KASUS_MAKS = 100000;

    public static function periksa(array $isian, int $tahunKini): array
    {
        return array_filter([
            'tahun' => self::tahun($isian['tahun'], $tahunKini),
            'jumlah_kasus' => self::jumlahKasus($isian['jumlah_kasus']),
            'bulan_data' => self::bulanData($isian['bulan_data'], $isian['tahun'], $tahunKini),
        ]);
    }

    private static function tahun(string $tahun, int $tahunKini): ?string
    {
        if ($tahun === '') {
            return 'Tahun wajib diisi';
        }
        if (!self::bulat($tahun)) {
            return 'Tahun harus berupa angka';
        }
        if ($tahun < self::TAHUN_AWAL || $tahun > $tahunKini) {
            return 'Tahun harus antara ' . self::TAHUN_AWAL . " dan $tahunKini";
        }

        return null;
    }

    private static function jumlahKasus(string $jumlah): ?string
    {
        if ($jumlah === '') {
            return 'Jumlah kasus wajib diisi';
        }
        if (preg_match('/^-\d*([.,]\d+)?\z/', $jumlah)) {
            return 'Jumlah kasus tidak boleh negatif';
        }
        if (!self::bulat($jumlah)) {
            return 'Jumlah kasus harus bilangan bulat';
        }
        if ((int) $jumlah > self::KASUS_MAKS) {
            return 'Jumlah kasus maksimal ' . self::KASUS_MAKS;
        }

        return null;
    }

    private static function bulanData(string $bulan, string $tahun, int $tahunKini): ?string
    {
        if ($bulan === '') {
            return 'Jumlah bulan data wajib diisi';
        }
        if (!self::bulat($bulan) || $bulan < 1 || $bulan > 12) {
            return 'Bulan data harus antara 1 dan 12';
        }
        // tahun yang sudah lewat pasti punya data penuh
        if (!self::tahun($tahun, $tahunKini) && $tahun < $tahunKini && (int) $bulan !== 12) {
            return 'Tahun penuh wajib 12 bulan data';
        }

        return null;
    }

    private static function bulat(string $teks): bool
    {
        return preg_match('/^\d+\z/', $teks) === 1;
    }
}
