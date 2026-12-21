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
   php artisan serve
   ```
   Backend RESTful API, JWT Auth, & Blade views berjalan di `http://127.0.0.1:8000`.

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

## 📁 Struktur Direktori Terpadu (1 Project)

Seluruh tugas mingguan (Week 4 – Week 11) telah disatukan ke dalam **1 struktur proyek full-stack** tanpa folder terpisah:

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

## 📚 Detail & Letak Tugas Mingguan (Week 4 – Week 11)

Meskipun seluruh folder `week*` sudah disatukan menjadi **1 proyek Full-Stack (`src/` + `backend/`)**, setiap materi praktikum mingguan tetap diterapkan secara penuh dan dapat ditelusuri pada lokasi berkas berikut:

| Minggu | Materi / Topik Praktikum | Penjelasan Implementasi di NitipDong | Letak Berkas dalam Proyek |
| :---: | :--- | :--- | :--- |
| **Week 4** | **REST API & Fetch Explorer** | Mengambil data katalog menu makanan secara asinkron (`fetch()`), filter kategori, pencarian, *loading state*, dan penanganan error `404`. | - [`public/api/menu-titipan.json`](public/api/menu-titipan.json)<br>- [`public/api/error-404.json`](public/api/error-404.json)<br>- [`src/components/ApiMenuExplorer.vue`](src/components/ApiMenuExplorer.vue) |
| **Week 5** | **Server-Side Rendering (PHP / Blade)** | Rendering antarmuka HTML dinamis dari sisi server menggunakan data PHP dan template Blade + Tailwind CSS. | - [`backend/resources/views/titipan/index.blade.php`](backend/resources/views/titipan/index.blade.php)<br>- [`backend/resources/views/titipan/create.blade.php`](backend/resources/views/titipan/create.blade.php)<br>- [`backend/resources/views/titipan/edit.blade.php`](backend/resources/views/titipan/edit.blade.php) |
| **Week 6** | **OOP PHP (Class, Enkapsulasi & Methods)** | Penerapan class OOP (`Titipan`, `Kategori`, `User`), properti terenkapsulasi, *casting*, accessor `getTotalTagihanAttribute()`, `formatRupiah()`, dan `isLunas()`. | - [`backend/app/Models/Titipan.php`](backend/app/Models/Titipan.php)<br>- [`backend/app/Models/Kategori.php`](backend/app/Models/Kategori.php)<br>- [`backend/app/Models/User.php`](backend/app/Models/User.php) |
| **Week 7** | **Arsitektur MVC (Model-View-Controller)** | Pemisahan tegas antara **Model** (logika & data), **View** (antarmuka Blade), dan **Controller** (pengatur alur request & response). | - **Model:** [`backend/app/Models/`](backend/app/Models/)<br>- **Controller:** [`backend/app/Http/Controllers/TitipanController.php`](backend/app/Http/Controllers/TitipanController.php)<br>- **View:** [`backend/resources/views/titipan/`](backend/resources/views/titipan/)<br>- **Router:** [`backend/routes/web.php`](backend/routes/web.php) |
| **Week 9** | **Laravel CRUD + Database & Eloquent ORM** | Migrasi multi-tabel relasional (`kategoris` `1:N` `titipans`), seeder data awal, relasi `hasMany` & `belongsTo`, serta dashboard CRUD + Auto-Split di web utama. | - [`backend/database/migrations/`](backend/database/migrations/)<br>- [`backend/database/seeders/DatabaseSeeder.php`](backend/database/seeders/DatabaseSeeder.php)<br>- [`src/components/OrmCrudManager.vue`](src/components/OrmCrudManager.vue) |
| **Week 10** | **Controller, Routing, Validation & RESTful API** | 6 method resource (`index`, `create`, `store`, `edit`, `update`, `destroy`), validasi berbahasa Indonesia (`old()` & `@error`), CORS, Vite Proxy, serta RESTful API (`200`, `201`, `404`, `422`). | - [`backend/app/Http/Controllers/Api/TitipanApiController.php`](backend/app/Http/Controllers/Api/TitipanApiController.php)<br>- [`backend/routes/api.php`](backend/routes/api.php)<br>- [`backend/config/cors.php`](backend/config/cors.php)<br>- [`vite.config.js`](vite.config.js) |
| **Week 11** | **JWT Authentication with Laravel** | Mengamankan API dengan `php-open-source-saver/jwt-auth`, `JWTSubject`, guard `api` (`jwt`), middleware `auth:api`, respon JSON `401 Unauthorized`, serta integrasi Login/Register/Logout & Bearer token di web utama. | - [`backend/app/Http/Controllers/Api/AuthController.php`](backend/app/Http/Controllers/Api/AuthController.php)<br>- [`backend/config/auth.php`](backend/config/auth.php) & [`backend/config/jwt.php`](backend/config/jwt.php)<br>- [`backend/bootstrap/app.php`](backend/bootstrap/app.php)<br>- [`src/services/api.js`](src/services/api.js)<br>- [`src/components/LoginPage.vue`](src/components/LoginPage.vue) & [`src/components/RegisterPage.vue`](src/components/RegisterPage.vue)<br>- [`src/App.vue`](src/App.vue) |
