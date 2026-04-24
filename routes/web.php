<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\JenisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('barang', [BarangController::class, 'bbarang']);  
Route::resource('barang', BarangController::class);

Route::resource('jenis', JenisController::class, [
    'parameters' => [
        'jenis' => 'id_jenis'
        ]
        ])->except(['index']);
Route::get('jenis', [JenisController::class, 'jjenis']);
