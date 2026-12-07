<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\LogController;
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

Route::middleware(['auth:sanctum', 'role:kaprodi'])->group(function () {
    Route::get('/pengajuan', [PengajuanController::class, 'index']);
    Route::post('/pengajuan/{id}/setujui', [PengajuanController::class, 'setujui']);
    Route::post('/pengajuan/{id}/tolak', [PengajuanController::class, 'tolak']);
    Route::patch('/dosen/{id}/kuota', [DosenController::class, 'ubahKuota']);
    Route::get('/log', [LogController::class, 'index']);
    Route::post('/demo/reset', [DemoController::class, 'reset']);
});
