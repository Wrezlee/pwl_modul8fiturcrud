<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;

// HALAMAN STATIC
Route::view('/', 'welcome');
Route::view('/lat', 'latihan');
Route::view('/bio', 'biodata');
Route::view('/nilai1', 'getnilai1');
Route::view('/nilai2', 'getnilai2');
Route::view('/home', 'home');
Route::view('/transaksi', 'transaksi');
Route::view('/umkm', 'umkm');

// PRAKTIKUM CONTROLLER
Route::get('/praktikum/home', [PraktikumController::class, 'home']);
Route::get('/praktikum/produk', [PraktikumController::class, 'product']);
Route::get('/praktikum/transaksi', [PraktikumController::class, 'transaction']);
Route::get('/praktikum/laporan', [PraktikumController::class, 'report']);



// Export Excel
Route::get('/produk/export/excel', [ProdukController::class, 'excel'])->name('produk.excel');
// Export PDF
Route::get('/produk/export/pdf', [ProdukController::class, 'pdf'])->name('produk.pdf');
// Chart
Route::get('/produk/chart', [ProdukController::class, 'chart'])->name('produk.chart');


//login
Route::get('home', function () {
    return view('home');
});

Route::middleware (['auth','admin']) -> group (function () {
    // PRODUK
    Route::get('/tampil-produk', [ProdukController::class, 'index'])->name('tampil-produk');
    Route::get('/tambah-produk', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/tampil-produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});

Route::middleware (['auth','admin']) -> group (function () {
    // KATEGORI
    Route::get('/tampil-kategori', [KategoriController::class, 'index'])->name('tampil-kategori');
    Route::get('/tambah-kategori', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/tampil-kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
});

Route::middleware (['auth','kasir']) -> group (function () {
    Route::view('/laporan', 'laporan');
});
