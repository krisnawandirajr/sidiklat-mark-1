<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\JenisDiklatController;
use App\Http\Controllers\Admin\RencanaDiklatController;

Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Pegawai
    Route::get('/pegawai', [PegawaiController::class, 'index']);
    Route::get('/pegawai/tambah', [PegawaiController::class, 'create']);
    Route::post('/pegawai/tambah', [PegawaiController::class, 'store']);
    Route::get('/pegawai/{user}/edit', [PegawaiController::class, 'edit']);
    Route::put('/pegawai/{user}/edit', [PegawaiController::class, 'update']);
    Route::put('/pegawai/{user}/aktifkan', [PegawaiController::class, 'aktifkan']);
    Route::delete('/pegawai/{user}/hapus', [PegawaiController::class, 'hapusPermanen']);
    Route::delete('/pegawai/{user}', [PegawaiController::class, 'destroy']);

    // Jenis Diklat
    Route::get('/jenis-diklat', [JenisDiklatController::class, 'index']);
    Route::post('/jenis-diklat', [JenisDiklatController::class, 'store']);
    Route::put('/jenis-diklat/{jenisDiklat}', [JenisDiklatController::class, 'update']);
    Route::delete('/jenis-diklat/{jenisDiklat}', [JenisDiklatController::class, 'destroy']);

    // Rencana Diklat
    Route::get('/rencana', [RencanaDiklatController::class, 'index']);
    Route::get('/rencana/tambah', [RencanaDiklatController::class, 'create']);
    Route::post('/rencana/tambah', [RencanaDiklatController::class, 'store']);
    Route::get('/rencana/{rencana}/edit', [RencanaDiklatController::class, 'edit']);
    Route::put('/rencana/{rencana}/edit', [RencanaDiklatController::class, 'update']);
    Route::put('/rencana/{rencana}/setujui', [RencanaDiklatController::class, 'setujui']);
    Route::put('/rencana/{rencana}/tolak', [RencanaDiklatController::class, 'tolak']);
    Route::delete('/rencana/{rencana}', [RencanaDiklatController::class, 'destroy']);
});

Route::middleware(['auth','role:pegawai'])->prefix('pegawai')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pegawai'])->name('pegawai.dashboard');
});