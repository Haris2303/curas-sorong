<?php

class Hasil
{
    public static function hitung(int $prosesId, ?string $kategori): int
    {
        $query = Database::koneksi()->prepare(
            'SELECT COUNT(*) FROM hasil_clustering WHERE proses_id = ?' . ($kategori ? ' AND kategori = ?' : '')
        );
        $query->execute(array_filter([$prosesId, $kategori]));

        return (int) $query->fetchColumn();
    }

    // Tinggi dulu, lalu skor (rata-rata empat nilai ternormalisasi) turun
    public static function daftar(int $prosesId, ?string $kategori, int $lewati, int $jumlah): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT k.nama, k.distrik, h.cluster, h.kategori, (h.n1 + h.n2 + h.n3 + h.n4) / 4 AS skor
             FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id
             WHERE h.proses_id = ?' . ($kategori ? ' AND h.kategori = ?' : '') . "
             ORDER BY FIELD(h.kategori, 'Tinggi', 'Sedang', 'Rendah'), skor DESC, k.nama
             LIMIT ? OFFSET ?"
        );
        foreach (array_filter([$prosesId, $kategori]) as $i => $nilai) {
            $query->bindValue($i + 1, $nilai);
        }
        $terakhir = $kategori ? 3 : 2;
        $query->bindValue($terakhir, $jumlah, PDO::PARAM_INT);
        $query->bindValue($terakhir + 1, $lewati, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }

    public static function untukPeta(int $prosesId): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT k.nama, h.kategori, k.geometry_json AS geometri
             FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id
             WHERE h.proses_id = ? AND k.geometry_json IS NOT NULL'
        );
        $query->execute([$prosesId]);

        return $query->fetchAll();
    }

    // kategori => jumlah kelurahan
    public static function jumlahKategori(int $prosesId): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT kategori, COUNT(*) FROM hasil_clustering WHERE proses_id = ? GROUP BY kategori'
        );
        $query->execute([$prosesId]);

        return $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // nilai asli X1-X4, Tinggi dulu lalu skor turun
    public static function ringkas(int $prosesId, int $jumlah): array
    {
        $query = Database::koneksi()->prepare(
            "SELECT k.nama, h.x1, h.x2, h.x3, h.x4, h.cluster, h.kategori
             FROM hasil_clustering h JOIN kelurahan k ON k.id = h.kelurahan_id
             WHERE h.proses_id = ?
             ORDER BY FIELD(h.kategori, 'Tinggi', 'Sedang', 'Rendah'), (h.n1 + h.n2 + h.n3 + h.n4) DESC, k.nama
             LIMIT ?"
        );
        $query->bindValue(1, $prosesId, PDO::PARAM_INT);
        $query->bindValue(2, $jumlah, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }
}
