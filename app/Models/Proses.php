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

    public static function terakhir(): ?array
    {
        $baris = Database::koneksi()->query(
            'SELECT id, status, langkah, pesan_error FROM proses_clustering ORDER BY id DESC LIMIT 1'
        )->fetch();

        return $baris ?: null;
    }

    public static function cari(int $id): ?array
    {
        $query = Database::koneksi()->prepare(
            'SELECT id, k, seed, silhouette, wcss, iterasi, status, langkah, pesan_error, centroid_json, mulai, selesai
             FROM proses_clustering WHERE id = ?'
        );
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public static function aktif(): ?array
    {
        $baris = Database::koneksi()->query('SELECT id, mulai FROM proses_clustering WHERE is_aktif = 1 LIMIT 1')->fetch();

        return $baris ?: null;
    }
}
