<?php

class AuthController
{
    public function formLogin(): Response
    {
        return Auth::sudahLogin() ? Response::alihkan('/admin') : $this->halamanLogin();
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

    private function halamanLogin(string $username = '', bool $gagal = false): Response
    {
        return halaman('admin/login', [
            'judul' => 'Login Admin',
            'css' => ['login'],
            'username' => $username,
            'gagal' => $gagal,
            'ringkasan' => Rekap::ringkasan(),
        ], 200, 'polos');
    }
}
