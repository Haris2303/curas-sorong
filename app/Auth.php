<?php

class Auth
{
    public const BATAS_SESI = 1800;

    // jalur yang dipanggil fetch dan membutuhkan balasan JSON saat sesi habis
    private const JALUR_JSON = ['/admin/sesi', '/admin/proses/status', '/admin/proses/jalankan'];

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
        // berkas sesi disimpan lebih lama dari batasnya agar sesi yang habis masih dikenali
        session_start(['use_strict_mode' => 1, 'use_only_cookies' => 1, 'gc_maxlifetime' => self::BATAS_SESI * 2]);
    }

    // dipanggil router sebelum setiap rute; null berarti permintaan diteruskan
    public static function periksa(string $metode, string $path): ?Response
    {
        $areaAdmin = str_starts_with("$path/", '/admin/');
        if (!$areaAdmin && $metode !== 'POST') {
            return null;
        }

        self::mulaiSesi();
        if ($areaAdmin && $path !== '/admin/login') {
            $ditolak = self::periksaSesi($metode, $path);
            if ($ditolak) {
                return $ditolak;
            }
        }
        if ($metode === 'POST' && self::kirimanTerpotong()) {
            return halamanGalat(413);
        }
        if ($metode === 'POST' && !self::tokenSah($_POST['_token'] ?? null)) {
            return halamanGalat(403);
        }

        return null;
    }

    // PHP mengosongkan seluruh isian bila unggahan melewati post_max_size
    private static function kirimanTerpotong(): bool
    {
        return !$_POST && !$_FILES && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
            && str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data');
    }

    private static function periksaSesi(string $metode, string $path): ?Response
    {
        $habis = self::sudahLogin() && self::sisaSesi() <= 0;
        if ($habis) {
            self::logout();
        }
        if (!self::sudahLogin()) {
            if (in_array($path, self::JALUR_JSON, true)) {
                return Response::json(['sisa' => 0], 401);
            }
            return Response::alihkan($habis ? '/admin/login?sesi=habis' : '/admin/login');
        }

        // pengecekan otomatis dari browser tidak dihitung sebagai aktivitas
        if ($path !== '/admin/sesi' || $metode === 'POST') {
            $_SESSION['aktif'] = time();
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
        $_SESSION = ['admin_id' => $admin['id'], 'aktif' => time()];

        return true;
    }

    public static function sisaSesi(): int
    {
        return self::BATAS_SESI - (time() - ($_SESSION['aktif'] ?? 0));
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
