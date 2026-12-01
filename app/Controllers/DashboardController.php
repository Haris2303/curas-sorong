<?php

class DashboardController
{
    public function index(): Response
    {
        return halaman('admin/dashboard', [
            'judul' => 'Dashboard Admin',
            'keterangan' => 'Ringkasan data CURAS dan hasil pengelompokan K-Means',
            'menu' => '/admin',
        ], 200, 'admin');
    }
}
