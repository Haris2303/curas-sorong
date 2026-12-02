<?php

require __DIR__ . '/../app/bootstrap.php';

// galat PHP hanya dicatat ke log, tidak ditampilkan ke pengunjung
ini_set('display_errors', '0');

$router = new Router([Auth::class, 'periksa']);
$router->get('/', [new PublicController(), 'beranda']);
$router->get('/tentang', [new PublicController(), 'tentang']);
$router->get('/api/cari', [new PublicController(), 'apiCari']);
$router->get('/api/peta', [new PublicController(), 'apiPeta']);
$router->get('/health', [new PublicController(), 'health']);
$router->get('/admin', [new DashboardController(), 'index']);
$router->get('/admin/login', [new AuthController(), 'formLogin']);
$router->post('/admin/login', [new AuthController(), 'login']);
$router->post('/admin/logout', [new AuthController(), 'logout']);
$router->get('/admin/sesi', [new AuthController(), 'sesi']);
$router->post('/admin/sesi', [new AuthController(), 'sesi']);
$router->get('/admin/kasus', [new KasusController(), 'index']);
$router->post('/admin/kasus', [new KasusController(), 'tambah']);
$router->post('/admin/kasus/ubah', [new KasusController(), 'ubah']);
$router->post('/admin/kasus/hapus', [new KasusController(), 'hapus']);
$router->get('/admin/kasus/impor', [new ImporRekapController(), 'form']);
$router->post('/admin/kasus/impor', [new ImporRekapController(), 'pratinjau']);
$router->post('/admin/kasus/impor/simpan', [new ImporRekapController(), 'simpan']);
$router->get('/admin/wilayah',[new WilayahController(), 'index']);
$router->post('/admin/wilayah', [new WilayahController(), 'tambah']);
$router->post('/admin/wilayah/ubah', [new WilayahController(), 'ubah']);
$router->post('/admin/wilayah/hapus', [new WilayahController(), 'hapus']);
$router->post('/admin/wilayah/impor', [new WilayahController(), 'impor']);
$router->get('/admin/proses', [new ProsesController(), 'index']);
$router->post('/admin/proses/jalankan', [new ProsesController(), 'jalankan']);
$router->get('/admin/proses/status', [new ProsesController(), 'status']);
$router->get('/admin/hasil', [new HasilController(), 'index']);
if (config()['APP_ENV'] === 'dev') {
    $router->get('/_komponen', fn () => halaman('public/komponen', ['judul' => 'Komponen', 'css' => ['dev']], 200, 'polos'));
}

$router->jalankan($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'])->kirim();
