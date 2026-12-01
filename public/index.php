<?php

require __DIR__ . '/../app/bootstrap.php';

// galat PHP hanya dicatat ke log, tidak ditampilkan ke pengunjung
ini_set('display_errors', '0');

$router = new Router();

$router->jalankan($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'])->kirim();
