<?php

use App\Http\Controllers\SitusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SitusController::class, 'beranda'])->name('beranda');
Route::get('/pesan', [SitusController::class, 'pesan'])->name('pesan');
Route::post('/pesan', [SitusController::class, 'simpanPesanan'])->name('pesan.simpan');
Route::get('/lacak', [SitusController::class, 'lacak'])->name('lacak');
Route::get('/alamat', [SitusController::class, 'alamat'])->name('alamat');
Route::get('/cari-alamat', [SitusController::class, 'cariAlamat'])->name('cari.alamat');
Route::post('/lacak/{kode}/ulasan', [SitusController::class, 'simpanUlasan'])->middleware('throttle:5,1')->name('ulasan.simpan');