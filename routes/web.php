<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\JenisController;
use Illuminate\Support\Facades\Route;

// --- BARANG ---
Route::get('/barang', [BarangController::class, 'bbarang']);
Route::get('/barang/create', [BarangController::class, 'create']);
Route::post('/barang', [BarangController::class, 'store']);
Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
Route::put('/barang/{id}', [BarangController::class, 'update']);
Route::delete('/barang/{id}', [BarangController::class, 'destroy']);

// --- JENIS ---
Route::get('/jenis', [JenisController::class, 'jjenis']);
Route::get('/jenis/create', [JenisController::class, 'create']);
Route::post('/jenis', [JenisController::class, 'store']);
Route::get('/jenis/{id_jenis}/edit', [JenisController::class, 'edit']);
Route::put('/jenis/{id_jenis}', [JenisController::class, 'update']);
Route::delete('/jenis/{id_jenis}', [JenisController::class, 'destroy']);