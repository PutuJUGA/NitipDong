# Pertemuan 10 - Pemrograman Web: Controller, Routing, Validation & RESTful API (NitipDong 🍱)

Implementasi praktikum **Week 10 (Sprint 08)** untuk proyek **NitipDong** menggunakan **Laravel 11/12**, **Dedicated Resource Controller**, **Request Validation**, **CORS**, dan **RESTful JSON API** yang terhubung langsung ke aplikasi utama **Vue.js 3 (`src/`)**.

---

## 🏗️ Arsitektur Controller – Routing – Validation

1. **Web Routing (`routes/web.php`)**
   - Seluruh route bersih tanpa closure dan langsung diarahkan ke `TitipanController`:
     - `GET /` & `GET /titipan` ➔ `TitipanController@index`
     - `GET /titipan/create` ➔ `TitipanController@create`
     - `POST /titipan` ➔ `TitipanController@store`
     - `GET /titipan/{id}/edit` ➔ `TitipanController@edit`
     - `PUT /titipan/{id}` ➔ `TitipanController@update`
     - `DELETE /titipan/{id}` ➔ `TitipanController@destroy`
2. **Request & Input Validation (`TitipanController` & `TitipanApiController`)**
   - Memvalidasi setiap field dengan pesan error berbahasa Indonesia (`kategori_id`, `nama_pemesan`, `nama_menu`, `jumlah` 1–100, `harga_satuan`, `ongkir_proporsional`, `diskon_proporsional`, `status_bayar`, `catatan`).
   - Pada Blade Views (`index.blade.php`, `create.blade.php`, `edit.blade.php`), menggunakan `old()` agar input tidak hilang dan `@error('...')` untuk menampilkan pesan kesalahan per kolom.
3. **RESTful JSON API (`routes/api.php` & `TitipanApiController.php`)**
   - Menggunakan format respon JSON konsisten: `{ status, message, data }`.
   - CORS dikonfigurasi di `config/cors.php` untuk mengizinkan origin `http://localhost:5173` (Vite/Vue.js 3).

---

## 📡 Daftar Endpoint RESTful API & Status Code

| Method | Endpoint | Status Code | Keterangan |
| :--- | :--- | :---: | :--- |
| `GET` | `/api/kategoris` | `200 OK` | Mengambil daftar kategori untuk dropdown frontend |
| `GET` | `/api/titipans` | `200 OK` | Mengambil seluruh daftar titipan + relasi `kategori` & `total_tagihan` |
| `POST` | `/api/titipans` | `201 Created` / `422` | Menyimpan titipan baru (`422` jika gagal validasi) |
| `GET` | `/api/titipans/{id}` | `200 OK` / `404` | Mengambil detail 1 titipan (`404` jika ID tidak ditemukan) |
| `PUT` / `PATCH` | `/api/titipans/{id}` | `200 OK` / `422` / `404` | Memperbarui data titipan & status pembayaran |
| `DELETE` | `/api/titipans/{id}` | `200 OK` / `404` | Menghapus data titipan dari database |

---

## 🧪 Skenario Uji Postman / Insomnia

1. **GET Semua Titipan:** `GET http://127.0.0.1:8000/api/titipans` ➔ Pastikan status `200 OK` dengan daftar `data` dan objek `kategori`.
2. **POST Titipan Valid:** `POST http://127.0.0.1:8000/api/titipans` dengan Header `Accept: application/json` dan Body JSON:
   ```json
   {
     "kategori_id": 1,
     "nama_pemesan": "Rizky Ramadhan",
     "nama_menu": "Mie Ayam Bakso Jumbo",
     "jumlah": 2,
     "harga_satuan": 15000,
     "ongkir_proporsional": 2500,
     "diskon_proporsional": 1000,
     "status_bayar": "Belum Lunas",
     "catatan": "Sawi banyak"
   }
   ```
   ➔ Pastikan status `201 Created`.
3. **POST Gagal Validasi (`422`):** Kirim `POST` dengan `nama_pemesan: ""` atau `jumlah: 0` ➔ Pastikan status `422 Unprocessable Entity` dengan pesan error Bahasa Indonesia.
4. **GET / PUT / DELETE ID Tidak Ada (`404`):** Akses `/api/titipans/99999` ➔ Pastikan status `404 Not Found`.

---

## 🚀 Cara Menjalankan Server `week10/`

```bash
cd week10
php artisan migrate:fresh --seed
php artisan serve
```
Server berjalan di `http://127.0.0.1:8000`.
