<?php

class CachePeta
{
    public const FOLDER = __DIR__ . '/../../storage/cache';

    // hasil: [json, json terkompres]; dibangun sekali per versi data lalu dibaca dari berkas
    public static function ambil(string $versi, callable $bangun): array
    {
        $dasar = self::FOLDER . "/peta-$versi.json";
        if (is_file($dasar) && is_file("$dasar.gz")) {
            return [file_get_contents($dasar), file_get_contents("$dasar.gz")];
        }

        $json = $bangun();
        $gzip = gzencode($json, 9);
        self::simpan($dasar, $json, $gzip);

        return [$json, $gzip];
    }

    // cache hanya mempercepat; bila folder tidak bisa ditulis, aplikasi tetap jalan
    private static function simpan(string $dasar, string $json, string $gzip): void
    {
        if (!is_dir(self::FOLDER) && !@mkdir(self::FOLDER, 0775, true) && !is_dir(self::FOLDER)) {
            return;
        }
        foreach (glob(self::FOLDER . '/peta-*') ?: [] as $lama) {
            if (!str_starts_with($lama, $dasar)) {
                @unlink($lama);
            }
        }
        // tulis ke berkas sementara lalu ganti nama agar pembaca tidak melihat berkas setengah jadi
        foreach ([$dasar => $json, "$dasar.gz" => $gzip] as $berkas => $isi) {
            $sementara = $berkas . '.' . getmypid() . '.tmp';
            if (@file_put_contents($sementara, $isi) !== false) {
                @rename($sementara, $berkas);
            }
        }
    }
}
