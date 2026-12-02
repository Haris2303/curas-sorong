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

    // penanda keadaan data peta; berubah bila proses aktif, kelurahan, atau rekap berubah
    public static function versi(): string
    {
        $baris = Database::koneksi()->query(
            "SELECT (SELECT COALESCE(MAX(id), 0) FROM proses_clustering WHERE is_aktif = 1) AS proses,
                    (SELECT CONCAT_WS('|', COUNT(*), COALESCE(MAX(updated_at), 0)) FROM kelurahan) AS kelurahan,
                    (SELECT CONCAT_WS('|', COUNT(*), COALESCE(SUM(jumlah_kasus), 0), COALESCE(MAX(updated_at), 0)) FROM rekap_curas) AS rekap"
        )->fetch();

        return md5(implode('#', $baris));
    }

    // alternatif teks untuk peta: semua kelurahan, termasuk yang belum punya batas wilayah
    public static function daftarTeks(?int $prosesId): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT k.nama, k.distrik, h.kategori, COALESCE(SUM(r.jumlah_kasus), 0) AS kasus
             FROM kelurahan k
             LEFT JOIN hasil_clustering h ON h.kelurahan_id = k.id AND h.proses_id = ?
             LEFT JOIN rekap_curas r ON r.kelurahan_id = k.id
             GROUP BY k.id, k.nama, k.distrik, h.kategori
             ORDER BY k.nama'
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

    // nama memuat kata kunci; yang diawali kata kunci lebih dulu. Hasil: [daftar maksimal $batas, total yang cocok]
    public static function cari(string $kata, ?int $prosesId, int $batas): array
    {
        $db = Database::koneksi();
        $pola = '%' . addcslashes($kata, '\%_') . '%';
        $awalan = addcslashes($kata, '\%_') . '%';

        $jumlah = $db->prepare('SELECT COUNT(*) FROM kelurahan WHERE nama LIKE ?');
        $jumlah->execute([$pola]);

        $daftar = $db->prepare(
            'SELECT k.nama, k.distrik, h.kategori
             FROM kelurahan k LEFT JOIN hasil_clustering h ON h.kelurahan_id = k.id AND h.proses_id = ?
             WHERE k.nama LIKE ?
             ORDER BY (k.nama LIKE ?) DESC, k.nama
             LIMIT ?'
        );
        $daftar->bindValue(1, $prosesId ?? 0, PDO::PARAM_INT);
        $daftar->bindValue(2, $pola);
        $daftar->bindValue(3, $awalan);
        $daftar->bindValue(4, $batas, PDO::PARAM_INT);
        $daftar->execute();

        return [$daftar->fetchAll(), (int) $jumlah->fetchColumn()];
    }

    // satu nama kelurahan untuk contoh pada kolom cari; null bila tabel kosong
    public static function contoh(): ?string
    {
        return Database::koneksi()->query('SELECT nama FROM kelurahan ORDER BY id LIMIT 1')->fetchColumn() ?: null;
    }
}
