<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController    as AdminProduk;
use App\Http\Controllers\Admin\PenjualanController as AdminPenjualan;
use App\Http\Controllers\Admin\PelangganController as AdminPelanggan;
use App\Http\Controllers\Admin\KategoriController  as AdminKategori;
use App\Http\Controllers\Pembeli\HomeController;
use App\Http\Controllers\Pembeli\PenjualanController as PembeliPenjualan;
use App\Http\Controllers\Pembeli\KeranjangController;

// ── Root ───────────────────────────────────────────────────
Route::get('/', fn() => redirect('/login'));

// ── Auth ───────────────────────────────────────────────────
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// ── Admin ──────────────────────────────────────────────────
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Produk CRUD
    Route::get('/produk',           [AdminProduk::class, 'index']);
    Route::get('/produk/tambah',    [AdminProduk::class, 'create']);
    Route::post('/produk',          [AdminProduk::class, 'store']);
    Route::get('/produk/{id}/edit', [AdminProduk::class, 'edit']);
    Route::put('/produk/{id}',      [AdminProduk::class, 'update']);
    Route::delete('/produk/{id}',   [AdminProduk::class, 'destroy']);

    // Kategori CRUD (semua dari 1 halaman)
    Route::get('/kategori',         [AdminKategori::class, 'index']);
    Route::post('/kategori',        [AdminKategori::class, 'store']);
    Route::put('/kategori/{id}',    [AdminKategori::class, 'update']);
    Route::delete('/kategori/{id}', [AdminKategori::class, 'destroy']);

    // Penjualan
    Route::get('/penjualan',        [AdminPenjualan::class, 'index']);
    Route::get('/penjualan/{id}',   [AdminPenjualan::class, 'show']);

    // Pelanggan
    Route::get('/pelanggan',        [AdminPelanggan::class, 'index']);
});

// ── Pembeli ────────────────────────────────────────────────
Route::prefix('pembeli')->middleware(['auth', 'pembeli'])->group(function () {

    // Toko & checkout langsung
    Route::get('/home',             [HomeController::class,   'index']);
    Route::get('/checkout',         [PembeliPenjualan::class, 'create']);
    Route::post('/beli',            [PembeliPenjualan::class, 'store']);
    Route::get('/riwayat',          [PembeliPenjualan::class, 'riwayat']);

    // Keranjang
    Route::get('/keranjang',        [KeranjangController::class, 'index']);
    Route::post('/keranjang/tambah',[KeranjangController::class, 'tambah']);
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'update']);
    Route::post('/keranjang/hapus/{id}',  [KeranjangController::class, 'hapus']);
    Route::post('/keranjang/checkout',    [KeranjangController::class, 'checkout']);
});