<?php

class Response
{
    public function __construct(
        public readonly string $isi,
        public readonly int $status = 200,
        public readonly string $tipe = 'text/html',
        public readonly array $header = [],
        public readonly ?string $gzip = null
    ) {
    }

    public static function alihkan(string $tujuan): self
    {
        return new self('', 303, header: ['Location' => $tujuan]);
    }

    public static function json(array $data, int $status = 200): self
    {
        return new self(json_encode($data), $status, 'application/json');
    }

    // ETag dari versi data; 304 dijawab tanpa membangun isi, $bangun mengembalikan [json, json terkompres]
    public static function jsonCache(string $versi, callable $bangun): self
    {
        $etag = '"' . $versi . '"';
        $header = ['ETag' => $etag, 'Cache-Control' => 'public, no-cache', 'Vary' => 'Accept-Encoding'];
        $punya = array_map('trim', explode(',', $_SERVER['HTTP_IF_NONE_MATCH'] ?? ''));
        if (in_array($etag, $punya, true)) {
            return new self('', 304, 'application/json', $header);
        }

        [$isi, $gzip] = $bangun();

        return new self($isi, 200, 'application/json', $header, $gzip);
    }

    public function kirim(): void
    {
        $isi = $this->isi;
        $header = $this->header;
        if ($this->bisaDikompres()) {
            $isi = $this->gzip ?? gzencode($isi, 6);
            $header['Content-Encoding'] = 'gzip';
            $header['Vary'] = 'Accept-Encoding';
        }

        http_response_code($this->status);
        header("Content-Type: {$this->tipe}; charset=utf-8");
        header('X-Content-Type-Options: nosniff');
        foreach ($header as $nama => $nilai) {
            header("$nama: $nilai");
        }
        echo $isi;
    }

    private function bisaDikompres(): bool
    {
        return $this->status === 200
            && $this->tipe === 'application/json'
            && strlen($this->isi) > 1024
            && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip');
    }
}
