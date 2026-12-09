<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Titipan #{{ $titipan->id }} - NitipDong 🍱</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased flex flex-col">

    <!-- Navbar -->
    <header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-orange-500 to-amber-400 flex items-center justify-center text-xl shadow-md shadow-orange-500/20">
                    🍱
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">
                        Nitip<span class="text-orange-500">Dong</span>
                    </span>
                    <p class="text-[11px] text-slate-500 font-medium">Edit Data Titipan #{{ $titipan->id }}</p>
                </div>
            </div>

            <a href="{{ route('titipan.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs transition">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">

        @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <p class="font-bold mb-1">Periksa kembali data yang diubah:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="pb-4 border-b border-slate-100 mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900">✏️ Edit Pesanan Titipan</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui rincian pesanan atau ubah status pembayaran menjadi Lunas.</p>
                </div>
                <span class="text-xs font-extrabold px-3 py-1 rounded-full {{ $titipan->isLunas() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $titipan->status_bayar }}
                </span>
            </div>

            <form action="{{ route('titipan.update', $titipan->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_pemesan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan <span class="text-rose-500">*</span></label>
                        <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $titipan->nama_pemesan) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select id="kategori_id" name="kategori_id" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $titipan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="nama_menu" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu <span class="text-rose-500">*</span></label>
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $titipan->nama_menu) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah (Qty) <span class="text-rose-500">*</span></label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $titipan->jumlah) }}" min="1" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="harga_satuan" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan', $titipan->harga_satuan) }}" min="0" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="ongkir_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Ongkir (Rp)</label>
                        <input type="number" id="ongkir_proporsional" name="ongkir_proporsional" value="{{ old('ongkir_proporsional', $titipan->ongkir_proporsional) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>

                    <div>
                        <label for="diskon_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Diskon (Rp)</label>
                        <input type="number" id="diskon_proporsional" name="diskon_proporsional" value="{{ old('diskon_proporsional', $titipan->diskon_proporsional) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status_bayar" class="block text-xs font-bold text-slate-700 mb-1.5">Status Pembayaran <span class="text-rose-500">*</span></label>
                        <select id="status_bayar" name="status_bayar" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                            <option value="Belum Lunas" {{ old('status_bayar', $titipan->status_bayar) === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ old('status_bayar', $titipan->status_bayar) === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>

                    <div>
                        <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan</label>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan', $titipan->catatan) }}"
                            placeholder="Catatan khusus pesanan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-600">Total Tagihan Saat Ini (Accessor Eloquent):</span>
                    <span class="text-lg font-extrabold text-orange-600">
                        Rp {{ number_format($titipan->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('titipan.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

    </main>

</body>
</html>
