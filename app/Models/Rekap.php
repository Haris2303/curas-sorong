<?php

class Rekap
{
    public static function ringkasan(): array
    {
        return Database::koneksi()->query(
            'SELECT (SELECT COUNT(*) FROM kelurahan) AS kelurahan,
                    (SELECT COUNT(DISTINCT distrik) FROM kelurahan) AS distrik,
                    COALESCE(SUM(jumlah_kasus), 0) AS kasus,
                    MIN(tahun) AS awal,
                    MAX(tahun) AS akhir
             FROM rekap_curas'
        )->fetch();
    }
}
