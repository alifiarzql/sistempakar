<?php

use App\Http\Controllers\Api\KonsultasiController;
use App\Http\Controllers\Api\PertanyaanController;
use App\Http\Controllers\Api\TanamanController;
use App\Http\Controllers\Api\Admin\TanamanAdminController;
use App\Http\Controllers\Api\Admin\PertanyaanAdminController;
use App\Http\Controllers\Api\Admin\PilihanJawabanAdminController;
use App\Http\Controllers\Api\Admin\RuleAdminController;
use Illuminate\Support\Facades\Route;

// Public (user)
Route::get('/pertanyaan', [PertanyaanController::class, 'index']);
Route::get('/tanaman', [TanamanController::class, 'index']);
Route::post('/konsultasi', [KonsultasiController::class, 'store']);
Route::get('/konsultasi/{id}', [KonsultasiController::class, 'show']);
Route::get('/konsultasi', [KonsultasiController::class, 'index']);

// Admin (knowledge base)
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    Route::apiResource('/tanaman', TanamanAdminController::class);
    Route::apiResource('/pertanyaan', PertanyaanAdminController::class);
    Route::apiResource('/pilihan-jawaban', PilihanJawabanAdminController::class);
    Route::apiResource('/rule', RuleAdminController::class);
});

