# DOKUMENTASI PRAKTIKUM PEMROGRAMAN WEB 2
## LATIHAN 6 (INT-1): Integrasi Frontend & Backend Menggunakan Vanilla Asynchronous Fetch API
**Studi Kasus:** Website Portofolio Mahasiswa (Rendering Dinamis & Form Kontak Interaktif)  
**Pengembang:** Revaliano Daffa Irawan  
**Branch Git:** `Lat-6_FetchIntegrasi`  

---

### 1. Deskripsi & Posisi Milestone
Pada **Latihan 6 (INT-1)**, antarmuka frontend Tailwind CSS (`portfolio.blade.php`) diintegrasikan secara penuh dengan RESTful API backend Laravel (Latihan 5A & 5B) serta satu API publik eksternal (**GitHub REST API**) menggunakan **Vanilla Asynchronous JavaScript (`async/await` + `fetch()`)**.

```text
FE-1 s/d FE-3 (Frontend Tailwind CSS) ✅
         ↓
BE-1a s/d BE-2b (Database, Eloquent, & RESTful API) ✅
         ↓
INT-1 (Integrasi Asynchronous Fetch API & DOM) ← (LATIHAN INI)
         ↓
INT-2 (Panel Manajemen Admin CRUD & Autentikasi Sanctum)
```

---

### 2. Komponen yang Diimplementasikan

#### A. Modul Vanilla Asynchronous Fetch API ([`public/js/portfolio-api.js`](file:///c:/web%20porto%20laravel/public/js/portfolio-api.js))
1. **Rendering Dinamis & Template Literal:**
   - `loadProfile()` &rarr; Menarik `GET /api/profile` untuk menghidrasi headline, bio, dan informasi kontak.
   - `loadSkills()` &rarr; Menarik `GET /api/skills` untuk mengisi kartu keahlian beserta filter tab kategori (`Frontend`, `Backend`, `Tools`, `Semua`) di sisi klien tanpa reload.
   - `loadExperiences()` &rarr; Menarik `GET /api/experiences` untuk merender timeline pengalaman & pendidikan.
   - `loadCertificates()` &rarr; Menarik `GET /api/certificates` untuk merender kartu sertifikasi lengkap dengan tautan kredensial.
   - `loadProjects()` &rarr; Menarik `GET /api/projects` (lengkap dengan relasi pivot `skills`) untuk merender kartu proyek, filter kategori (`Semua`, `Web Development`, `UI/UX Design`, `AI & Sistem Cerdas`), dan membuka Modal Detail Proyek lengkap dengan link GitHub/Demo.
2. **State Management (Loading Skeleton, Empty State, Error Handling):**
   - Menampilkan *Loading Skeleton* (`animate-pulse`) sebelum respons API tiba.
   - Menampilkan *Empty State* yang informatif saat data kosong.
   - Menampilkan *Error State* dengan tombol **Coba Lagi** serta Toast Notifikasi apabila request gagal.
3. **Sanitasi DOM (Pencegahan XSS):**
   - Seluruh data string dan URL dari API disanitasi menggunakan fungsi `escapeHTML()` dan `sanitizeURL()` sebelum disisipkan ke Template Literal HTML.
4. **Integrasi API Publik Eksternal (GitHub REST API):**
   - `loadGithubProfile()` mengambil data nyata dari `https://api.github.com/users/Daffairawan` dan `https://api.github.com/users/Daffairawan/repos?sort=updated&per_page=3` untuk menampilkan avatar, jumlah repositori publik, followers, following, dan 3 repositori terbaru.
5. **Formulir Kontak Instan (`POST /api/portfolio/messages`):**
   - Mencegah *full-page reload* (`e.preventDefault()`).
   - Mengirim payload JSON (`sender_name`, `sender_email`, `subject`, `body`) dengan status loading spinner pada tombol kirim.
   - **Status `201 Created`:** Reset form, tampilkan banner sukses dan Toast Notification hijau.
   - **Status `422 Unprocessable Entity`:** Menampilkan pesan validasi server-side spesifik secara **inline** di bawah masing-masing field yang bermasalah disertai border merah.
   - **Status `429 Too Many Requests`:** Menampilkan Toast peringatan rate limiting.

#### B. Pembaruan Antarmuka ([`resources/views/portfolio.blade.php`](file:///c:/web%20porto%20laravel/resources/views/portfolio.blade.php))
- Menambahkan *Stats Counter Strip* dinamis (`#stat-projects`, `#stat-skills`, `#stat-certificates`, `#stat-repos`).
- Menambahkan container dinamis `#skills-container`, `#github-widget-container`, `#experiences-container`, `#certificates-container`, `#projects-container`.
- Memperbarui formulir kontak `#contact-form` dengan field `subject`, atribut `novalidate` (untuk memicu validasi `422` server-side secara langsung), dan wadah error inline `#error-*`.
- Menambahkan wadah Toast Notification global `#toast-container`.

---

### 3. Cara Menguji Hasil Integrasi
1. Pastikan MySQL Laragon menyala dan seeder sudah terisi (`php artisan migrate:fresh --seed`).
2. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000` di browser:
   - Periksa tab **Network (Fetch/XHR)** di DevTools: terlihat request ke `/api/profile`, `/api/skills`, `/api/experiences`, `/api/certificates`, `/api/projects`, dan `api.github.com`.
   - Uji filter tab pada **Skills** dan **Proyek**.
   - Uji **Form Kontak** dengan input kosong/pendek untuk melihat **validasi inline `422`**, lalu uji dengan data valid untuk melihat **Toast `201 Created`**.
