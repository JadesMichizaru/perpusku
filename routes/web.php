<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
use App\Http\Controllers\PeminjamanController;

// Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
// Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
