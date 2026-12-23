# NitipDong 🍱

> **Gak Pusing Lagi Ngurusin Titipan Makanan Temen!**  
> Web application modern untuk kumpulin pesanan bareng, auto-split ongkir & diskon secara adil, dan pantau status pembayaran teman tanpa drama.

---

## 🛠️ Tech Stack
- **Frontend:** [Vue.js 3](https://vuejs.org/) (Composition API, `<script setup>`), [Vite](https://vite.dev/), [Tailwind CSS v4](https://tailwindcss.com/), [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)
- **Backend:** [Laravel](https://laravel.com/) (MVC, Eloquent ORM, Request Validation, RESTful JSON API, JWT Authentication)
- **Database:** SQLite (siap pakai) / MySQL

---

## 🚀 Menjalankan Proyek Secara Lokal

### Arsitektur Full-Stack Terpadu (Vue.js 3 + Laravel REST API + JWT Auth)
Aplikasi utama **NitipDong** (`src/`) terhubung langsung dengan backend Laravel (`backend/`) melalui **Vite Proxy** (`/api/*` ➔ `http://127.0.0.1:8000/api/*`) dan API client [`src/services/api.js`](src/services/api.js).

- **Akun Demo Login JWT:**
  - `admin@nitipdong.test` / `password123`
  - `budi@nitipdong.test` / `password123`

1. **Terminal 1 — Jalankan Backend Laravel (`backend/`):**
   ```bash
   cd backend
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
   Backend RESTful API, JWT Auth, File Storage (`/storage/*`), & Blade views berjalan di `http://127.0.0.1:8000`.

2. **Terminal 2 — Jalankan Frontend Utama (di Root):**
   ```bash
   npm install
   npm run dev
   ```
   Akses aplikasi utama melalui browser di `http://localhost:5173`.

3. **Opsional — Ekspos via Ngrok (Akses dari HP / Teman) di terminal 3:**
   ```bash
   ngrok http 5173
   ```

4. **Build untuk production:**
   ```bash
   npm run build
   ```

---

## Struktur Direktori Terpadu (1 Project)

Seluruh tugas mingguan (Week 4 – Week 14) telah disatukan ke dalam **1 struktur proyek full-stack** tanpa folder terpisah:

```text
NitipDong-main/
├── .github/workflows/deploy.yml   # CI/CD GitHub Pages
├── index.html                     # HTML entry point & font links
├── package.json                   # Dependensi frontend Vue + Tailwind
├── vite.config.js                 # Konfigurasi Vite, Tailwind & Proxy /api -> backend
├── public/
│   ├── api/
│   │   ├── menu-titipan.json      # Dataset katalog menu (Eksplorasi REST API)
│   │   └── error-404.json         # Contoh respon error 404
│   ├── LOGO.svg & favicon.svg     # Aset logo NitipDong
├── src/                           # Aplikasi Utama (Frontend Vue.js 3)
│   ├── services/api.js            # Client REST API + JWT Bearer Token & 401 handler
│   ├── components/
│   │   ├── ApiMenuExplorer.vue    # Modul Eksplor Menu & Fetch API (Week 4)
│   │   ├── OrmCrudManager.vue     # Modul Database ORM, CRUD & Auto-Split (Week 9-11)
│   │   ├── LoginPage.vue          # Halaman Login JWT Auth (Week 11)
│   │   ├── RegisterPage.vue       # Halaman Register JWT Auth (Week 11)
│   │   ├── MainMenu.vue           # Dashboard Sirkel, Room & Split-Bill
│   │   └── ...                    # Landing Page & komponen UI lainnya
│   └── App.vue                    # Root komponen aplikasi NitipDong
└── backend/                       # Backend Terpadu Laravel (Week 5-11)
    ├── app/
    │   ├── Http/Controllers/
    │   │   ├── TitipanController.php        # MVC Web Controller + Validation
    │   │   └── Api/
    │   │       ├── AuthController.php       # JWT Login, Register, Me, Logout
    │   │       └── TitipanApiController.php # RESTful JSON API CRUD
    │   └── Models/
    │       ├── User.php                     # Model User (JWTSubject)
    │       ├── Kategori.php                 # Model Kategori (hasMany Titipan)
    │       └── Titipan.php                  # Model Titipan (belongsTo, accessor total_tagihan)
    ├── config/
    │   ├── auth.php & jwt.php               # Guard 'api' driver 'jwt'
    │   └── cors.php                         # Konfigurasi CORS untuk Vite
    ├── database/
    │   ├── migrations/                      # Skema tabel users, kategoris, titipans
    │   └── seeders/DatabaseSeeder.php       # Akun demo, kategori, & data titipan
    ├── resources/views/titipan/             # Blade Views (index, create, edit)
    ├── routes/
    │   ├── web.php                          # Routing Web MVC
    │   └── api.php                          # Routing RESTful API + middleware auth:api
    └── README.md                            # Dokumentasi teknis backend & pengujian API
```

---

## Detail & Letak Tugas Mingguan (Week 4 – Week 14)

Meskipun seluruh folder `week*` sudah disatukan menjadi **1 proyek Full-Stack (`src/` + `backend/`)**, setiap materi praktikum mingguan tetap diterapkan secara penuh dan dapat ditelusuri pada lokasi berkas berikut:

## Week 4 — REST API & Fetch Explorer
Implementasi: Mengambil data katalog menu secara asinkron (fetch()), filter kategori, pencarian, loading state, dan penanganan error 404.

Letak Berkas:
public/api/menu-titipan.json
public/api/error-404.json
src/components/ApiMenuExplorer.vue

## Week 5 — Server-Side Rendering (PHP / Blade)
Implementasi: Rendering antarmuka HTML dinamis dari sisi server menggunakan data PHP dan template Blade + Tailwind CSS.

Letak Berkas:
backend/resources/views/titipan/index.blade.php
backend/resources/views/titipan/create.blade.php
backend/resources/views/titipan/edit.blade.php

## Week 6 — OOP PHP (Class, Enkapsulasi & Methods)
Implementasi: Penerapan class OOP (Titipan, Kategori, User), properti terenkapsulasi, casting, accessor getTotalTagihanAttribute(), formatRupiah(), dan isLunas().

Letak Berkas:
backend/app/Models/Titipan.php
backend/app/Models/Kategori.php
backend/app/Models/User.php

## Week 7 — Arsitektur MVC (Model-View-Controller)
Implementasi: Pemisahan tegas antara Model (logika & data), View (antarmuka Blade), dan Controller (alur request & response).

Letak Berkas:
Model: backend/app/Models/
Controller: backend/app/Http/Controllers/TitipanController.php
View: backend/resources/views/titipan/
Router: backend/routes/web.php

## Week 9 — Laravel CRUD + Database & Eloquent ORM
Implementasi: Migrasi multi-tabel relasional (kategoris 1:N titipans), seeder data awal, relasi hasMany & belongsTo, serta dashboard CRUD + Auto-Split di web utama.

Letak Berkas:
backend/database/migrations/
backend/database/seeders/DatabaseSeeder.php
src/components/OrmCrudManager.vue

## Week 10 — Controller, Routing, Validation & RESTful API
Implementasi: 6 method resource (index, create, store, edit, update, destroy), validasi berbahasa Indonesia (old() & @error), CORS, Vite Proxy, serta RESTful API (200, 201, 404, 422).

Letak Berkas:
backend/app/Http/Controllers/Api/TitipanApiController.php
backend/routes/api.php
backend/config/cors.php
vite.config.js

## Week 11 — JWT Authentication with Laravel
Implementasi: Mengamankan API dengan php-open-source-saver/jwt-auth, JWTSubject, guard api (jwt), middleware auth:api, respon JSON 401 Unauthorized, serta integrasi Login/Register/Logout & Bearer token di web utama.

Letak Berkas:
backend/app/Http/Controllers/Api/AuthController.php
backend/config/auth.php & backend/config/jwt.php
backend/bootstrap/app.php
src/services/api.js
src/components/LoginPage.vue & src/components/RegisterPage.vue
src/App.vue

## Week 12 — File Storage & File Upload (Sprint 10)
Implementasi: Mengelola upload foto menu / bukti titipan pada entitas `Titipan` dengan pemisahan database (path relatif) & storage fisik (`storage/app/public/titipans/`):
- **Task 01 (Add Image Field):** Migration kolom `image` (nullable) di tabel `titipans`, ditambahkan ke `$fillable` serta accessor `image_url` pada model `Titipan`.
- **Task 02 (Build File Upload):** Form `enctype="multipart/form-data"` di Blade (`create`, `index`, `edit`) & `FormData` di Vue (`OrmCrudManager.vue` + `api.js`), simpan ke disk `public` folder `titipans` melalui `$request->file('image')->store('titipans', 'public')`.
- **Task 03 (Add File Validation):** Validasi `required|image|max:2048` saat `store()` dan `nullable|image|max:2048` saat `update()` beserta pesan error berbahasa Indonesia (agar edit/toggle status Lunas/Auto-Split tetap berjalan tanpa wajib re-upload).
- **Task 04 (Display Uploaded Image):** Menampilkan thumbnail foto menu dari path database menggunakan `asset('storage/' . $item->image)` di Blade dan proxy `/storage` di Vite (`vite.config.js`) + lightbox preview & pembersihan file lama otomatis saat update/delete.

Letak Berkas:
backend/database/migrations/2026_12_23_000001_add_image_to_titipans_table.php
backend/app/Models/Titipan.php
backend/app/Http/Controllers/TitipanController.php
backend/app/Http/Controllers/Api/TitipanApiController.php
backend/resources/views/titipan/index.blade.php
backend/resources/views/titipan/create.blade.php
backend/resources/views/titipan/edit.blade.php
vite.config.js
src/services/api.js
src/components/OrmCrudManager.vue

## Week 13 — CORS & API Integration (Sprint 11)
Implementasi: Integrasi full-stack antara frontend Vue.js 3 dan RESTful API Laravel lintas origin tanpa CORS error:
- **Task 01 (Configure CORS):** `backend/config/cors.php` mengizinkan `localhost:5173`, `127.0.0.1:5173`, `localhost:3000`, `127.0.0.1:3000`, serta env `FRONTEND_URL` & `CORS_ALLOWED_ORIGINS`.
- **Task 02 (Consume Titipan API):** `src/services/api.js` mendukung mode Vite Proxy (default) maupun mode *cross-origin* langsung melalui `VITE_API_BASE_URL` (lihat `.env.example`), lengkap dengan `resolveApiUrl()`, `resolveStorageUrl()`, `healthApi()`, dan `getOriginComparison()`.
- **Task 03 (Connect CRUD, JWT & Testing):** Seluruh alur `GET`, `POST` (`FormData` + upload gambar), `PUT` (edit / toggle status / Auto-Split), `DELETE`, `JWT` (`Authorization: Bearer`), dan uji `CORS` tersedia langsung pada `OrmCrudManager.vue` (termasuk panel **Endpoint & Uji CORS / API** serta **Checklist Interaktif 13 Kriteria**).

Letak Berkas:
.env.example
backend/config/cors.php
backend/routes/api.php
backend/tests/Feature/CorsAndApiIntegrationTest.php
src/services/api.js
src/components/OrmCrudManager.vue

## Week 14 — SEO & Frontend Optimization (Sprint 12)
Implementasi: Optimasi SEO (metadata, semantic HTML, slug URL, image SEO, technical SEO) dan performa frontend (Core Web Vitals: LCP, INP, CLS) pada proyek NitipDong:
- **Metadata & Social Sharing:** Title unik, meta description, canonical, Open Graph, Twitter Card, robots, theme-color, serta JSON-LD `WebApplication` di `index.html`, update `document.title` & meta dinamis per halaman di `src/App.vue`, serta meta SEO pada seluruh Blade views (`index`, `create`, `edit`).
- **Heading & Semantic HTML:** Struktur semantik `<header>`, `<nav aria-label>`, `<main>`, `<section>`, `<article>`, `<footer>`, satu `<h1>` per halaman (`ScrollExpandMedia.vue` & `index.blade.php`).
- **SEO-Friendly URL & Slug:** Accessor `slug` (`Str::slug($this->nama_menu)`) pada model `Titipan` dan generator slug interaktif di `OrmCrudManager.vue`.
- **Image & Core Web Vitals Optimization:** Kompresi `src/assets/hero-fs.jpg` (`2,95 MB` → `427 KB`, turun ±85%), `fetchpriority="high"` pada hero image, `loading="lazy"` + `decoding="async"` + atribut `width`/`height` eksplisit & `alt` deskriptif di Vue dan Blade.
- **Technical SEO:** `public/robots.txt`, `public/sitemap.xml`, `backend/public/robots.txt`, dan route dinamis `GET /sitemap.xml` (`backend/resources/views/sitemap.blade.php`).
- **Audit SEO Interaktif:** Tab **SEO & Optimasi (W14)** di `OrmCrudManager.vue` dengan search snippet preview, slug generator, ringkasan LCP/INP/CLS, dan checklist audit 10 item tersimpan di `localStorage`.

Letak Berkas:
index.html
public/robots.txt
public/sitemap.xml
src/assets/hero-fs.jpg
src/App.vue
src/components/ScrollExpandMedia.vue
src/components/OrmCrudManager.vue
backend/app/Models/Titipan.php
backend/routes/web.php
backend/public/robots.txt
backend/resources/views/sitemap.blade.php
backend/resources/views/titipan/index.blade.php
backend/resources/views/titipan/create.blade.php
backend/resources/views/titipan/edit.blade.php