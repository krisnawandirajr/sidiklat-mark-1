<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\JenisDiklatController;
use App\Http\Controllers\Admin\RencanaDiklatController;
use App\Http\Controllers\Admin\RealisasiDiklatController;
use App\Http\Controllers\Admin\PetaKompetensiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Pegawai\PegawaiDashboardController;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/pegawai', [AuthController::class, 'loginPegawai'])->name('login.pegawai');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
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

    Route::middleware(['auth','role:pegawai'])->prefix('pegawai')->group(function () {
    Route::get('/dashboard',  [PegawaiDashboardController::class, 'dashboard'])->name('pegawai.dashboard');
    Route::get('/profil',     [PegawaiDashboardController::class, 'profil']);
    Route::get('/rencana',    [PegawaiDashboardController::class, 'rencana']);
    Route::post('/rencana',   [PegawaiDashboardController::class, 'rencanaStore']);
    Route::get('/realisasi',  [PegawaiDashboardController::class, 'realisasi']);
    Route::post('/realisasi', [PegawaiDashboardController::class, 'realisasiStore']);
    Route::get('/kompetensi', [PegawaiDashboardController::class, 'kompetensi']);
    Route::get('/sertifikat', [PegawaiDashboardController::class, 'sertifikat']);
    Route::get('/sertifikat/{realisasi}/download', [PegawaiDashboardController::class, 'downloadSertifikat']);
    Route::get('/password',   [PegawaiDashboardController::class, 'gantiPassword']);
    Route::post('/password',  [PegawaiDashboardController::class, 'updatePassword']);
});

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

    // Peta Kompetensi
Route::get('/kompetensi', [PetaKompetensiController::class, 'index']);
Route::get('/kompetensi/tambah', [PetaKompetensiController::class, 'create']);
Route::post('/kompetensi/tambah', [PetaKompetensiController::class, 'store']);
Route::get('/kompetensi/{kompetensi}/edit', [PetaKompetensiController::class, 'edit']);
Route::put('/kompetensi/{kompetensi}/edit', [PetaKompetensiController::class, 'update']);
Route::delete('/kompetensi/{kompetensi}', [PetaKompetensiController::class, 'destroy']);

// Laporan
Route::get('/laporan', [LaporanController::class, 'index']);

// Excel
Route::get('/laporan/excel/rencana',    [LaporanController::class, 'excelRencana']);
Route::get('/laporan/excel/realisasi',  [LaporanController::class, 'excelRealisasi']);
Route::get('/laporan/excel/kompetensi', [LaporanController::class, 'excelKompetensi']);

// PDF
Route::get('/laporan/pdf/rencana',    [LaporanController::class, 'pdfRencana']);
Route::get('/laporan/pdf/realisasi',  [LaporanController::class, 'pdfRealisasi']);
Route::get('/laporan/pdf/kompetensi', [LaporanController::class, 'pdfKompetensi']);

Route::get('/pegawai/template-excel', [PegawaiController::class, 'templateExcel']);
Route::post('/pegawai/import-excel', [PegawaiController::class, 'importExcel']);

});

// Realisasi Diklat
Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {
    Route::get('/realisasi', [RealisasiDiklatController::class, 'index']);
    Route::get('/realisasi/tambah', [RealisasiDiklatController::class, 'create']);
    Route::post('/realisasi/tambah', [RealisasiDiklatController::class, 'store']);
    Route::get('/realisasi/{realisasi}/edit', [RealisasiDiklatController::class, 'edit']);
    Route::put('/realisasi/{realisasi}/edit', [RealisasiDiklatController::class, 'update']);
    Route::delete('/realisasi/{realisasi}', [RealisasiDiklatController::class, 'destroy']);
    Route::get('/realisasi/{realisasi}/download-sertifikat', [RealisasiDiklatController::class, 'downloadSertifikat']);
});

Route::middleware(['auth','role:pegawai'])->prefix('pegawai')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pegawai'])->name('pegawai.dashboard');
});