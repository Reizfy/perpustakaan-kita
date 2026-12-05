<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('kategori', KategoriController::class)->except('show')->parameters(['kategori' => 'kategori']);
    Route::resource('buku', BukuController::class)->except('show')->parameters(['buku' => 'buku']);
    Route::resource('anggota', AnggotaController::class)->except('show')->parameters(['anggota' => 'anggota']);
    Route::resource('peminjaman', PeminjamanController::class)->except('show')->parameters(['peminjaman' => 'peminjaman']);
});
