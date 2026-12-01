<?php

class Response
{
    public function __construct(
        public readonly string $isi,
        public readonly int $status = 200,
        public readonly string $tipe = 'text/html'
    ) {
    }

    public function kirim(): void
    {
        http_response_code($this->status);
        header("Content-Type: {$this->tipe}; charset=utf-8");
        header('X-Content-Type-Options: nosniff');
        echo $this->isi;
    }
}
