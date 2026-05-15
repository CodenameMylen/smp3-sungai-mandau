<?php

use App\Http\Controllers\Api\V1\GuruApiController;
use App\Http\Controllers\Api\V1\KelasApiController;
use App\Http\Controllers\Api\V1\PublikApiController;
use App\Http\Controllers\Api\V1\SiswaApiController;
use App\Http\Controllers\Api\V1\TugasApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('/siswa/{student}/jadwal', [SiswaApiController::class, 'jadwal']);
    Route::get('/siswa/{student}/nilai', [SiswaApiController::class, 'nilai']);
    Route::get('/siswa/{student}/tagihan', [SiswaApiController::class, 'tagihan']);

    Route::get('/guru/{teacher}/jadwal', [GuruApiController::class, 'jadwal']);

    Route::get('/kelas/{schoolClass}/siswa', [KelasApiController::class, 'siswa']);

    Route::post('/tugas/{task}/submit', [TugasApiController::class, 'submit']);

    Route::get('/berita', [PublikApiController::class, 'berita']);
    Route::get('/jurusan', [PublikApiController::class, 'jurusan']);
    Route::get('/ekskul', [PublikApiController::class, 'ekskul']);
});
