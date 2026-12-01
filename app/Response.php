<?php

class Response
{
    public function __construct(
        public readonly string $isi,
        public readonly int $status = 200,
        public readonly string $tipe = 'text/html',
        public readonly array $header = []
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

    public function kirim(): void
    {
        http_response_code($this->status);
        header("Content-Type: {$this->tipe}; charset=utf-8");
        header('X-Content-Type-Options: nosniff');
        foreach ($this->header as $nama => $nilai) {
            header("$nama: $nilai");
        }
        echo $this->isi;
    }
}
