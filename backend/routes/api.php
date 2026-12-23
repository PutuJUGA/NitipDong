<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TitipanApiController;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

/**
 * ============================================================================
 * RESTFUL API ROUTES + JWT + FILE STORAGE + CORS (Pertemuan 11 - 13)
 * ============================================================================
 */

// Public Routes (Tanpa JWT Token)
Route::get('/health', function () {
    return response()->json([
        'status'  => 'success',
        'message' => 'RESTful API NitipDong (JWT + File Storage + CORS) berjalan normal.',
        'data'    => [
            'cors_allowed_origins' => config('cors.allowed_origins'),
            'timestamp'            => now()->toIso8601String(),
        ],
    ], 200);
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected Routes (Wajib Authorization: Bearer <token>)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/kategoris', function () {
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar kategori berhasil diambil.',
            'data'    => Kategori::withCount('titipans')->get(),
        ], 200);
    });

    Route::apiResource('titipans', TitipanApiController::class);
});
