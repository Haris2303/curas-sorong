<?php

class Peta
{
    // semua kelurahan; kategori null bila tidak ada hasil pada proses itu
    public static function kelurahan(?int $prosesId): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT k.id, k.nama, k.distrik, k.geometry_json AS geometri, h.kategori
             FROM kelurahan k LEFT JOIN hasil_clustering h ON h.kelurahan_id = k.id AND h.proses_id = ?
             ORDER BY k.id'
        );
        $query->execute([$prosesId ?? 0]);

        return $query->fetchAll();
    }

    public static function rekap(): array
    {
        return Database::koneksi()->query(
            'SELECT kelurahan_id, tahun, jumlah_kasus, bulan_data FROM rekap_curas'
        )->fetchAll();
    }
}
