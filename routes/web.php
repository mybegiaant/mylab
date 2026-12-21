<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;


Route::get('/', function () {
    return view('welcome');
});

// ===== Lab =====
Route::get('/lab', [LabController::class, 'index'])->name('lab.index');
Route::get('/lab/create', [LabController::class, 'create'])->name('lab.create');
Route::post('/lab', [LabController::class, 'store'])->name('lab.store');
Route::get('/lab/{lab}/edit', [LabController::class, 'edit'])->name('lab.edit');
Route::put('/lab/{lab}', [LabController::class, 'update'])->name('lab.update');
Route::delete('/lab/{lab}', [LabController::class, 'destroy'])->name('lab.destroy');