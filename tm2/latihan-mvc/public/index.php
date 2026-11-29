<?php

// impor class request untuk parameter request capture di handlerequest tahap 3
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Periksa apakah aplikasi sedang dalam mode pemeliharaan
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
require $maintenance;
}

// 2. Muat autoloader Composer -> seluruh kelas dapat dipakai tanpa require manual
require __DIR__.'/../vendor/autoload.php';

// 3. Bangun aplikasi, tangani permintaan, kirim respons
(require_once __DIR__.'/../bootstrap/app.php') ->handleRequest(Request::capture());
