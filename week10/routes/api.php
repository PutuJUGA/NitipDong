<?php

use App\Http\Controllers\Api\TitipanApiController;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

/**
 * ============================================================================
 * RESTFUL API ROUTES: PERTEMUAN 10 (week10)
 * ============================================================================
 */

Route::get('/health', function () {
    return response()->json([
        'status'  => 'success',
        'message' => 'RESTful API Laravel NitipDong (Week 10) berjalan normal.',
        'data'    => [
            'timestamp' => now()->toIso8601String(),
        ],
    ], 200);
});

Route::get('/kategoris', function () {
    return response()->json([
        'status'  => 'success',
        'message' => 'Daftar kategori berhasil diambil.',
        'data'    => Kategori::withCount('titipans')->get(),
    ], 200);
});

Route::apiResource('titipans', TitipanApiController::class);
