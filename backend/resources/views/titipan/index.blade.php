<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NitipDong 🍱 - Pertemuan 10: Controller, Validation &amp; RESTful API</title>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-orange-500 to-amber-400 flex items-center justify-center text-2xl shadow-md shadow-orange-500/20">
                    🍱
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">
                            Nitip<span class="text-orange-500">Dong</span>
                        </span>
                        <span class="text-[10px] uppercase font-extrabold px-2.5 py-0.5 rounded-full bg-orange-100 text-orange-700 border border-orange-200">
                            Week 10 • Controller, Validation &amp; API
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">
                        Full CRUD Resource Controller, Request Validation &amp; RESTful JSON API
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('titipan.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs sm:text-sm shadow-md shadow-orange-500/25 transition">
                    <span>+ Halaman Create</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">

        <!-- Flash Notifikasi Sukses -->
        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <span class="text-lg">✅</span>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold text-lg">&times;</button>
        </div>
        @endif

        <!-- Ringkasan Error Validasi -->
        @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-sm">
            <p class="font-bold mb-1">Validasi gagal! Periksa kembali input berikut:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- 4 Kartu Ringkasan Atas -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                    <span>Total Pesanan</span>
                    <span class="text-lg">📦</span>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">
                    {{ $totalPesanan }} <span class="text-sm font-semibold text-slate-400">Item</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Dari {{ $kategoris->count() }} kategori menu</p>
            </div>

            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                    <span>Total Tagihan Keseluruhan</span>
                    <span class="text-lg">💰</span>
                </div>
                <div class="text-2xl font-extrabold text-orange-600">
                    Rp {{ number_format($totalTagihanKeseluruhan, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Termasuk ongkir &amp; potongan diskon</p>
            </div>

            <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
                    <span>Sudah Lunas</span>
                    <span class="text-lg">✅</span>
                </div>
                <div class="text-2xl font-extrabold text-emerald-700">
                    Rp {{ number_format($sudahLunas, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-emerald-600 mt-1">Dana sudah masuk ke host</p>
            </div>

            <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-200 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-amber-700 mb-2">
                    <span>Belum Lunas</span>
                    <span class="text-lg">⏳</span>
                </div>
                <div class="text-2xl font-extrabold text-amber-700">
                    Rp {{ number_format($belumLunas, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-amber-600 mt-1">Menunggu transfer teman</p>
            </div>
        </section>

        <!-- Form Tambah Titipan Cepat (dengan validasi & old input) -->
        <section id="form-tambah" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100 mb-6">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">📝 Tambah Titipan Baru (Validasi Laravel)</h2>
                    <p class="text-xs text-slate-500">Setiap input divalidasi oleh <code class="text-orange-600 font-semibold">TitipanController@store</code> dan menampilkan pesan error per kolom.</p>
                </div>
                <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-600">
                    POST /titipan
                </span>
            </div>

            <form action="{{ route('titipan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" novalidate>
                @csrf

                <!-- Nama Pemesan -->
                <div>
                    <label for="nama_pemesan" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan <span class="text-rose-500">*</span></label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" value="{{ old('nama_pemesan') }}"
                        placeholder="Contoh: Syauqi / Nadia"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_pemesan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('nama_pemesan')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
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

                <!-- Nama Menu -->
                <div class="lg:col-span-2">
                    <label for="nama_menu" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu <span class="text-rose-500">*</span></label>
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu') }}"
                        placeholder="Contoh: Ayam Geprek Sambal Korek + Es Teh"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('nama_menu') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('nama_menu')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah -->
                <div>
                    <label for="jumlah" class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah (1-100) <span class="text-rose-500">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="100"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('jumlah') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('jumlah')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Satuan -->
                <div>
                    <label for="harga_satuan" class="block text-xs font-bold text-slate-700 mb-1.5">Harga Satuan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan') }}" min="0"
                        placeholder="18000"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('harga_satuan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('harga_satuan')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ongkir Proporsional -->
                <div>
                    <label for="ongkir_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Ongkir Proporsional (Rp)</label>
                    <input type="number" id="ongkir_proporsional" name="ongkir_proporsional" value="{{ old('ongkir_proporsional', 2500) }}" min="0"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('ongkir_proporsional') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('ongkir_proporsional')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Diskon Proporsional -->
                <div>
                    <label for="diskon_proporsional" class="block text-xs font-bold text-slate-700 mb-1.5">Diskon Proporsional (Rp)</label>
                    <input type="number" id="diskon_proporsional" name="diskon_proporsional" value="{{ old('diskon_proporsional', 0) }}" min="0"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('diskon_proporsional') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('diskon_proporsional')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Bayar -->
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

                <!-- Catatan -->
                <div class="lg:col-span-2">
                    <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan (Maks 255 karakter)</label>
                    <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}"
                        placeholder="Contoh: Sambal dipisah, es sedikit"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/30 @error('catatan') border-rose-500 bg-rose-50/40 @else border-slate-300 focus:border-orange-500 @enderror">
                    @error('catatan')
                        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="flex items-end">
                    <button type="submit"
                        class="w-full px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                        Simpan Titipan
                    </button>
                </div>
            </form>
        </section>

        <!-- Filter & Tabel Daftar Titipan -->
        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">📋 Daftar Titipan Makanan</h2>
                    <p class="text-xs text-slate-500">RESTful API tersedia pada <code class="text-orange-600 font-semibold">/api/titipans</code> &amp; <code class="text-orange-600 font-semibold">/api/kategoris</code>.</p>
                </div>

                <form action="{{ route('titipan.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pemesan / menu..."
                        class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:border-orange-500">

                    <select name="kategori_id" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:border-orange-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }} ({{ $kat->titipans_count }})
                            </option>
                        @endforeach
                    </select>

                    <select name="status_bayar" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:border-orange-500">
                        <option value="">Semua Status</option>
                        <option value="Lunas" {{ request('status_bayar') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ request('status_bayar') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'kategori_id', 'status_bayar']))
                        <a href="{{ route('titipan.index') }}" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if($titipans->isEmpty())
                <div class="p-16 text-center">
                    <div class="text-5xl mb-3">🍽️</div>
                    <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Data Titipan</h3>
                    <p class="text-xs text-slate-500">Silakan tambahkan titipan baru melalui form di atas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-extrabold tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-5">Pemesan</th>
                                <th class="py-3.5 px-5">Menu &amp; Kategori</th>
                                <th class="py-3.5 px-5 text-center">Qty</th>
                                <th class="py-3.5 px-5 text-right">Harga Satuan</th>
                                <th class="py-3.5 px-5 text-right">Ongkir / Diskon</th>
                                <th class="py-3.5 px-5 text-right">Total Tagihan</th>
                                <th class="py-3.5 px-5 text-center">Status Bayar</th>
                                <th class="py-3.5 px-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($titipans as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center font-extrabold text-sm">
                                            {{ strtoupper(substr($item->nama_pemesan, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $item->nama_pemesan }}</div>
                                            <div class="text-[11px] text-slate-400">{{ $item->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-5">
                                    <div class="font-bold text-slate-800">{{ $item->nama_menu }}</div>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        @if($item->kategori)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                {{ $item->kategori->nama_kategori }}
                                            </span>
                                        @endif
                                        @if($item->catatan)
                                            <span class="text-xs text-slate-500 italic">"{{ $item->catatan }}"</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-center font-bold text-slate-700">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap text-slate-700 font-medium">
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap text-xs">
                                    <div class="text-slate-600">+ Ongkir: Rp {{ number_format($item->ongkir_proporsional, 0, ',', '.') }}</div>
                                    <div class="text-emerald-600 font-semibold">- Diskon: Rp {{ number_format($item->diskon_proporsional, 0, ',', '.') }}</div>
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap font-extrabold text-slate-900 text-base">
                                    Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    @if($item->isLunas())
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ✓ Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                            ⏳ Belum Lunas
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('titipan.edit', $item->id) }}"
                                            class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('titipan.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus titipan {{ $item->nama_menu }} milik {{ $item->nama_pemesan }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

    </main>

    <footer class="border-t border-slate-200 bg-white mt-12 py-6 text-center text-xs text-slate-500">
        <p class="font-medium">NitipDong 🍱 &copy; {{ date('Y') }} • Praktikum Pemrograman Web (Pertemuan 10: Controller, Routing, Validation &amp; RESTful API)</p>
    </footer>

</body>
</html>
