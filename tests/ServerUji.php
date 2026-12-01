<?php

trait ServerUji
{
    private $server = null;

    protected function tearDown(): void
    {
        $this->matikanServer();
    }

    private function matikanServer(): void
    {
        if ($this->server) {
            proc_terminate($this->server);
            proc_close($this->server);
            $this->server = null;
        }
    }

    private function jalankanServer(array $env, array $ini = []): string
    {
        $this->matikanServer();
        $opsi = [];
        foreach ($ini as $nama => $nilai) {
            array_push($opsi, '-d', "$nama=$nilai");
        }
        $soket = stream_socket_server('tcp://127.0.0.1:0');
        $alamat = stream_socket_get_name($soket, false);
        fclose($soket);

        $kosong = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $this->server = proc_open(
            [PHP_BINARY, ...$opsi, '-S', $alamat, '-t', __DIR__ . '/../public'],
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

    // data berisi array berarti permintaan POST; pengalihan tidak diikuti
    private function minta(string $url, ?array $data = null, ?string $cookie = null): array
    {
        $http = ['ignore_errors' => true, 'follow_location' => 0, 'header' => []];
        if ($cookie !== null) {
            $http['header'][] = "Cookie: $cookie";
        }
        if ($data !== null) {
            $http['method'] = 'POST';
            $http['header'][] = 'Content-Type: application/x-www-form-urlencoded';
            $http['content'] = http_build_query($data);
        }

        return $this->jalankanPermintaan($url, $http);
    }

    // mengunggah satu berkas seperti formulir multipart/form-data
    private function kirimBerkas(string $url, array $data, string $isian, string $namaBerkas, string $isi, string $cookie): array
    {
        $batas = 'batas' . bin2hex(random_bytes(8));
        $badan = '';
        foreach ($data as $nama => $nilai) {
            $badan .= "--$batas\r\nContent-Disposition: form-data; name=\"$nama\"\r\n\r\n$nilai\r\n";
        }
        $badan .= "--$batas\r\nContent-Disposition: form-data; name=\"$isian\"; filename=\"$namaBerkas\"\r\n"
            . "Content-Type: application/octet-stream\r\n\r\n$isi\r\n--$batas--\r\n";

        return $this->jalankanPermintaan($url, [
            'ignore_errors' => true, 'follow_location' => 0, 'method' => 'POST', 'content' => $badan,
            'header' => ["Cookie: $cookie", "Content-Type: multipart/form-data; boundary=$batas"],
        ]);
    }

    private function jalankanPermintaan(string $url, array $http): array
    {
        $isi = file_get_contents($url, false, stream_context_create(['http' => $http]));
        preg_match('/\d{3}/', substr($http_response_header[0], 8), $status);

        return [(int) $status[0], $isi, implode("\n", $http_response_header)];
    }
}
