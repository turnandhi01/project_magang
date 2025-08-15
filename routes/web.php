<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Petugas\JadwalController as PetugasJadwalController;

//pdf
Route::get('/petugas/laporan/cetak', [LaporanController::class, 'cetakPDF'])->name('petugas.laporan.cetak');

// =================== HALAMAN LOGIN =================== //
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Only
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// User Only
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});

 // route untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
});

// route untuk petugas/user
Route::middleware(['auth', 'user'])->group(function () {
});

// admin
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});

// kelola petugas
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/petugas', [PetugasController::class, 'index'])->name('admin.petugas.index');
    Route::get('/petugas/create', [PetugasController::class, 'create'])->name('admin.petugas.create');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('admin.petugas.store');
    Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])->name('admin.petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('admin.petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('admin.petugas.destroy');
});

// kelola jadwal
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('admin.jadwal.index');
    Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('admin.jadwal.create');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('admin.jadwal.store');
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('admin.jadwal.destroy');
    Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('admin.jadwal.edit');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('admin.jadwal.update');
});

// laporan admin
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/pdf', [LaporanController::class, 'pdf'])->name('admin.laporan.pdf');
    Route::get('/laporan/create', [LaporanController::class, 'create'])->name('admin.laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('admin.laporan.store');
    Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('admin.laporan.destroy');
    Route::get('admin/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('admin.laporan.pdf');
});
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('laporan', \App\Http\Controllers\Admin\LaporanController::class);
});

// Contoh jika pakai resource route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jadwal', JadwalController::class);
});

// Untuk admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
});

//users
Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
Route::get('/petugas/jadwal', [PetugasController::class, 'jadwal'])->name('petugas.jadwal');

// Route untuk halaman jadwal petugas
Route::get('/petugas/jadwal', [\App\Http\Controllers\petugas\PetugasController::class, 'jadwal'])
    ->name('petugas.jadwal');

//petugas
Route::prefix('petugas')->name('petugas.')->group(function () {
    Route::get('jadwal', [PetugasJadwalController::class, 'index'])->name('jadwal.index');
});





