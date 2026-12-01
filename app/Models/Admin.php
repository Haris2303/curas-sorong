<?php

class Admin
{
    private const BATAS_GAGAL = 5;
    private const MENIT_KUNCI = 15;

    public static function cariUsername(string $username): ?array
    {
        $query = Database::koneksi()->prepare('SELECT id, password_hash FROM admin WHERE username = ?');
        $query->execute([$username]);

        return $query->fetch() ?: null;
    }

    // dihitung gagal sebelum sandi diperiksa agar permintaan serentak tidak melewati batas; false bila terkunci
    public static function catatPercobaan(int $id): bool
    {
        // MySQL mengisi SET berurutan, jadi failed_attempts membaca locked_until yang baru
        $query = Database::koneksi()->prepare(
            'UPDATE admin
             SET locked_until = IF(failed_attempts + 1 >= ?, NOW() + INTERVAL ? MINUTE, NULL),
                 failed_attempts = IF(locked_until IS NULL, failed_attempts + 1, 0)
             WHERE id = ? AND (locked_until IS NULL OR locked_until <= NOW())'
        );
        $query->execute([self::BATAS_GAGAL, self::MENIT_KUNCI, $id]);

        return $query->rowCount() === 1;
    }

    public static function hapusPercobaan(int $id): void
    {
        $query = Database::koneksi()->prepare('UPDATE admin SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $query->execute([$id]);
    }
}
