<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Beranda Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route Pendaftaran Calon Santri
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');

// Route Login & Dashboard Calon Santri
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Khusus Upload Berkas Dashboard (KK & Akta)
Route::post('/dashboard/upload', [AuthController::class, 'uploadBerkas'])->name('dashboard.upload');
Route::post('/pendaftaran/{id}/berkas/upload', [DashboardAdminController::class, 'uploadBerkas'])
    ->name('pendaftaran.berkas.upload');

// Route Pembayaran Daftar Ulang Masuk Pondok (Sandbox)
Route::post('/pendaftaran/{id}/daftar-ulang/bayar', [DashboardAdminController::class, 'bayarDaftarUlang'])
    ->name('pendaftaran.daftar-ulang.bayar');

// Route Admin Panel
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.process');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/pendaftar/{id}/verifikasi', [DashboardAdminController::class, 'verifikasiPendaftar'])
    ->name('admin.pendaftar.verifikasi');

Route::get('/admin/settings', [DashboardAdminController::class, 'settings'])->name('admin.settings');
Route::post('/admin/settings', [DashboardAdminController::class, 'updateSettings'])->name('admin.settings.update');