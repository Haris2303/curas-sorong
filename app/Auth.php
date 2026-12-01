<?php

class Auth
{
    // hash tiruan agar waktu respons sama walaupun username tidak ada
    private const HASH_TIRUAN = '$2y$10$5OWVIkwixgyZ.6VnzCqvX.jpILK3oTepBywRKd50nuY.dC.cVL3x.';

    public static function mulaiSesi(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('curas_sesi');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']),
        ]);
        session_start(['use_strict_mode' => 1, 'use_only_cookies' => 1]);
    }

    // dipanggil router sebelum setiap rute; null berarti permintaan diteruskan
    public static function periksa(string $metode, string $path): ?Response
    {
        $areaAdmin = str_starts_with("$path/", '/admin/');
        if (!$areaAdmin && $metode !== 'POST') {
            return null;
        }

        self::mulaiSesi();
        if ($areaAdmin && $path !== '/admin/login' && !self::sudahLogin()) {
            return Response::alihkan('/admin/login');
        }
        if ($metode === 'POST' && !self::tokenSah($_POST['_token'] ?? null)) {
            return halamanGalat(403);
        }

        return null;
    }

    public static function login(string $username, string $sandi): bool
    {
        $admin = Admin::cariUsername($username);
        $boleh = $admin && Admin::catatPercobaan($admin['id']);
        $cocok = password_verify($sandi, $admin['password_hash'] ?? self::HASH_TIRUAN);
        if (!$boleh || !$cocok) {
            return false;
        }

        Admin::hapusPercobaan($admin['id']);
        session_regenerate_id(true);
        $_SESSION = ['admin_id' => $admin['id']];

        return true;
    }

    public static function sudahLogin(): bool
    {
        return isset($_SESSION['admin_id']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        session_destroy();
        unset($cookie['lifetime']);
        setcookie(session_name(), '', ['expires' => 1] + $cookie);
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function tokenSah(mixed $token): bool
    {
        return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    }
}
