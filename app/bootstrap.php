<?php

require_once __DIR__ . '/config.php';

// tahun berjalan mengikuti waktu Sorong (WIT)
date_default_timezone_set('Asia/Jayapura');

spl_autoload_register(function (string $kelas): void {
    foreach (['', 'Controllers/', 'Models/', 'Services/'] as $folder) {
        $file = __DIR__ . "/$folder$kelas.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// isian selain teks dianggap kosong
function teksDari(array $sumber, string $nama): string
{
    $nilai = $sumber[$nama] ?? '';

    return is_string($nilai) ? $nilai : '';
}

function input(string $nama): string
{
    return teksDari($_POST, $nama);
}

function kueri(string $nama): string
{
    return teksDari($_GET, $nama);
}

// membuang spasi berlebih dan karakter yang bukan UTF-8
function rapikan(string $teks): string
{
    return trim(preg_replace('/\s+/u', ' ', mb_scrub($teks, 'UTF-8')));
}

// nomor halaman di luar jangkauan dibawa ke halaman pertama atau terakhir
function batasHalaman(int $hal, int $total, int $perHal): int
{
    return max(1, min($hal, (int) ceil($total / $perHal)));
}

// "2026-12-01 13:10:00" menjadi "01 Des 2026, 13.10"
function formatWaktu(string $waktu): string
{
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($waktu);

    return date('d', $t) . ' ' . $bulan[(int) date('n', $t) - 1] . date(' Y, H.i', $t);
}

// 1234.5 menjadi "1.234,50"
function angkaId(float $nilai, int $desimal = 2): string
{
    return number_format($nilai, $desimal, ',', '.');
}

function tahunKini(): int
{
    return (int) date('Y');
}

// menyusun alamat dengan parameter yang terisi saja
function alamat(string $dasar, array $kueri): string
{
    $kueri = array_filter($kueri, fn ($nilai) => (string) $nilai !== '');

    return $dasar . ($kueri ? '?' . http_build_query($kueri) : '');
}

function simpanToast(string $judul, string $pesan, string $jenis = 'sukses'): void
{
    $_SESSION['toast'] = ['jenis' => $jenis, 'judul' => $judul, 'pesan' => $pesan];
}

// toast hanya tampil sekali
function ambilToast(): ?array
{
    $toast = $_SESSION['toast'] ?? null;
    unset($_SESSION['toast']);

    return $toast;
}

function csrfInput(): string
{
    return '<input type="hidden" name="_token" value="' . e(Auth::token()) . '">';
}

function render(string $view, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    try {
        require __DIR__ . "/Views/$view.php";
    } catch (Throwable $galat) {
        ob_end_clean();
        throw $galat;
    }

    return ob_get_clean();
}

function ikon(string $nama, int $ukuran = 20): string
{
    return render('components/ikon', compact('nama', 'ukuran'));
}

function ikonJenis(string $jenis): string
{
    return ['info' => 'info', 'sukses' => 'centang', 'peringatan' => 'peringatan', 'galat' => 'peringatan'][$jenis];
}

function halaman(string $view, array $data, int $status = 200, string $layout = 'utama'): Response
{
    $data['isi'] = render($view, $data);

    return new Response(render("layouts/$layout", $data), $status);
}

function halamanGalat(int $kode): Response
{
    $teks = [
        403 => ['Permintaan ditolak', 'Formulir sudah tidak berlaku. Muat ulang halaman sebelumnya lalu coba lagi.'],
        404 => ['Halaman tidak ditemukan', 'Alamat yang dibuka tidak ada atau sudah dipindahkan.'],
        413 => ['Berkas terlalu besar', 'Ukuran kiriman melebihi batas server. Pilih berkas yang lebih kecil.'],
        500 => ['Terjadi kesalahan', 'Server tidak dapat memproses permintaan. Coba lagi beberapa saat lagi.'],
    ];
    [$judul, $pesan] = $teks[$kode];

    return halaman('components/galat', compact('kode', 'judul', 'pesan'), $kode);
}
