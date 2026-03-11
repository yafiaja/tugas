<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

// CRUD Utama
Route::get('/pegawai',              [PegawaiController::class, 'index']);
Route::post('/pegawai',             [PegawaiController::class, 'store']);
Route::get('/pegawai/{pegawai}',    [PegawaiController::class, 'show']);
Route::put('/pegawai/{pegawai}',    [PegawaiController::class, 'update']);
Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy']);

// Toggle Hide
Route::patch('/pegawai/{pegawai}/toggle-hidden', [PegawaiController::class, 'toggleHidden']);

// Soft Delete Management
Route::patch('/pegawai/{id}/restore',       [PegawaiController::class, 'restore']);
Route::delete('/pegawai/{id}/force-delete', [PegawaiController::class, 'forceDelete']);