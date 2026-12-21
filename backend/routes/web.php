<?php

use App\Http\Controllers\TitipanController;
use Illuminate\Support\Facades\Route;

/**
 * ============================================================================
 * WEB ROUTING: PERTEMUAN 10 - CONTROLLER, ROUTING & VALIDATION (NitipDong)
 * ============================================================================
 */

Route::get('/', [TitipanController::class, 'index'])->name('titipan.index');
Route::get('/titipan', [TitipanController::class, 'index'])->name('titipan.list');
Route::get('/titipan/create', [TitipanController::class, 'create'])->name('titipan.create');
Route::post('/titipan', [TitipanController::class, 'store'])->name('titipan.store');
Route::get('/titipan/{id}/edit', [TitipanController::class, 'edit'])->name('titipan.edit');
Route::put('/titipan/{id}', [TitipanController::class, 'update'])->name('titipan.update');
Route::delete('/titipan/{id}', [TitipanController::class, 'destroy'])->name('titipan.destroy');
