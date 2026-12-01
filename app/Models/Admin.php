<?php

class Admin
{
    public static function cariUsername(string $username): ?array
    {
        $query = Database::koneksi()->prepare('SELECT id, password_hash FROM admin WHERE username = ?');
        $query->execute([$username]);

        return $query->fetch() ?: null;
    }
}
