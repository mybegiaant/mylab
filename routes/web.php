<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;
use App\Http\Controllers\JadwalController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/', fn () => redirect()->route('lab.index'));

// ===== Lab =====
Route::get('/lab', [LabController::class, 'index'])->name('lab.index');
Route::get('/lab/create', [LabController::class, 'create'])->name('lab.create');
Route::post('/lab', [LabController::class, 'store'])->name('lab.store');
Route::get('/lab/{lab}/edit', [LabController::class, 'edit'])->name('lab.edit');
Route::put('/lab/{lab}', [LabController::class, 'update'])->name('lab.update');
Route::delete('/lab/{lab}', [LabController::class, 'destroy'])->name('lab.destroy');

// ===== Jadwal =====
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');