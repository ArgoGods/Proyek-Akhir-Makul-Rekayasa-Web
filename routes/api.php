<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('produk')->group(function () {
        Route::post('create', [ProdukController::class, 'create']);
        Route::get('read', [ProdukController::class, 'read']);
        Route::put('update/{id}', [ProdukController::class, 'update']);
        Route::delete('delete/{id}', [ProdukController::class, 'delete']);
    });

    Route::prefix('kategori')->group(function () {
        Route::post('create', [KategoriController::class, 'create']);
        Route::get('read', [KategoriController::class, 'read']);
        Route::put('update/{id}', [KategoriController::class, 'update']);
        Route::delete('delete/{id}', [KategoriController::class, 'delete']);
    });

    Route::prefix('pelanggan')->group(function () {
        Route::post('create', [PelangganController::class, 'create']);
        Route::get('read', [PelangganController::class, 'read']);
        Route::put('update/{id}', [PelangganController::class, 'update']);
        Route::delete('delete/{id}', [PelangganController::class, 'delete']);
    });
});