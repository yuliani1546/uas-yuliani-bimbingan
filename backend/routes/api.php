<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PengajuanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/dosen', [DosenController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'role:mahasiswa'])->group(function () {
    Route::get('/pengajuan/saya', [PengajuanController::class, 'saya']);
    Route::post('/pengajuan', [PengajuanController::class, 'store']);
    Route::post('/pengajuan/{id}/batal', [PengajuanController::class, 'batal']);
});
