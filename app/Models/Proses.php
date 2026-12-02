<?php

class Proses
{
    public static function riwayat(int $jumlah = 10): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT id, k, silhouette, status, mulai FROM proses_clustering ORDER BY id DESC LIMIT ?'
        );
        $query->bindValue(1, $jumlah, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }
}
