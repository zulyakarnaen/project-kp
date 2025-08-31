<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\MenuHarianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardPimpinanController;
use App\Http\Controllers\DashboardPegawaiController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Auth::routes();

// Home Route
Route::get('/', function () {
    return view('welcome');
});

// Home Route (after login)
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'store']);



// Resource Routes
Route::resource('jadwal', JadwalController::class);
Route::resource('menu-harian', MenuHarianController::class);

// web.php
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');

// Dashboard Routes - Tanpa Middleware Role
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard-admin', [DashboardAdminController::class, 'index'])
    ->name('dashboard.admin');
    
    // Dashboard Pimpinan  
    Route::get('/dashboard-pimpinan', [DashboardPimpinanController::class, 'index'])
    ->name('dashboard.pimpinan');
    
    // Pegawai
    Route::get('/dashboard-pegawai', [DashboardPegawaiController::class, 'index'])
    ->name('dashboard.pegawai');
    });

// Kegiatan Routes
Route::resource('kegiatan', KegiatanController::class);

// Additional route for deleting photo only (optional for AJAX)
Route::delete('kegiatan/{id}/delete-photo', [KegiatanController::class, 'deletePhoto'])
     ->name('kegiatan.delete-photo');

// Alternative: if you want to group all kegiatan routes
Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::get('/', [KegiatanController::class, 'index'])->name('index');
    Route::get('/create', [KegiatanController::class, 'create'])->name('create');
    Route::post('/', [KegiatanController::class, 'store'])->name('store');
    Route::get('/{id}', [KegiatanController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [KegiatanController::class, 'edit'])->name('edit');
    Route::put('/{id}', [KegiatanController::class, 'update'])->name('update');
    Route::delete('/{id}', [KegiatanController::class, 'destroy'])->name('destroy');
    Route::delete('/{id}/delete-photo', [KegiatanController::class, 'deletePhoto'])->name('delete-photo');
});

    // Routes untuk Laporan
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/statistics', [LaporanController::class, 'getStatistics'])->name('statistics');
});

// Jika menggunakan authentication, wrap dengan middleware auth
// Route::middleware(['auth'])->prefix('laporan')->name('laporan.')->group(function () {
//     Route::get('/', [LaporanController::class, 'index'])->name('index');
//     Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('export.pdf');
//     Route::get('/statistics', [LaporanController::class, 'getStatistics'])->name('statistics');
// });

    // User Management Routes
    Route::prefix('manajemen-user')->name('manajemen_user.')->group(function () {
        Route::get('/', [App\Http\Controllers\ManajemenUserController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\ManajemenUserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\ManajemenUserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [App\Http\Controllers\ManajemenUserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [App\Http\Controllers\ManajemenUserController::class, 'update'])->name('update');
        Route::delete('/{user}', [App\Http\Controllers\ManajemenUserController::class, 'destroy'])->name('destroy');
        Route::get('/search', [App\Http\Controllers\ManajemenUserController::class, 'search'])->name('search');
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
});    

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout');
