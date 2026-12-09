<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Titipan;
use App\Models\Kategori;

/**
 * ============================================================================
 * API ENDPOINTS: LARAVEL ORM & CRUD NITIPDONG
 * ============================================================================
 */

Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'message' => 'Backend Laravel ORM NitipDong berjalan normal 🍱',
        'time'    => now()->toIso8601String(),
    ]);
});

Route::get('/titipans', function (Request $request) {
    $query = Titipan::with('kategori')->latest();

    if ($request->filled('status_bayar')) {
        $query->where('status_bayar', $request->status_bayar);
    }

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nama_pemesan', 'like', "%{$search}%")
              ->orWhere('nama_menu', 'like', "%{$search}%");
        });
    }

    $titipans = $query->get();
    $kategoris = Kategori::withCount('titipans')->get();
    $all = Titipan::all();

    return response()->json([
        'success'   => true,
        'data'      => $titipans,
        'kategoris' => $kategoris,
        'stat'      => [
            'total_pesanan'             => $all->count(),
            'total_tagihan_keseluruhan' => $all->sum('total_tagihan'),
            'sudah_lunas'               => $all->where('status_bayar', 'Lunas')->sum('total_tagihan'),
            'belum_lunas'               => $all->where('status_bayar', 'Belum Lunas')->sum('total_tagihan'),
        ],
    ]);
});

Route::post('/titipans', function (Request $request) {
    $validated = $request->validate([
        'kategori_id'         => 'required|exists:kategoris,id',
        'nama_pemesan'        => 'required|string|max:100',
        'nama_menu'           => 'required|string|max:150',
        'jumlah'              => 'required|integer|min:1',
        'harga_satuan'        => 'required|integer|min:0',
        'ongkir_proporsional' => 'nullable|integer|min:0',
        'diskon_proporsional' => 'nullable|integer|min:0',
        'status_bayar'        => 'nullable|in:Belum Lunas,Lunas',
        'catatan'             => 'nullable|string|max:500',
    ]);

    $titipan = Titipan::create([
        'kategori_id'         => $validated['kategori_id'],
        'nama_pemesan'        => $validated['nama_pemesan'],
        'nama_menu'           => $validated['nama_menu'],
        'jumlah'              => $validated['jumlah'],
        'harga_satuan'        => $validated['harga_satuan'],
        'ongkir_proporsional' => $validated['ongkir_proporsional'] ?? 0,
        'diskon_proporsional' => $validated['diskon_proporsional'] ?? 0,
        'status_bayar'        => $validated['status_bayar'] ?? 'Belum Lunas',
        'catatan'             => $validated['catatan'] ?? null,
    ]);

    $titipan->load('kategori');

    return response()->json([
        'success' => true,
        'message' => 'Titipan berhasil disimpan ke database!',
        'data'    => $titipan,
    ], 201);
});

Route::put('/titipans/{id}', function (Request $request, string $id) {
    $titipan = Titipan::findOrFail($id);

    $validated = $request->validate([
        'kategori_id'         => 'required|exists:kategoris,id',
        'nama_pemesan'        => 'required|string|max:100',
        'nama_menu'           => 'required|string|max:150',
        'jumlah'              => 'required|integer|min:1',
        'harga_satuan'        => 'required|integer|min:0',
        'ongkir_proporsional' => 'nullable|integer|min:0',
        'diskon_proporsional' => 'nullable|integer|min:0',
        'status_bayar'        => 'required|in:Belum Lunas,Lunas',
        'catatan'             => 'nullable|string|max:500',
    ]);

    $titipan->update($validated);
    $titipan->load('kategori');

    return response()->json([
        'success' => true,
        'message' => 'Titipan berhasil diperbarui!',
        'data'    => $titipan,
    ]);
});

Route::delete('/titipans/{id}', function (string $id) {
    $titipan = Titipan::findOrFail($id);
    $nama = $titipan->nama_pemesan;
    $titipan->delete();

    return response()->json([
        'success' => true,
        'message' => "Pesanan {$nama} berhasil dihapus dari database",
    ]);
});

Route::get('/kategoris', function () {
    return response()->json([
        'success' => true,
        'data'    => Kategori::withCount('titipans')->get(),
    ]);
});
