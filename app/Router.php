<?php

class Router
{
    private array $rute = [];

    public function __construct(private $penjaga = null)
    {
    }

    public function get(string $path, callable $aksi): void
    {
        $this->rute['GET'][$path] = $aksi;
    }

    public function post(string $path, callable $aksi): void
    {
        $this->rute['POST'][$path] = $aksi;
    }

    public function jalankan(string $metode, string $uri): Response
    {
        $path = '/' . trim(rawurldecode(strtok($uri, '?')), '/');
        $metode = $metode === 'HEAD' ? 'GET' : $metode;
        $aksi = $this->rute[$metode][$path] ?? null;

        try {
            $ditahan = $this->penjaga ? ($this->penjaga)($metode, $path) : null;
            return $ditahan ?? ($aksi ? $aksi() : halamanGalat(404));
        } catch (Throwable $galat) {
            error_log((string) $galat);
            return halamanGalat(500);
        }
    }
}
