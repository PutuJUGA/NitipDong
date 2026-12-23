<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Titipan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TitipanController extends Controller
{
    /**
     * Aturan validasi bersama untuk store() dan update().
     * Saat tambah data baru (store), file image wajib diunggah.
     * Saat edit data (update), file image bersifat opsional (nullable) agar CRUD lama tetap berjalan.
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
     * READ: Menampilkan daftar seluruh titipan & ringkasan total tagihan.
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
     * CREATE FORM: Menampilkan halaman tambah titipan baru.
     */
    public function create(): View
    {
        $kategoris = Kategori::all();

        return view('titipan.create', compact('kategoris'));
    }

    /**
     * STORE: Validasi & simpan data titipan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->validationRules(false),
            $this->validationMessages()
        );

        $imagePath = $request->file('image')->store('titipans', 'public');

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
            'image'               => $imagePath,
        ]);

        return redirect()
            ->route('titipan.index')
            ->with('success', "Titipan {$validated['nama_menu']} atas nama {$validated['nama_pemesan']} berhasil ditambahkan!");
    }

    /**
     * EDIT FORM: Menampilkan halaman edit titipan.
     */
    public function edit(string $id): View
    {
        $titipan = Titipan::findOrFail($id);
        $kategoris = Kategori::all();

        return view('titipan.edit', compact('titipan', 'kategoris'));
    }

    /**
     * UPDATE: Validasi & perbarui data titipan di database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $titipan = Titipan::findOrFail($id);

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

        return redirect()
            ->route('titipan.index')
            ->with('success', "Data titipan {$titipan->nama_pemesan} ({$titipan->nama_menu}) berhasil diperbarui!");
    }

    /**
     * DESTROY: Hapus data titipan dari database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $titipan = Titipan::findOrFail($id);
        $namaPemesan = $titipan->nama_pemesan;
        $namaMenu = $titipan->nama_menu;

        if ($titipan->image && Storage::disk('public')->exists($titipan->image)) {
            Storage::disk('public')->delete($titipan->image);
        }

        $titipan->delete();

        return redirect()
            ->route('titipan.index')
            ->with('success', "Pesanan {$namaMenu} milik {$namaPemesan} berhasil dihapus.");
    }
}
