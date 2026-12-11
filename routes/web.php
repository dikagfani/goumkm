<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\KategoriController;

// Portal Publik (Akses: Semua)
Route::get('/', [PortalController::class, 'index'])->name('home');
Route::get('/umkm/{id}', [PortalController::class, 'detail'])
    ->whereNumber('id')
    ->name('umkm.detail');
Route::get('/layanan', [PortalController::class, 'layanan'])->name('layanan');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard UMKM (Akses: UMKM saja)
Route::middleware(['umkm'])->group(function () {
    Route::get('/umkm/dashboard', [UMKMController::class, 'dashboard'])->name('umkm.dashboard');
    Route::get('/umkm/daftar-umkm', [UMKMController::class, 'create'])->name('umkm.create');
    Route::post('/umkm/daftar-umkm', [UMKMController::class, 'store'])->name('umkm.store');
    Route::get('/umkm/edit-profil', [UMKMController::class, 'edit'])->name('umkm.edit');
    Route::put('/umkm/edit-profil', [UMKMController::class, 'update'])->name('umkm.update');

    Route::get('/umkm/langganan', [LanggananController::class, 'index'])->name('umkm.langganan');
    Route::post('/umkm/langganan', [LanggananController::class, 'store'])->name('umkm.langganan.store');
    Route::get('/umkm/langganan/lewati', [LanggananController::class, 'skip'])->name('umkm.langganan.skip');
});

// Dashboard Admin (Akses: Admin saja)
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
});
