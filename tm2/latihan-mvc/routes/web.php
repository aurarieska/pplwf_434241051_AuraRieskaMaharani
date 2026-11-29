<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/', function () {
    return view('welcome');
});

// (a) Routing paling sederhana: mengembalikan teks langsung
Route::get('/halo', function () {
    return 'Halo, ini respons langsung dari closure.';
});

// (b) Routing dengan parameter dinamis
Route::get('/halo/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

// (c) Routing dengan parameter opsional dan nilai bawaan
Route::get('/produk/{kategori?}', function (?string $kategori = 'semua') {
    return "Menampilkan produk kategori: {$kategori}";
});

Route::get('/katalog',        [ProdukController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}',   [ProdukController::class, 'show'])->name('katalog.show')
     ->whereNumber('id');

Route::get('/katalog', function (Request $request) {
    Log::info('[1] ROUTER menerima permintaan', ['uri' => $request->path()]);
    return app(ProdukController::class)->index($request);
})->name('katalog.index');

// Routing baru: menampilkan produk berdasarkan nama kategori di URL
// Contoh: /katalog/kategori/aksesoris
Route::get('/katalog/kategori/{nama}', [ProdukController::class, 'byKategori'])
     ->name('katalog.kategori');


