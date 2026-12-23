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

/**
 * Technical SEO: Dynamic Sitemap XML (Pertemuan 14)
 */
Route::get('/sitemap.xml', function () {
    $urls = [
        [
            'loc'        => route('titipan.index'),
            'lastmod'    => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority'   => '1.0',
        ],
        [
            'loc'        => route('titipan.list'),
            'lastmod'    => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority'   => '0.9',
        ],
    ];

    $xml = view('sitemap', compact('urls'))->render();

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');
