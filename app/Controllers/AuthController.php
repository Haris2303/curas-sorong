<?php

class AuthController
{
    public function formLogin(): Response
    {
        if (Auth::sudahLogin()) {
            return Response::alihkan('/admin');
        }

        return $this->halamanLogin(sesiHabis: ($_GET['sesi'] ?? '') === 'habis');
    }

    public function login(): Response
    {
        $username = trim(input('username'));
        if (Auth::login($username, input('password'))) {
            return Response::alihkan('/admin');
        }

        return $this->halamanLogin($username, true);
    }

    public function logout(): Response
    {
        Auth::logout();

        return Response::alihkan('/admin/login');
    }

    public function sesi(): Response
    {
        return Response::json(['sisa' => Auth::sisaSesi()]);
    }

    private function halamanLogin(string $username = '', bool $gagal = false, bool $sesiHabis = false): Response
    {
        return halaman('admin/login', [
            'judul' => 'Login Admin',
            'css' => ['login'],
            'username' => $username,
            'gagal' => $gagal,
            'sesiHabis' => $sesiHabis,
            'ringkasan' => Rekap::ringkasan(),
        ], 200, 'polos');
    }
}
