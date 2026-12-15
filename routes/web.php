<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;

Route::get('/', [MenuController::class, 'index'])->name('home');

Route::resource('menu', MenuController::class)->except(['show']);

Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/buat', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');

Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
Route::patch('/pembayaran/{pesanan}/status', [PembayaranController::class, 'updateStatus'])
    ->name('pembayaran.status');
