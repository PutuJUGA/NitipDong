# Pertemuan 11 - Pemrograman Web: JWT Authentication with Laravel (NitipDong 🍱)

Implementasi praktikum **Week 11 (Sprint 09)** untuk mengamankan RESTful API **NitipDong** menggunakan **JSON Web Token (JWT Authentication)** berbasis package `php-open-source-saver/jwt-auth`, terintegrasi langsung dengan frontend **Vue.js 3 (`src/`)**.

---

## 🔄 Perbandingan `week10` (Open API) vs `week11` (JWT Protected API)

| Aspek | `week10` (Open RESTful API) | `week11` (JWT Protected API) |
| :--- | :--- | :--- |
| **Akses Endpoint** | Terbuka untuk siapa saja tanpa login | Dilindungi middleware `auth:api` (wajib token JWT) |
| **Identitas User** | Tidak ada autentikasi | Guard `api` driver `jwt` dengan model `User` (`JWTSubject`) |
| **Respon Tanpa Token** | Mengembalikan `200 OK` | Mengembalikan `401 Unauthorized` (`{"message": "Unauthenticated."}`) |
| **Integrasi Frontend** | Panggilan langsung ke `/api/...` | Menggunakan `src/services/api.js` dengan header `Authorization: Bearer <token>` |

---

## 🔐 Struktur JWT & Cara Pengiriman Header

Token JWT terdiri atas 3 bagian yang dipisahkan titik (`.`):
```text
<Header>.<Payload>.<Signature>
```
1. **Header**: Informasi algoritma hashing (HS256) dan tipe token (`JWT`).
2. **Payload**: Klaim data user (`sub` dari `getJWTIdentifier()`, `name`, `email` dari `getJWTCustomClaims()`, serta `iat` & `exp`).
3. **Signature**: Tanda tangan kriptografis menggunakan `JWT_SECRET` di `.env` agar token tidak bisa dipalsukan.

Pada setiap request ke endpoint terproteksi, client wajib mengirim header:
```http
Authorization: Bearer <access_token>
Accept: application/json
```

---

## ⚙️ Instalasi & Konfigurasi JWT

```bash
cd week11
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
php artisan migrate --seed
php artisan serve
```

### Akun Demo Siap Pakai (Hasil Seeder)
- **Admin:** `admin@nitipdong.test` / `password123`
- **User:** `budi@nitipdong.test` / `password123`

---

## 🧪 6 Skenario Pengujian API (Postman / Insomnia / cURL)

### 1. `POST /api/login` (Valid ➔ `200 OK`)
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@nitipdong.test","password":"password123"}'
```
Respon: `200 OK` berisi `access_token`, `token_type: "bearer"`, `expires_in`, dan `user`.

### 2. `POST /api/login` (Password Salah / User Tidak Ada ➔ `401 Unauthorized`)
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@nitipdong.test","password":"salah"}'
```
Respon: `401 Unauthorized` (`{"status":"error","message":"Email atau password salah."}`).

### 3. `GET /api/titipans` dengan Token Valid ➔ `200 OK`
```bash
curl -X GET http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>"
```

### 4. `GET /api/titipans` Tanpa Header `Authorization` ➔ `401 Unauthorized`
```bash
curl -X GET http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json"
```
Respon: `401 Unauthorized` (`{"message":"Unauthenticated."}`).

### 5. `GET /api/titipans` dengan Token Invalid ➔ `401 Unauthorized`
```bash
curl -X GET http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json" \
  -H "Authorization: Bearer invalidtoken"
```
Respon: `401 Unauthorized` (`{"message":"Token is invalid."}`).

### 6. `POST /api/titipans` & `POST /api/logout` dengan Token Valid
```bash
# Tambah titipan baru (201 Created)
curl -X POST http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>" \
  -d '{"kategori_id":1,"nama_pemesan":"Rizky","nama_menu":"Soto Ayam","jumlah":1,"harga_satuan":15000,"status_bayar":"Belum Lunas"}'

# Logout & invalidate token (200 OK)
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>"
```


---

## Pertemuan 12 — File Storage & File Upload (Sprint 10)

Mengelola upload **foto menu / bukti titipan** pada tabel `titipans` menggunakan disk `public` (`storage/app/public/titipans/`).

### Setup Tambahan
```bash
cd backend
php artisan migrate
php artisan storage:link
```

### Aturan Validasi Upload
- `store()` (tambah data baru): `'image' => 'required|image|max:2048'`
- `update()` (edit / toggle status / auto-split): `'image' => 'nullable|image|max:2048'`
- Saat foto diganti atau titipan dihapus, file fisik lama otomatis dihapus melalui `Storage::disk('public')->delete(...)`.

### Pengujian Upload via cURL (`multipart/form-data`)
```bash
# Tambah titipan baru dengan foto (201 Created)
curl -X POST http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>" \
  -F "kategori_id=1" \
  -F "nama_pemesan=Rizky" \
  -F "nama_menu=Soto Ayam" \
  -F "jumlah=1" \
  -F "harga_satuan=15000" \
  -F "status_bayar=Belum Lunas" \
  -F "image=@/path/to/foto-soto.jpg"

# Update titipan sambil mengganti foto (200 OK)
curl -X POST http://127.0.0.1:8000/api/titipans/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>" \
  -F "_method=PUT" \
  -F "kategori_id=1" \
  -F "nama_pemesan=Rizky" \
  -F "nama_menu=Soto Ayam Spesial" \
  -F "jumlah=1" \
  -F "harga_satuan=18000" \
  -F "status_bayar=Lunas" \
  -F "image=@/path/to/foto-baru.png"

# Uji validasi gagal: tanpa file / PDF / > 2048 KB (422 Unprocessable Entity)
curl -X POST http://127.0.0.1:8000/api/titipans \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>" \
  -F "kategori_id=1" \
  -F "nama_pemesan=Rizky" \
  -F "nama_menu=Soto Ayam" \
  -F "jumlah=1" \
  -F "harga_satuan=15000" \
  -F "status_bayar=Belum Lunas"
```


---

## Pertemuan 13 — CORS & API Integration (Sprint 11)

### Konfigurasi CORS (`config/cors.php`)
Default origin yang diizinkan:
- `http://localhost:5173` & `http://127.0.0.1:5173` (Vite / Vue.js 3)
- `http://localhost:3000` & `http://127.0.0.1:3000`
- Tambahan dinamis melalui env `FRONTEND_URL` atau `CORS_ALLOWED_ORIGINS` (dipisahkan koma).

### Uji Preflight & Header CORS via cURL
```bash
# 1. Uji GET lintas origin dari localhost:5173 -> harus ada Access-Control-Allow-Origin
curl -i -H "Origin: http://localhost:5173" http://127.0.0.1:8000/api/health

# 2. Uji OPTIONS preflight untuk endpoint CRUD + Bearer token
curl -i -X OPTIONS http://127.0.0.1:8000/api/titipans \
  -H "Origin: http://localhost:5173" \
  -H "Access-Control-Request-Method: POST" \
  -H "Access-Control-Request-Headers: Authorization, Content-Type"

# 3. Jalankan automated feature test CORS + JWT + CRUD + File Upload
php artisan test tests/Feature/CorsAndApiIntegrationTest.php
```


---

## Pertemuan 14 — SEO & Frontend Optimization (Sprint 12)

### Fitur Technical & On-Page SEO Backend
- **Metadata & Semantic HTML:** Title unik, meta description, canonical, `robots` (`index, follow` di daftar utama; `noindex, follow` di form create/edit), Open Graph, serta `<h1>` semantik pada `resources/views/titipan/index.blade.php`.
- **Image SEO:** `alt` deskriptif berbasis `nama_menu` & `nama_pemesan`, `width`/`height` eksplisit, `loading="lazy"`, dan `decoding="async"`.
- **SEO-Friendly Slug:** Accessor `slug` (`Str::slug($this->nama_menu)`) di model `App\Models\Titipan` (ikut di-append pada respons JSON API).
- **Sitemap & Robots:** Route dinamis `GET /sitemap.xml` (`resources/views/sitemap.blade.php`) dan `public/robots.txt` yang mengizinkan crawling halaman publik sekaligus mengecualikan `/api/` dan `/titipan/*/edit`.
