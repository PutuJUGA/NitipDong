<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Titipan Baru | NitipDong</title>
    <meta name="description" content="Tambahkan pesanan titipan makanan baru lengkap dengan kategori, harga, ongkir, diskon, dan foto menu di NitipDong.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ route('titipan.create') }}">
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
                    <p class="text-[11px] text-slate-500 font-medium">Tambah Titipan Baru (GET /titipan/create)</p>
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
            <p class="font-bold mb-1">Validasi gagal! Periksa kembali input berikut:</p>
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
                    <h1 class="text-xl font-extrabold text-slate-900">📝 Form Tambah Titipan Baru</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan pesanan baru untuk disimpan ke database melalui <code class="text-orange-600 font-semibold">TitipanController@store</code>.</p>
                </div>
                <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-600">
                    POST /titipan
                </span>
            </div>

            <form action="{{ route('titipan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" novalidate>
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_pemesan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan <span class="text-rose-500">*</span></label>
                        <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan') }}"
                            placeholder="Contoh: Syauqi / Nadia"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_pemesan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('nama_pemesan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select id="kategori_id" name="kategori_id"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('kategori_id') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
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
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu') }}"
                        placeholder="Contoh: Ayam Geprek Sambal Korek + Es Teh"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_menu') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('nama_menu')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah (1-100) <span class="text-rose-500">*</span></label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="100"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('jumlah') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('jumlah')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_satuan" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                        <input type="number" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan') }}" min="0"
                            placeholder="18000"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('harga_satuan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('harga_satuan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ongkir_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Ongkir (Rp)</label>
                        <input type="number" id="ongkir_proporsional" name="ongkir_proporsional" value="{{ old('ongkir_proporsional', 2500) }}" min="0"
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('ongkir_proporsional') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('ongkir_proporsional')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="diskon_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Diskon (Rp)</label>
                        <input type="number" id="diskon_proporsional" name="diskon_proporsional" value="{{ old('diskon_proporsional', 0) }}" min="0"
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
                            <option value="Belum Lunas" {{ old('status_bayar') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ old('status_bayar') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                        @error('status_bayar')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan (Maks 255 karakter)</label>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}"
                            placeholder="Catatan khusus pesanan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('catatan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                        @error('catatan')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-slate-700 mb-1.5">Foto Menu / Bukti Titipan <span class="text-rose-500">*</span></label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl border border-dashed @error('image') border-rose-500 bg-rose-50/40 @else border-slate-300 bg-slate-50/70 @enderror">
                        <div id="preview-wrapper" class="w-24 h-24 rounded-xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                            <span id="preview-placeholder" class="text-3xl">🍱</span>
                            <img id="image-preview" src="" alt="Preview Foto Menu" class="w-full h-full object-cover hidden">
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="file" id="image" name="image" accept="image/*"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer cursor-pointer">
                            <p class="text-[11px] text-slate-500 mt-2">
                                Format gambar (JPG, PNG, WebP, GIF) • Maksimal <strong>2048 KB (2 MB)</strong>. File disimpan ke <code class="text-orange-600 font-semibold">storage/app/public/titipans/</code>.
                            </p>
                            @error('image')
                                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('titipan.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                        Simpan Titipan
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
            if (!file || !file.type.startsWith('image/')) {
                previewImg.src = '';
                previewImg.classList.add('hidden');
                previewPlaceholder.classList.remove('hidden');
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>
</html>
