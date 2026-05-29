<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanHarianController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Protected routes ────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Redirect root to laporan harian
    Route::get('/', fn() => redirect()->route('laporan.harian'));

    // Laporan Harian PKS
    Route::get('/laporan-harian', [LaporanHarianController::class, 'index'])->name('laporan.harian');
    Route::post('/laporan-harian/sync', [LaporanHarianController::class, 'sync'])->name('laporan.harian.sync');
    Route::get('/laporan-harian/pdf', [LaporanHarianController::class, 'exportPdf'])->name('laporan.harian.pdf');
    Route::get('/laporan-harian/excel', [LaporanHarianController::class, 'exportExcel'])->name('laporan.harian.excel');

    // Admin: User Management
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
