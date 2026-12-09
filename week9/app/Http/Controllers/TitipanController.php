<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Titipan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TitipanController extends Controller
{
    /**
     * READ: Menampilkan seluruh daftar titipan dengan Eager Loading ORM,
     * filter kategori/status/pencarian, dan ringkasan statistik tagihan.
     */
    public function index(Request $request): View
    {
        $query = Titipan::with('kategori')->latest();

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemesan', 'like', "%{$search}%")
                  ->orWhere('nama_menu', 'like', "%{$search}%")
                  ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $titipans = $query->get();
        $kategoris = Kategori::withCount('titipans')->get();

        // Hitung ringkasan dari seluruh data titipan di database
        $semuaTitipan = Titipan::all();
        $totalPesanan = $semuaTitipan->count();
        $totalTagihanKeseluruhan = $semuaTitipan->sum('total_tagihan');
        $sudahLunas = $semuaTitipan->where('status_bayar', 'Lunas')->sum('total_tagihan');
        $belumLunas = $semuaTitipan->where('status_bayar', 'Belum Lunas')->sum('total_tagihan');

        return view('titipan.index', compact(
            'titipans',
            'kategoris',
            'totalPesanan',
            'totalTagihanKeseluruhan',
            'sudahLunas',
            'belumLunas'
        ));
    }

    /**
     * CREATE: Validasi & simpan data titipan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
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

        Titipan::create([
            'kategori_id'         => $validated['kategori_id'],
            'nama_pemesan'        => $validated['nama_pemesan'],
            'nama_menu'           => $validated['nama_menu'],
            'jumlah'              => $validated['jumlah'],
            'harga_satuan'        => $validated['harga_satuan'],
            'ongkir_proporsional' => $validated['ongkir_proporsional'] ?? 0,
            'diskon_proporsional' => $validated['diskon_proporsional'] ?? 0,
            'status_bayar'        => $validated['status_bayar'],
            'catatan'             => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('titipan.index')
            ->with('success', "Titipan {$validated['nama_menu']} atas nama {$validated['nama_pemesan']} berhasil ditambahkan!");
    }

    /**
     * EDIT: Menampilkan halaman form edit untuk titipan tertentu.
     */
    public function edit(string $id): View
    {
        $titipan = Titipan::findOrFail($id);
        $kategoris = Kategori::all();

        return view('titipan.edit', compact('titipan', 'kategoris'));
    }

    /**
     * UPDATE: Validasi & perbarui data titipan serta status pembayaran.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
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

        $titipan->update([
            'kategori_id'         => $validated['kategori_id'],
            'nama_pemesan'        => $validated['nama_pemesan'],
            'nama_menu'           => $validated['nama_menu'],
            'jumlah'              => $validated['jumlah'],
            'harga_satuan'        => $validated['harga_satuan'],
            'ongkir_proporsional' => $validated['ongkir_proporsional'] ?? 0,
            'diskon_proporsional' => $validated['diskon_proporsional'] ?? 0,
            'status_bayar'        => $validated['status_bayar'],
            'catatan'             => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('titipan.index')
            ->with('success', "Data titipan {$titipan->nama_pemesan} ({$titipan->nama_menu}) berhasil diperbarui!");
    }

    /**
     * DELETE: Menghapus data titipan dari database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $titipan = Titipan::findOrFail($id);
        $namaPemesan = $titipan->nama_pemesan;
        $namaMenu = $titipan->nama_menu;

        $titipan->delete();

        return redirect()
            ->route('titipan.index')
            ->with('success', "Pesanan {$namaMenu} milik {$namaPemesan} berhasil dihapus.");
    }
}
