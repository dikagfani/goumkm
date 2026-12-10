<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\AdminController;

// Portal Publik (Akses: Semua)
Route::get('/', [PortalController::class, 'index'])->name('home');
Route::get('/umkm/{id}', [PortalController::class, 'detail'])->name('umkm.detail');
Route::get('/layanan', [PortalController::class, 'layanan'])->name('layanan');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

