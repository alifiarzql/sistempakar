<?php

use App\Http\Controllers\KonsultasiWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KonsultasiWebController::class, 'index'])->name('konsultasi.index');
Route::post('/konsultasi', [KonsultasiWebController::class, 'store'])->name('konsultasi.store');
Route::get('/konsultasi/{konsultasi}', [KonsultasiWebController::class, 'show'])->name('konsultasi.hasil');
