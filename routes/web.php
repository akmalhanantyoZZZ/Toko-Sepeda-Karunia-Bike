<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesananBeliController;
use App\Http\Controllers\Admin\PesananSewaController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\ServisController as AdminServisController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembayaranController as PelangganPembayaranController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\SewaController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Pelanggan
Route::get('/', [KatalogController::class, 'beranda'])->name('beranda');
Route::get('/beli-sepeda', [KatalogController::class, 'beliSepeda'])->name('katalog.sepeda');
Route::get('/beli-aksesori', [KatalogController::class, 'beliAksesori'])->name('katalog.aksesori');
Route::get('/aksesori', [KatalogController::class, 'beliAksesori']);
Route::get('/produk/{product}', [KatalogController::class, 'detailProduk'])->name('produk.detail');

// Modul Sewa Sepeda
Route::get('/sewa-sepeda', [SewaController::class, 'index'])->name('sewa.index');
Route::post('/sewa-sepeda', [SewaController::class, 'store'])->name('sewa.store');
Route::get('/sewa-berhasil/{kodeSewa}', [SewaController::class, 'berhasil'])->middleware('auth')->name('sewa.berhasil');

// Modul Booking Servis
Route::get('/servis', [ServisController::class, 'index'])->name('servis.index');
Route::post('/servis', [ServisController::class, 'store'])->name('servis.store');

// Halaman Cek Status & Riwayat Transaksi
Route::get('/cek-status', [CekStatusController::class, 'index'])->name('cek-status');
Route::post('/cek-status', [CekStatusController::class, 'index'])->name('cek-status.search');

// Akun pelanggan
Route::middleware('auth')->group(function () {
    Route::get('/akun-saya', [AkunController::class, 'index'])->name('akun.index');
    Route::put('/akun-saya/no-wa', [AkunController::class, 'updateNoWa'])->name('akun.update-no-wa');

    // Simulasi pembayaran QRIS, virtual account, dan e-wallet
    Route::get('/pembayaran/{kode}', [PelangganPembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{kode}', [PelangganPembayaranController::class, 'bayar'])->name('pembayaran.bayar');
});

// Keranjang Belanja & Checkout
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{product}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/update/{productId}', [KeranjangController::class, 'updateQty'])->name('keranjang.update');
Route::delete('/keranjang/hapus/{productId}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
Route::get('/checkout', [KeranjangController::class, 'showCheckout'])->name('checkout.index');
Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('keranjang.checkout');
Route::get('/checkout/berhasil/{kodeOrder}', [KeranjangController::class, 'berhasil'])->middleware('auth')->name('checkout.berhasil');

// Autentikasi
Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/quick-login', [AuthController::class, 'quickLocalLogin'])->name('auth.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Panel Admin Terproteksi
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::prefix('pesanan-beli')->name('pesanan-beli.')->group(function () {
        Route::get('/', [PesananBeliController::class, 'index'])->name('index');
        Route::get('/{kode}', [PesananBeliController::class, 'show'])->name('show');
        Route::put('/{kode}/status', [PesananBeliController::class, 'updateStatus'])->name('update-status');
    });

    Route::prefix('pesanan-sewa')->name('pesanan-sewa.')->group(function () {
        Route::get('/', [PesananSewaController::class, 'index'])->name('index');
        Route::get('/{kode}', [PesananSewaController::class, 'show'])->name('show');
        Route::put('/{kode}/status', [PesananSewaController::class, 'updateStatus'])->name('update-status');
    });

    Route::prefix('servis')->name('servis.')->group(function () {
        Route::get('/', [AdminServisController::class, 'index'])->name('index');
        Route::get('/kode/{kode}', [AdminServisController::class, 'showByKode'])->name('show-kode');
        Route::put('/kode/{kode}', [AdminServisController::class, 'updateByKode'])->name('update-kode');
        Route::get('/{service}', [AdminServisController::class, 'show'])->name('show');
        Route::put('/{service}', [AdminServisController::class, 'update'])->name('update');
    });

    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::get('/tambah', [ProdukController::class, 'create'])->name('create');
        Route::post('/simpan', [ProdukController::class, 'store'])->name('store');
        Route::get('/{produk}/edit', [ProdukController::class, 'edit'])->name('edit');
        Route::put('/{produk}/update', [ProdukController::class, 'update'])->name('update');
        Route::post('/{produk}/toggle', [ProdukController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{produk}/hapus', [ProdukController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
        Route::get('/', [PembayaranController::class, 'index'])->name('index');
        Route::get('/export-csv', [PembayaranController::class, 'exportCsv'])->name('export-csv');
        Route::put('/{kode}/status', [PembayaranController::class, 'updateStatus'])->name('update-status');
    });

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});
