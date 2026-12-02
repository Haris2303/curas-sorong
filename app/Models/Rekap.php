<?php

class Rekap
{
    // tahun => bulan data paling sedikit; kurang dari 12 berarti tahunnya masih berjalan
    public static function daftarTahun(): array
    {
        return Database::koneksi()->query(
            'SELECT tahun, MIN(bulan_data) FROM rekap_curas GROUP BY tahun ORDER BY tahun'
        )->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function ada(int $kelurahanId, int $tahun): bool
    {
        $query = Database::koneksi()->prepare('SELECT 1 FROM rekap_curas WHERE kelurahan_id = ? AND tahun = ?');
        $query->execute([$kelurahanId, $tahun]);

        return (bool) $query->fetchColumn();
    }

    // menambah rekap, atau mengganti isinya bila kelurahan dan tahun itu sudah ada
    public static function simpan(int $kelurahanId, array $data): void
    {
        $query = Database::koneksi()->prepare(
            'INSERT INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE jumlah_kasus = ?, bulan_data = ?'
        );
        $query->execute([
            $kelurahanId, $data['tahun'], $data['jumlah_kasus'], $data['bulan_data'],
            $data['jumlah_kasus'], $data['bulan_data'],
        ]);
    }

    // satu perintah untuk semua baris; baris dengan kelurahan dan tahun yang sama diganti
    public static function gantiBanyak(array $daftar): void
    {
        $tanda = implode(', ', array_fill(0, count($daftar), '(?, ?, ?, ?)'));
        $isian = [];
        foreach ($daftar as $data) {
            array_push($isian, $data['kelurahan_id'], $data['tahun'], $data['jumlah_kasus'], $data['bulan_data']);
        }
        $query = Database::koneksi()->prepare(
            "REPLACE INTO rekap_curas (kelurahan_id, tahun, jumlah_kasus, bulan_data) VALUES $tanda"
        );
        $query->execute($isian);
    }

    // false bila rekapnya memang tidak ada
    public static function hapus(int $kelurahanId, int $tahun): bool
    {
        $query = Database::koneksi()->prepare('DELETE FROM rekap_curas WHERE kelurahan_id = ? AND tahun = ?');
        $query->execute([$kelurahanId, $tahun]);

        return $query->rowCount() === 1;
    }

    // hasil: [kelurahan_id][tahun] => baris rekap
    public static function untukKelurahan(array $id): array
    {
        if (!$id) {
            return [];
        }
        $tanda = implode(',', array_fill(0, count($id), '?'));
        $query = Database::koneksi()->prepare(
            "SELECT kelurahan_id, tahun, jumlah_kasus, bulan_data FROM rekap_curas WHERE kelurahan_id IN ($tanda)"
        );
        $query->execute($id);

        $hasil = [];
        foreach ($query as $baris) {
            $hasil[$baris['kelurahan_id']][$baris['tahun']] = $baris;
        }

        return $hasil;
    }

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

    // tahun => [kasus, bulan]; bulan kurang dari 12 berarti tahun berjalan
    public static function totalPerTahun(): array
    {
        $baris = Database::koneksi()->query(
            'SELECT tahun, SUM(jumlah_kasus) AS kasus, MIN(bulan_data) AS bulan FROM rekap_curas GROUP BY tahun ORDER BY tahun'
        )->fetchAll();

        return array_column($baris, null, 'tahun');
    }
}
