<?php

class Kelurahan
{
    public static function ringkasan(): array
    {
        return Database::koneksi()->query(
            'SELECT COUNT(*) AS total, COUNT(DISTINCT distrik) AS distrik, COUNT(*) - COUNT(geometry_json) AS tanpa_batas
             FROM kelurahan'
        )->fetch();
    }

    public static function hitung(string $cari): int
    {
        $query = Database::koneksi()->prepare('SELECT COUNT(*) FROM kelurahan WHERE nama LIKE ?');
        $query->execute([self::pola($cari)]);

        return $query->fetchColumn();
    }

    public static function daftar(string $cari, int $lewati, int $jumlah): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT id, kode, nama, distrik, geometry_json IS NOT NULL AS ada_batas
             FROM kelurahan WHERE nama LIKE ? ORDER BY nama, distrik LIMIT ? OFFSET ?'
        );
        $query->bindValue(1, self::pola($cari));
        $query->bindValue(2, $jumlah, PDO::PARAM_INT);
        $query->bindValue(3, $lewati, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll();
    }

    public static function daftarDistrik(): array
    {
        return Database::koneksi()->query('SELECT DISTINCT distrik FROM kelurahan ORDER BY distrik')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function cari(int $id): ?array
    {
        $query = Database::koneksi()->prepare('SELECT id, kode, nama, distrik FROM kelurahan WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    // apakah kode, atau pasangan nama dan distrik, sudah dipakai wilayah lain
    public static function cekKembar(array $data, int $kecualiId): array
    {
        $query = Database::koneksi()->prepare(
            'SELECT EXISTS(SELECT 1 FROM kelurahan WHERE kode = ? AND id <> ?) AS kode,
                    EXISTS(SELECT 1 FROM kelurahan WHERE nama = ? AND distrik = ? AND id <> ?) AS nama'
        );
        $query->execute([$data['kode'], $kecualiId, $data['nama'], $data['distrik'], $kecualiId]);

        return $query->fetch();
    }

    public static function semua(): array
    {
        return Database::koneksi()->query('SELECT id, kode, nama, distrik FROM kelurahan ORDER BY nama, distrik')->fetchAll();
    }

    // dikirim per baris agar berkas besar tidak melewati batas ukuran satu paket MySQL
    public static function simpanBatas(array $geometri): void
    {
        $pdo = Database::koneksi();
        $query = $pdo->prepare('UPDATE kelurahan SET geometry_json = ? WHERE id = ?');
        $pdo->beginTransaction();
        foreach ($geometri as $id => $json) {
            $query->execute([$json, $id]);
        }
        $pdo->commit();
    }

    public static function tambah(array $data): void
    {
        $query = Database::koneksi()->prepare('INSERT INTO kelurahan (kode, nama, distrik) VALUES (?, ?, ?)');
        $query->execute([$data['kode'], $data['nama'], $data['distrik']]);
    }

    public static function ubah(int $id, array $data): void
    {
        $query = Database::koneksi()->prepare('UPDATE kelurahan SET kode = ?, nama = ?, distrik = ? WHERE id = ?');
        $query->execute([$data['kode'], $data['nama'], $data['distrik'], $id]);
    }

    // rekap dan hasil milik wilayah ini ikut terhapus lewat ON DELETE CASCADE
    public static function hapus(int $id): void
    {
        $query = Database::koneksi()->prepare('DELETE FROM kelurahan WHERE id = ?');
        $query->execute([$id]);
    }

    // % dan _ yang diketik pengguna dicari apa adanya
    private static function pola(string $cari): string
    {
        return '%' . addcslashes($cari, '%_\\') . '%';
    }
}
