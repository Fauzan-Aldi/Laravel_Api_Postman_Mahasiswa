<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApiController;

// =================== ROUTE MAHASISWA API ===================
// Ambil semua data mahasiswa, dengan filter opsional
Route::get('/mahasiswa', [MahasiswaApiController::class, 'apiIndex']);

// Cari mahasiswa berdasarkan nama atau jurusan
Route::get('/mahasiswa/search', [MahasiswaApiController::class, 'apiSearch']);

// Ambil satu mahasiswa berdasarkan NIM
Route::get('/mahasiswa/{nim}', [MahasiswaApiController::class, 'apiShow']);

// Tambah data mahasiswa baru
Route::post('/mahasiswa', [MahasiswaApiController::class, 'apiStore']);

// Update data mahasiswa berdasarkan NIM
Route::put('/mahasiswa/{nim}', [MahasiswaApiController::class, 'apiUpdate']);

// Hapus data mahasiswa berdasarkan NIM
Route::delete('/mahasiswa/{nim}', [MahasiswaApiController::class, 'apiDelete']);

// Route user (jika pakai auth:sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');