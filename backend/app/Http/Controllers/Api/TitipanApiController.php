<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Titipan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TitipanApiController extends Controller
{
    /**
     * Aturan validasi bersama untuk store() dan update().
     * Saat tambah data baru (store), file image wajib diunggah.
     * Saat update data (edit / toggle status / auto-split), file image bersifat opsional.
     */
    private function validationRules(bool $isUpdate = false): array
    {
        return [
            'kategori_id'         => 'required|exists:kategoris,id',
            'nama_pemesan'        => 'required|string|max:100',
            'nama_menu'           => 'required|string|max:150',
            'jumlah'              => 'required|integer|min:1|max:100',
            'harga_satuan'        => 'required|integer|min:0',
            'ongkir_proporsional' => 'nullable|integer|min:0',
            'diskon_proporsional' => 'nullable|integer|min:0',
            'status_bayar'        => 'required|in:Belum Lunas,Lunas',
            'catatan'             => 'nullable|string|max:255',
            'image'               => $isUpdate ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    /**
     * Pesan error validasi berbahasa Indonesia.
     */
    private function validationMessages(): array
    {
        return [
            'kategori_id.required'        => 'Kategori menu wajib dipilih.',
            'kategori_id.exists'          => 'Kategori yang dipilih tidak ditemukan.',
            'nama_pemesan.required'       => 'Nama pemesan wajib diisi.',
            'nama_pemesan.max'            => 'Nama pemesan maksimal 100 karakter.',
            'nama_menu.required'          => 'Nama menu wajib diisi.',
            'nama_menu.max'               => 'Nama menu maksimal 150 karakter.',
            'jumlah.required'             => 'Jumlah pesanan wajib diisi.',
            'jumlah.integer'              => 'Jumlah pesanan harus berupa angka bulat.',
            'jumlah.min'                  => 'Jumlah pesanan minimal 1 porsi.',
            'jumlah.max'                  => 'Jumlah pesanan maksimal 100 porsi.',
            'harga_satuan.required'       => 'Harga satuan wajib diisi.',
            'harga_satuan.integer'        => 'Harga satuan harus berupa angka bulat.',
            'harga_satuan.min'            => 'Harga satuan tidak boleh kurang dari 0.',
            'ongkir_proporsional.integer' => 'Ongkir proporsional harus berupa angka bulat.',
            'ongkir_proporsional.min'     => 'Ongkir proporsional tidak boleh kurang dari 0.',
            'diskon_proporsional.integer' => 'Diskon proporsional harus berupa angka bulat.',
            'diskon_proporsional.min'     => 'Diskon proporsional tidak boleh kurang dari 0.',
            'status_bayar.required'       => 'Status pembayaran wajib dipilih.',
            'status_bayar.in'             => 'Status pembayaran harus Belum Lunas atau Lunas.',
            'catatan.max'                 => 'Catatan maksimal 255 karakter.',
            'image.required'              => 'Foto menu / bukti titipan wajib diunggah.',
            'image.image'                 => 'File yang diunggah harus berupa gambar.',
            'image.max'                   => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ];
    }

    /**
     * GET /api/titipans -> 200 OK
     * Daftar titipan beserta relasi kategori dan total_tagihan.
     */
    public function index(Request $request): JsonResponse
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

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar titipan berhasil diambil.',
            'data'    => $titipans,
        ], 200);
    }

    /**
     * POST /api/titipans -> 201 Created atau 422 Unprocessable Entity
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(
            $this->validationRules(false),
            $this->validationMessages()
        );

        $imagePath = $request->file('image')->store('titipans', 'public');

        $titipan = Titipan::create([
            'kategori_id'         => $validated['kategori_id'],
            'nama_pemesan'        => $validated['nama_pemesan'],
            'nama_menu'           => $validated['nama_menu'],
            'jumlah'              => $validated['jumlah'],
            'harga_satuan'        => $validated['harga_satuan'],
            'ongkir_proporsional' => $validated['ongkir_proporsional'] ?? 0,
            'diskon_proporsional' => $validated['diskon_proporsional'] ?? 0,
            'status_bayar'        => $validated['status_bayar'],
            'catatan'             => $validated['catatan'] ?? null,
            'image'               => $imagePath,
        ]);

        $titipan->load('kategori');

        return response()->json([
            'status'  => 'success',
            'message' => 'Titipan baru berhasil ditambahkan ke database.',
            'data'    => $titipan,
        ], 201);
    }

    /**
     * GET /api/titipans/{id} -> 200 OK atau 404 Not Found
     */
    public function show(string $id): JsonResponse
    {
        $titipan = Titipan::with('kategori')->find($id);

        if (!$titipan) {
            return response()->json([
                'status'  => 'error',
                'message' => "Data titipan dengan ID {$id} tidak ditemukan.",
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail titipan berhasil diambil.',
            'data'    => $titipan,
        ], 200);
    }

    /**
     * PUT/PATCH /api/titipans/{id} -> 200 OK, 422, atau 404
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $titipan = Titipan::find($id);

        if (!$titipan) {
            return response()->json([
                'status'  => 'error',
                'message' => "Data titipan dengan ID {$id} tidak ditemukan.",
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate(
            $this->validationRules(true),
            $this->validationMessages()
        );

        $imagePath = $titipan->image;

        if ($request->hasFile('image')) {
            if ($titipan->image && Storage::disk('public')->exists($titipan->image)) {
                Storage::disk('public')->delete($titipan->image);
            }
            $imagePath = $request->file('image')->store('titipans', 'public');
        }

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
            'image'               => $imagePath,
        ]);

        $titipan->load('kategori');

        return response()->json([
            'status'  => 'success',
            'message' => "Data titipan {$titipan->nama_pemesan} berhasil diperbarui.",
            'data'    => $titipan,
        ], 200);
    }

    /**
     * DELETE /api/titipans/{id} -> 200 OK atau 404
     */
    public function destroy(string $id): JsonResponse
    {
        $titipan = Titipan::find($id);

        if (!$titipan) {
            return response()->json([
                'status'  => 'error',
                'message' => "Data titipan dengan ID {$id} tidak ditemukan.",
                'data'    => null,
            ], 404);
        }

        $deletedData = $titipan->toArray();

        if ($titipan->image && Storage::disk('public')->exists($titipan->image)) {
            Storage::disk('public')->delete($titipan->image);
        }

        $titipan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data titipan berhasil dihapus.',
            'data'    => $deletedData,
        ], 200);
    }
}
