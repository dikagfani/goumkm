<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PaketLanggananController;

// Portal Publik
Route::get('/', [PortalController::class, 'index'])->name('home');
Route::get('/katalog', [PortalController::class, 'katalog'])->name('katalog');
Route::get('/layanan', [PortalController::class, 'layanan'])->name('layanan');
Route::get('/umkm/{id}', [PortalController::class, 'detail'])
    ->whereNumber('id')
    ->name('umkm.detail');


Route::get('/umkm/{id}', [PortalController::class, 'detail'])
    ->whereNumber('id')
    ->name('umkm.detail');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard UMKM (UMKM saja)
Route::middleware(['umkm'])->group(function () {
    // Dashboard Ringkasan
    Route::get('/umkm/dashboard', [UMKMController::class, 'dashboard'])->name('umkm.dashboard');

    // Profil UMKM
    Route::get('/umkm/profil', [UMKMController::class, 'profil'])->name('umkm.profil');
    Route::put('/umkm/profil', [UMKMController::class, 'updateProfil'])->name('umkm.profil.update');

    // Galeri Foto
    Route::get('/umkm/galeri', [UMKMController::class, 'galeri'])->name('umkm.galeri');
    Route::post('/umkm/galeri', [UMKMController::class, 'uploadFoto'])->name('umkm.galeri.upload');
    Route::delete('/umkm/galeri/{id}', [UMKMController::class, 'hapusFoto'])->name('umkm.galeri.hapus');

    // Langganan
    Route::get('/umkm/langganan', [UMKMController::class, 'langganan'])->name('umkm.langganan');
    Route::post('/umkm/langganan', [UMKMController::class, 'storeLangganan'])->name('umkm.langganan.store');

    Route::get('/umkm/daftar-umkm', [UMKMController::class, 'create'])->name('umkm.create');
    Route::post('/umkm/daftar-umkm', [UMKMController::class, 'store'])->name('umkm.store');
});

// Dashboard Admin (Admin saja)
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Kelola UMKM
    Route::get('/admin/kelola-umkm', [AdminController::class, 'kelolaUMKM'])->name('admin.kelola.umkm');
    Route::get('/admin/kelola-umkm/{id}', [AdminController::class, 'detailUMKM'])->name('admin.kelola.umkm.detail');
    Route::post('/admin/verifikasi-umkm/{id}/approve', [AdminController::class, 'approveUMKM'])->name('admin.approve.umkm');
    Route::post('/admin/verifikasi-umkm/{id}/reject', [AdminController::class, 'rejectUMKM'])->name('admin.reject.umkm');

    // Verifikasi Pembayaran
    Route::get('/admin/verifikasi-pembayaran', [AdminController::class, 'verifikasiPembayaran'])->name('admin.verifikasi.pembayaran');
    Route::post('/admin/verifikasi-pembayaran/{id}/approve', [AdminController::class, 'approvePembayaran'])->name('admin.approve.pembayaran');
    Route::post('/admin/verifikasi-pembayaran/{id}/reject', [AdminController::class, 'rejectPembayaran'])->name('admin.reject.pembayaran');

    // Kategori
    Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    Route::delete('/admin/kelola-umkm/{id}', [AdminController::class, 'hapusUMKM'])->name('admin.kelola.umkm.delete');

    // Paket Langganan
    Route::get('/admin/paket-langganan', [PaketLanggananController::class, 'index'])->name('admin.paket');
    Route::post('/admin/paket-langganan', [PaketLanggananController::class, 'store'])->name('admin.paket.store');
    Route::put('/admin/paket-langganan/{id}', [PaketLanggananController::class, 'update'])->name('admin.paket.update');
    Route::delete('/admin/paket-langganan/{id}', [PaketLanggananController::class, 'destroy'])->name('admin.paket.delete');
});

Route::get('/bukti/{filename}', [AdminController::class, 'lihatBukti'])
    ->name('bukti.lihat');
