<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DivisiController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\GeotaggingController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\AbsensiController;
use App\Http\Controllers\Karyawan\RiwayatController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->role == 'karyawan') {
        return redirect()->route('karyawan.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup Rute untuk Admin
Route::middleware(['auth', 'cekrole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('divisi', DivisiController::class);
    Route::resource('karyawan', KaryawanController::class);
    Route::get('geotagging', [GeotaggingController::class, 'index'])->name('geotagging.index');
    Route::post('geotagging', [GeotaggingController::class, 'update'])->name('geotagging.update');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    
    // Admin Leave Management
    Route::get('leave', [\App\Http\Controllers\AdminLeaveController::class, 'index'])->name('leave.index');
    Route::post('leave/{leaveRequest}', [\App\Http\Controllers\AdminLeaveController::class, 'updateStatus'])->name('leave.update');
    Route::get('leave/report', [\App\Http\Controllers\AdminLeaveController::class, 'report'])->name('leave.report');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'cekrole:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('dashboard');
    Route::post('/absensi/masuk', [AbsensiController::class, 'absenMasuk'])->name('absensi.masuk');
    Route::patch('/absensi/keluar', [AbsensiController::class, 'absenKeluar'])->name('absensi.keluar');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});

Route::middleware(['auth', 'cekrole:karyawan'])->group(function () {
    Route::get('/leave', [\App\Http\Controllers\LeaveRequestController::class, 'index'])->name('leave.index');
    Route::get('/leave/create', [\App\Http\Controllers\LeaveRequestController::class, 'create'])->name('leave.create');
    Route::post('/leave', [\App\Http\Controllers\LeaveRequestController::class, 'store'])->name('leave.store');
    Route::post('/leave/{leaveRequest}/cancel', [\App\Http\Controllers\LeaveRequestController::class, 'cancel'])->name('leave.cancel');
});

require __DIR__.'/auth.php';