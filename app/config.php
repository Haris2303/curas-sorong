<?php

function bacaEnv(string $file): array
{
    if (!is_file($file)) {
        return [];
    }

    $env = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
        $baris = trim($baris);
        if (str_starts_with($baris, '#') || !str_contains($baris, '=')) {
            continue;
        }
        [$kunci, $nilai] = explode('=', $baris, 2);
        $env[trim($kunci)] = trim(trim($nilai), '"\'');
    }

    return $env;
}

function config(): array
{
    $bawaan = [
        'APP_ENV' => 'production',
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'curas_sorong',
        'DB_USER' => 'root',
        'DB_PASS' => '',
    ];

    $cfg = array_merge($bawaan, bacaEnv(__DIR__ . '/../.env'));
    foreach (array_keys($bawaan) as $kunci) {
        $nilai = getenv($kunci);
        if ($nilai !== false) {
            $cfg[$kunci] = $nilai;
        }
    }

    return $cfg;
}
