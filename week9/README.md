# Pertemuan 9 - Pemrograman Web: Laravel + CRUD + Database (NitipDong 🍱)

Implementasi praktikum **Week 9** untuk proyek web **NitipDong** (Aplikasi web untuk mengumpulkan titipan makanan teman, auto-split ongkir & diskon, serta memantau status pembayaran) menggunakan **Laravel**, **Database Relasional (SQLite / MySQL)**, **Eloquent ORM**, dan **Tailwind CSS**.

---

## 🔄 Alur Kerja Laravel MVC + Eloquent ORM pada NitipDong

1. **Request & Routing (`routes/web.php`)**
   - Setiap permintaan HTTP dari browser (`GET /`, `POST /titipan`, `GET /titipan/{id}/edit`, `PUT /titipan/{id}`, `DELETE /titipan/{id}`) diarahkan ke method yang sesuai di `TitipanController`.
2. **Controller (`app/Http/Controllers/TitipanController.php`)**
   - Menerima dan memvalidasi input request (`$request->validate(...)`).
   - Berinteraksi dengan database melalui Eloquent ORM (`Titipan::with('kategori')->latest()->get()`, `Titipan::findOrFail($id)`, `Titipan::create(...)`).
   - Menghitung ringkasan tagihan (**Total Pesanan**, **Total Tagihan Keseluruhan**, **Sudah Lunas**, **Belum Lunas**) dan meneruskannya ke Blade View atau mengarahkan ulang dengan *flash message* sukses.
3. **Model & Eloquent ORM (`app/Models/`)**
   - `Kategori` dan `Titipan` memetakan tabel `kategoris` dan `titipans` ke objek PHP beserta relasi `hasMany` / `belongsTo` serta *accessor* `total_tagihan`.
4. **Blade View (`resources/views/titipan/`)**
   - Merender antarmuka HTML modern berbasis **Tailwind CSS** & font **Plus Jakarta Sans** secara dinamis dari data database (bukan *hard-code*).

---

## 🗄️ Struktur Tabel & Relasi `Kategori` – `Titipan`

Relasi antar tabel menggunakan pola **One-to-Many (`1 : N`)**:
- **Satu `Kategori` memiliki banyak `Titipan`** (`Kategori::hasMany(Titipan::class)`).
- **Setiap `Titipan` dimiliki oleh satu `Kategori`** (`Titipan::belongsTo(Kategori::class)`).

```text
┌─────────────────────────────┐               ┌───────────────────────────────────────────┐
│          kategoris          │               │                 titipans                  │
├─────────────────────────────┤               ├───────────────────────────────────────────┤
│ id (PK)                     │ 1           N │ id (PK)                                   │
│ nama_kategori (string)      │───────────────│ kategori_id (FK -> kategoris.id, cascade) │
│ deskripsi (text, nullable)  │   hasMany     │ nama_pemesan (string)                     │
│ created_at                  │   belongsTo   │ nama_menu (string)                        │
│ updated_at                  │               │ jumlah (integer, default: 1)              │
└─────────────────────────────┘               │ harga_satuan (integer)                    │
                                              │ ongkir_proporsional (integer, default: 0) │
                                              │ diskon_proporsional (integer, default: 0) │
                                              │ status_bayar (enum: Belum Lunas, Lunas)   │
                                              │ catatan (text, nullable)                  │
                                              │ created_at / updated_at                   │
                                              └───────────────────────────────────────────┘
```

### Rumus Accessor `total_tagihan` (`App\Models\Titipan`)
```php
total_tagihan = (harga_satuan * jumlah) + ongkir_proporsional - diskon_proporsional
```

---

## 📁 Struktur Berkas Utama di `week9/`

```text
week9/
├── app/
│   ├── Http/Controllers/
│   │   └── TitipanController.php          # CRUD lengkap (index, store, edit, update, destroy)
│   └── Models/
│       ├── Kategori.php                   # Model Kategori + relasi hasMany(Titipan)
│       └── Titipan.php                    # Model Titipan + relasi belongsTo(Kategori) + accessor total_tagihan
├── database/
│   ├── migrations/
│   │   ├── 2026_11_09_122420_create_kategoris_table.php
│   │   └── 2026_11_09_122421_create_titipans_table.php
│   └── seeders/
│       └── DatabaseSeeder.php             # Seed 4 kategori & 6 titipan realistis NitipDong
├── resources/views/titipan/
│   ├── index.blade.php                    # Halaman daftar titipan, ringkasan, & form tambah
│   └── edit.blade.php                     # Halaman form edit titipan & status pembayaran
├── routes/
│   └── web.php                            # Route GET, POST, PUT, DELETE untuk CRUD Titipan
└── README.md                              # Dokumentasi modul Week 9
```

---

## 🚀 Perintah Terminal untuk Menjalankan Proyek

Masuk ke direktori `week9/`:
```bash
cd week9
```

Jalankan langkah berikut secara berurutan (jika baru pertama kali *clone* / setup):
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

> **Catatan Windows (PowerShell/CMD):** Jika menggunakan Command Prompt atau PowerShell tanpa Git Bash, ganti `cp .env.example .env` dengan `copy .env.example .env`.
> Jika menggunakan MySQL (XAMPP), pastikan database sudah dibuat (misal `nitipdong_db`) dan sesuaikan `DB_CONNECTION=mysql` serta `DB_DATABASE=nitipdong_db` di file `.env` sebelum menjalankan `php artisan migrate --seed`.

Setelah `php artisan serve` berjalan, buka browser pada:
```text
http://127.0.0.1:8000
```
