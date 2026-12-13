<?php

use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Pelanggan
Route::get('/', fn () => view('welcome'));
Route::get('/beli-sepeda', fn () => view('beli-sepeda'));
Route::get('/beli-aksesori', fn () => view('beli-aksesori'));
Route::get('/aksesori', fn () => view('beli-aksesori'));
Route::get('/sewa-sepeda', fn () => view('sewa-sepeda'));
Route::get('/servis', fn () => view('servis-sepeda'));
Route::get('/aksesori-hal2', fn () => view('beli-aksesori-hal2'));
Route::get('/detail-aksesori', fn () => view('detail-aksesori'));

// Autentikasi
Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/quick-login', [AuthController::class, 'quickLocalLogin'])->name('auth.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Panel Admin Terproteksi
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/produk');

    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::get('/tambah', [ProdukController::class, 'create'])->name('create');
        Route::post('/simpan', [ProdukController::class, 'store'])->name('store');
        Route::get('/{produk}/edit', [ProdukController::class, 'edit'])->name('edit');
        Route::put('/{produk}/update', [ProdukController::class, 'update'])->name('update');
        Route::post('/{produk}/toggle', [ProdukController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{produk}/hapus', [ProdukController::class, 'destroy'])->name('destroy');
    });
});