<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PindahJadwalController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'dashboard' : 'login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/lab', [LabController::class, 'index'])->name('lab.index');
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
        ->name('transaksi.show')->whereNumber('transaksi');
    Route::get('/pindah-jadwal', [PindahJadwalController::class, 'index'])->name('pindah-jadwal.index');
    Route::get('/pindah-jadwal/{pindahJadwal}', [PindahJadwalController::class, 'show'])
        ->name('pindah-jadwal.show')->whereNumber('pindahJadwal');

    Route::middleware('role:mahasiswa,dosen')->group(function () {
        Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    });

    Route::put('/transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/pindah-jadwal/create', [PindahJadwalController::class, 'create'])->name('pindah-jadwal.create');
        Route::post('/pindah-jadwal', [PindahJadwalController::class, 'store'])->name('pindah-jadwal.store');
        Route::delete('/pindah-jadwal/{pindahJadwal}', [PindahJadwalController::class, 'destroy'])->name('pindah-jadwal.destroy');
    });

    Route::middleware('role:kepala_lab,asisten_lab')->group(function () {

        Route::get('/lab/create', [LabController::class, 'create'])->name('lab.create');
        Route::post('/lab', [LabController::class, 'store'])->name('lab.store');
        Route::get('/lab/{lab}/edit', [LabController::class, 'edit'])->name('lab.edit');
        Route::put('/lab/{lab}', [LabController::class, 'update'])->name('lab.update');
        Route::delete('/lab/{lab}', [LabController::class, 'destroy'])->name('lab.destroy');

        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::patch('/pengguna/{pengguna}/aktif', [PenggunaController::class, 'aktif'])->name('pengguna.aktif');

        Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])
            ->name('transaksi.status');

        Route::patch('/pindah-jadwal/{pindahJadwal}/status', [PindahJadwalController::class, 'updateStatus'])
            ->name('pindah-jadwal.status');
        Route::patch('/pindah-jadwal/{pindahJadwal}/selesai', [PindahJadwalController::class, 'selesai'])
            ->name('pindah-jadwal.selesai');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    });
});
