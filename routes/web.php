<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('barang',BarangController::class);
Route::resource('peminjaman',PeminjamanController::class);
Route::resource('barangmasuk',BarangMasukController::class);
Route::resource('barangkeluar',BarangKeluarController::class);
Route::resource('pengembalian',PengembalianController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
