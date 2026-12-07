# DOKUMENTASI PRAKTIKUM PEMROGRAMAN WEB 2
## LATIHAN 7 (INT-2): Panel Manajemen Admin CRUD & Autentikasi Pengguna (Laravel Sanctum)
**Studi Kasus:** Website Portofolio Mahasiswa (Manajemen Proyek, Keahlian, & Pesan Masuk)  
**Pengembang:** Revaliano Daffa Irawan  
**Branch Git:** `Lat-7_AdminCRUD`  

---

### 1. Deskripsi & Posisi Milestone
Pada **Latihan 7 (INT-2)**, sistem dilengkapi dengan **autentikasi berbasis token menggunakan Laravel Sanctum**, proteksi endpoint sensitif via middleware `auth:sanctum`, serta antarmuka **Login Admin** dan **Dashboard Admin CRUD** menggunakan Tailwind CSS dan Vanilla JS.

```text
FE-1 s/d FE-3 (Frontend Tailwind CSS) ✅
         ↓
BE-1a s/d BE-2b (Database, Eloquent, & RESTful API) ✅
         ↓
INT-1 (Integrasi Asynchronous Fetch API & DOM) ✅
         ↓
INT-2 (Panel Manajemen Admin CRUD & Autentikasi Sanctum) ← (LATIHAN INI)
         ↓
DEP-1 (Cloud Deployment & Hardening Produksi)
```

---

### 2. Komponen Backend (Sanctum Auth & Protected CRUD API)

1. **Seeder Akun Admin ([`database/seeders/AdminUserSeeder.php`](file:///c:/web%20porto%20laravel/database/seeders/AdminUserSeeder.php)):**
   - Email: `admin@portfolio.test`
   - Password: `password123`
   - Didaftarkan pada [`DatabaseSeeder.php`](file:///c:/web%20porto%20laravel/database/seeders/DatabaseSeeder.php).

2. **Controller Autentikasi ([`app/Http/Controllers/Api/AuthController.php`](file:///c:/web%20porto%20laravel/app/Http/Controllers/Api/AuthController.php)):**
   - `POST /api/login` &rarr; Validasi email/password, verifikasi `Hash::check()`, dan menerbitkan Personal Access Token (`Bearer`).
   - `GET /api/me` (`auth:sanctum`) &rarr; Memverifikasi token aktif di `localStorage` dan mengembalikan data admin.
   - `POST /api/logout` (`auth:sanctum`) &rarr; Mencabut (*revoke*) token aktif saat pengguna keluar.

3. **Endpoint CRUD Terproteksi ([`routes/api.php`](file:///c:/web%20porto%20laravel/routes/api.php)):**
   Seluruh operasi tulis dan data sensitif dikunci dengan middleware `auth:sanctum` (mengembalikan `401 Unauthorized` jika tanpa Bearer token yang sah):
   - **Proyek (`Api\ProjectController` + [`ProjectRequest`](file:///c:/web%20porto%20laravel/app/Http/Requests/ProjectRequest.php)):**
     - `POST /api/projects` (Tambah proyek + sinkronisasi pivot `skill_ids`)
     - `PUT / PATCH /api/projects/{id}` (Edit proyek + sinkronisasi pivot `skill_ids`)
     - `DELETE /api/projects/{id}` (Hapus proyek)
   - **Keahlian (`Api\SkillController` + [`SkillRequest`](file:///c:/web%20porto%20laravel/app/Http/Requests/SkillRequest.php)):**
     - `POST /api/skills` (Tambah keahlian)
     - `PUT / PATCH /api/skills/{id}` (Edit keahlian)
     - `DELETE /api/skills/{id}` (Hapus keahlian)
   - **Pesan Masuk (`Api\MessageController`):**
     - `GET /api/portfolio/messages` (Daftar pesan masuk)
     - `PATCH /api/portfolio/messages/{id}/read` (Tandai sudah dibaca)
     - `DELETE /api/portfolio/messages/{id}` (Hapus pesan)

---

### 3. Komponen Frontend Admin (Tailwind CSS + Vanilla JS)

1. **Halaman Login Admin (`/admin/login`):**
   - View: [`resources/views/admin/login.blade.php`](file:///c:/web%20porto%20laravel/resources/views/admin/login.blade.php)
   - Script: [`public/js/admin-auth.js`](file:///c:/web%20porto%20laravel/public/js/admin-auth.js)
   - Fitur: Validasi form inline `422`, penanganan error `401`, penyimpanan token ke `localStorage`, auto-redirect jika sudah memiliki sesi aktif, dan tombol bantu isi kredensial demo.

2. **Halaman Dashboard Admin (`/admin/dashboard`):**
   - View: [`resources/views/admin/dashboard.blade.php`](file:///c:/web%20porto%20laravel/resources/views/admin/dashboard.blade.php)
   - Script: [`public/js/admin-dashboard.js`](file:///c:/web%20porto%20laravel/public/js/admin-dashboard.js)
   - Fitur:
     - **Token Guard:** Memverifikasi token `localStorage` via `GET /api/me` sebelum menampilkan isi dashboard.
     - **Tab Kelola Proyek:** Tabel daftar proyek, badge teknologi (relasi Many-to-Many), modal Tambah/Edit Proyek dengan checkbox pilihan `skills`, auto-slug dari judul, dan validasi `422`.
     - **Tab Kelola Keahlian (Skills):** Tabel keahlian dengan modal Tambah/Edit Skill (`Frontend`, `Backend`, `Tools`, dll.).
     - **Tab Pesan Masuk:** Melihat daftar pesan dari form kontak publik, menandai sudah dibaca (`PATCH`), dan menghapus pesan.
     - **Modal Dialog Konfirmasi Hapus Aman:** Mencegah penghapusan data secara tidak sengaja dengan dialog konfirmasi terpusat.
     - **Logout Aman:** Mencabut token di server (`POST /api/logout`) dan membersihkan `localStorage`.

---

### 4. Cara Menjalankan & Menguji

1. Pastikan MySQL Laragon menyala dan jalankan migrasi + seeder (untuk membuat akun admin):
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
3. Buka browser ke `http://127.0.0.1:8000/admin/login` (atau klik tautan **Admin Panel** di footer portofolio):
   - Login dengan `admin@portfolio.test` dan password `password123`.
   - Uji tambah proyek baru, pilih beberapa skills, lalu cek di halaman utama (`http://127.0.0.1:8000/`) bahwa proyek baru langsung muncul secara dinamis!
   - Uji edit, hapus (dengan dialog konfirmasi), kelola keahlian, kelola pesan masuk, dan tombol Logout.
