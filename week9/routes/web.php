<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TitipanController;

/**
 * ============================================================================
 * ROUTES: PERTEMUAN 9 - LARAVEL CRUD + ELOQUENT ORM (Tema NitipDong 🍱)
 * ============================================================================
 */

// READ: Menampilkan halaman utama daftar titipan & ringkasan tagihan
Route::get('/', [TitipanController::class, 'index'])->name('titipan.index');
Route::get('/titipan', [TitipanController::class, 'index'])->name('titipan.list');

// CREATE: Menyimpan data titipan baru ke database
Route::post('/titipan', [TitipanController::class, 'store'])->name('titipan.store');

// EDIT & UPDATE: Menampilkan form edit dan memperbarui data titipan
Route::get('/titipan/{id}/edit', [TitipanController::class, 'edit'])->name('titipan.edit');
Route::put('/titipan/{id}', [TitipanController::class, 'update'])->name('titipan.update');

// DELETE: Menghapus data titipan dari database
Route::delete('/titipan/{id}', [TitipanController::class, 'destroy'])->name('titipan.destroy');
