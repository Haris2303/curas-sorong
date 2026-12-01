<?php

trait ServerUji
{
    private $server = null;

    protected function tearDown(): void
    {
        if ($this->server) {
            proc_terminate($this->server);
            proc_close($this->server);
        }
    }

    private function jalankanServer(array $env): string
    {
        $soket = stream_socket_server('tcp://127.0.0.1:0');
        $alamat = stream_socket_get_name($soket, false);
        fclose($soket);

        $kosong = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $this->server = proc_open(
            [PHP_BINARY, '-S', $alamat, '-t', __DIR__ . '/../public'],
            [1 => ['file', $kosong, 'w'], 2 => ['file', $kosong, 'w']],
            $pipa,
            null,
            array_merge(getenv(), $env)
        );

        for ($coba = 0; $coba < 50; $coba++) {
            // di Windows, menyambung ke port yang belum siap memakan sekitar dua detik
            usleep(150_000);
            if ($tes = @fsockopen('tcp://' . $alamat)) {
                fclose($tes);
                return "http://$alamat";
            }
        }
        $this->fail('Server uji tidak mau jalan');
    }

    private function minta(string $url): array
    {
        $isi = file_get_contents($url, false, stream_context_create(['http' => ['ignore_errors' => true]]));
        preg_match('/\d{3}/', substr($http_response_header[0], 8), $status);

        return [(int) $status[0], $isi, implode("\n", $http_response_header)];
    }
}
