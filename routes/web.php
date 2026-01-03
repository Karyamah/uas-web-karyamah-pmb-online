<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard hanya bisa diakses kalau sudah login & verified
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Proteksi semua route di bawah ini dengan auth
Route::middleware(['auth'])->group(function () {
    // Export Excel & PDF → taruh duluan
    Route::get('/mahasiswas/export-excel', [MahasiswaController::class, 'exportExcel'])
        ->name('mahasiswas.exportExcel');

    Route::get('/mahasiswas/export-pdf', [MahasiswaController::class, 'exportPdf'])
        ->name('mahasiswas.exportPdf');

    // ✅ Export Statistik ke PDF (Level 8)
    Route::get('/statistik-mahasiswa/export-pdf', [MahasiswaController::class, 'exportStatistikPdf'])
        ->name('mahasiswas.exportStatistikPdf');

    // ✅ Export Semua Grafik ke PDF (Level 10)
    Route::post('/statistik-mahasiswa/export-charts-pdf', [MahasiswaController::class, 'exportChartsPdf'])
        ->name('mahasiswas.exportChartsPdf');

    // ✅ Import Excel
    Route::post('/mahasiswas/import-excel', [MahasiswaController::class, 'importExcel'])
        ->name('mahasiswas.importExcel');

    // Mahasiswa CRUD
    Route::resource('mahasiswas', MahasiswaController::class);

    // ✅ Statistik Mahasiswa (Level 5)
    Route::get('/statistik-mahasiswa', [MahasiswaController::class, 'statistik'])
        ->name('mahasiswas.statistik');

    // ✅ Statistik Mahasiswa dengan Filter (Level 6)
    Route::get('/statistik-mahasiswa/filter', [MahasiswaController::class, 'filterStatistik'])
        ->name('mahasiswas.filterStatistik');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';