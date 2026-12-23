<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Titipan #{{ $titipan->id }} | NitipDong</title>
    <meta name="description" content="Perbarui rincian pesanan titipan makanan, status pembayaran, atau ganti foto menu di NitipDong.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ route('titipan.edit', $titipan->id) }}">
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
            <p class="font-bold mb-1">Validasi gagal! Periksa kembali data yang diubah:</p>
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

            <form action="{{ route('titipan.update', $titipan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5" novalidate>
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_pemesan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan <span class="text-rose-500">*</span></label>
                        <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan', $titipan->nama_pemesan) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_pemesan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('nama_pemesan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select id="kategori_id" name="kategori_id"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('kategori_id') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $titipan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="nama_menu" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu <span class="text-rose-500">*</span></label>
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $titipan->nama_menu) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_menu') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('nama_menu')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah (1-100) <span class="text-rose-500">*</span></label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $titipan->jumlah) }}" min="1" max="100"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('jumlah') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('jumlah')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_satuan" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan', $titipan->harga_satuan) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('harga_satuan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('harga_satuan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ongkir_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Ongkir (Rp)</label>
                        <input type="number" id="ongkir_proporsional" name="ongkir_proporsional" value="{{ old('ongkir_proporsional', $titipan->ongkir_proporsional) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('ongkir_proporsional') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('ongkir_proporsional')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="diskon_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Diskon (Rp)</label>
                        <input type="number" id="diskon_proporsional" name="diskon_proporsional" value="{{ old('diskon_proporsional', $titipan->diskon_proporsional) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('diskon_proporsional') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('diskon_proporsional')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status_bayar" class="block text-xs font-bold text-slate-700 mb-1.5">Status Pembayaran <span class="text-rose-500">*</span></label>
                        <select id="status_bayar" name="status_bayar"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('status_bayar') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                            <option value="Belum Lunas" {{ old('status_bayar', $titipan->status_bayar) === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ old('status_bayar', $titipan->status_bayar) === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                        @error('status_bayar')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan (Maks 255 karakter)</label>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan', $titipan->catatan) }}"
                            placeholder="Catatan khusus pesanan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('catatan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('catatan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 mb-1.5">Foto Menu / Bukti Titipan <span class="text-slate-400 font-medium">(Opsional saat edit)</span></label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl border border-dashed @error('image') border-rose-500 bg-rose-50/40 @else border-slate-300 bg-slate-50/70 @enderror">
                        <div class="w-28 h-28 rounded-xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                            @if($titipan->image)
                                <img id="image-preview" src="{{ asset('storage/' . $titipan->image) }}" alt="Foto menu {{ $titipan->nama_menu }}" width="112" height="112" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                <span id="preview-placeholder" class="text-3xl hidden">🍱</span>
                            @else
                                <span id="preview-placeholder" class="text-3xl">🍱</span>
                                <img id="image-preview" src="" alt="Preview Foto Menu" class="w-full h-full object-cover hidden">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            @if($titipan->image)
                                <p class="text-[11px] font-semibold text-slate-600 mb-2 truncate">
                                    Path saat ini: <code class="px-1.5 py-0.5 rounded bg-orange-50 text-orange-700 border border-orange-200">{{ $titipan->image }}</code>
                                </p>
                            @else
                                <p class="text-[11px] font-semibold text-slate-500 mb-2">Belum ada foto tersimpan untuk pesanan ini.</p>
                            @endif
                            <input type="file" id="image" name="image" accept="image/*"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer cursor-pointer">
                            <p class="text-[11px] text-slate-500 mt-2">
                                Biarkan kosong jika tidak ingin mengganti foto. Format gambar • Maksimal <strong>2048 KB (2 MB)</strong>.
                            </p>
                            @error('image')
                                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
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

    <script>
        const imageInput = document.getElementById('image');
        const previewImg = document.getElementById('image-preview');
        const previewPlaceholder = document.getElementById('preview-placeholder');

        imageInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('hidden');
                previewPlaceholder?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>
</html>
