# PRODUCT REQUIREMENT DOCUMENT (PRD)
## SISTEM INFORMASI E-LEARNING (BACKEND DEVELOPMENT)

---

## 1. DAFTAR TEKNOLOGI (TECH STACK)
Untuk memastikan sistem yang dibangun scalable, aman, dan mudah dirawat, backend e-learning ini menggunakan:
*   **Framework:** Laravel 12
*   **Autentikasi:** Laravel Sanctum (Token-based Auth)
*   **Database:** MySQL
*   **Arsitektur API:** RESTful API & API Resource
*   **Pola Desain:** Repository Pattern (Memisahkan query database dari logika bisnis)
*   **Validasi:** Form Request Validation
*   **Dokumentasi:** Swagger/OpenAPI
*   **Pengujian:** PHPUnit (Automated Testing)

---

## 2. SPRINT 1 — AUTENTIKASI DAN ROLE

### 2.1 Ringkasan Fitur
Membangun fondasi keamanan sistem berupa manajemen pengguna, proses login/logout berbasis token, serta pembatasan hak akses berdasarkan peran pengguna (Admin, Guru, Siswa).

### 2.2 Matriks Hak Akses (Role Matrix)
| Role | Deskripsi Singkat | Ruang Lingkup Akses |
| :--- | :--- | :--- |
| **admin** | Pengelola utama sistem | Mengelola seluruh data user, master data, dan konfigurasi sistem. |
| **guru** | Pengajar / Fasilitator | Mengelola materi pembelajaran, tugas, ujian, dan memberikan nilai. |
| **siswa** | Peserta didik | Mengakses materi, mengunduh modul, mengerjakan tugas/ujian, melihat nilai. |

---

## 3. RINCIAN TASK & KRITERIA PENERIMAAN (ACCEPTANCE CRITERIA)

### Task 1: Membuat Migration Tabel Users & Menambahkan Field Role
*   **Deskripsi:** Memodifikasi atau membuat migration bawaan Laravel untuk tabel `users` agar mendukung pengelompokan hak akses.
*   **Spesifikasi Teknis:** 
    *   Menambahkan kolom `role` menggunakan tipe data `ENUM('admin', 'guru', 'siswa')`.
    *   Set default value jika diperlukan, atau buat kolom ini *required (NOT NULL)*.
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Database dapat dimigrasi (`php artisan migrate`) tanpa error.
    *   [ ] Kolom `role` hanya menerima input string yang valid sesuai opsi ENUM.

### Task 2: Membuat Middleware Role
*   **Deskripsi:** Membuat lapisan keamanan (*custom middleware*) untuk menyaring request HTTP ke route tertentu berdasarkan role user yang sedang login.
*   **Spesifikasi Teknis:**
    *   Mengamankan route dengan mencocokkan `auth()->user()->role` dengan parameter middleware.
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Jika user mencoba mengakses route yang tidak sesuai dengan role-nya, sistem mengembalikan respons `HTTP 403 Forbidden` dengan JSON: `{"message": "Unauthorized role."}`.

### Task 3: Membuat Seeder Akun Default
*   **Deskripsi:** Membuat database seeder untuk menyediakan data user siap pakai untuk kebutuhan testing awal oleh tim front-end/QA.
*   **Spesifikasi Teknis:**
    *   Membuat file `UserSeeder` menggunakan class `Hash` untuk enkripsi password.
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Saat perintah `php artisan db:seed` dijalankan, minimal terbentuk 3 user tiruan (1 admin, 1 guru, 1 siswa) dengan password yang sudah terenkripsi aman (Bcrypt).

### Task 4: Implementasi Laravel Sanctum
*   **Deskripsi:** Mengintegrasikan Laravel Sanctum untuk menangani pengeluaran dan validasi API Token (Bearer Token).
*   **Spesifikasi Teknis:**
    *   Menambahkan trait `HasApiTokens` pada Model `User`.
    *   Membuat endpoint `/api/login` (publik) dan `/api/logout` (terproteksi).
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Request login yang sukses menghasilkan JSON response berisi `token` string valid.
    *   [ ] Route terproteksi wajib menyertakan `Authorization: Bearer <token>` pada header, jika tidak ada/tidak valid mengembalikan `HTTP 401 Unauthorized`.

### Task 5: Membuat Form Request Validation
*   **Deskripsi:** Memisahkan logika validasi input user dari Controller utama menggunakan Form Request class demi efisiensi kode (*Clean Code*).
*   **Spesifikasi Teknis:**
    *   Membuat `LoginRequest` untuk validasi format login.
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Input wajib divalidasi (misal: `email` harus format email, `password` wajib diisi).
    *   [ ] Jika validasi gagal, API otomatis mengembalikan status `HTTP 422 Unprocessable Entity` beserta detail error dalam format JSON yang seragam.

### Task 6: Membuat API Resource
*   **Deskripsi:** Memformat data keluaran JSON dari Model/Repository sebelum dikirim ke pengguna.
*   **Spesifikasi Teknis:**
    *   Membuat `UserResource` untuk menyaring properti objek user.
*   **Kriteria Penerimaan (AoC):**
    *   [ ] Data sensitif seperti `password` atau `remember_token` **tidak boleh** bocor ke dalam response JSON.
    *   [ ] Format response JSON terstruktur konsisten (misal: bungkus dalam key `data: {...}`).

---

## 4. STANDARDISASI & DEFINITION OF DONE (DoD)
Sebuah task pada Sprint 1 dinyatakan **Selesai (Done)** jika memenuhi standar efisiensi berikut:
1.  **Repository Pattern:** Seluruh logika query database diletakkan di dalam layer *Repository*, Controller hanya bertugas memanggil repository dan mengembalikan resource.
2.  **Automated Unit Testing:** Dibuat pengujian unit menggunakan **PHPUnit** untuk memastikan skenario positif (login sukses) dan skenario negatif (wrong password, salah role) lolos pengujian.
3.  **Dokumentasi API:** Endpoint baru telah didaftarkan ke dalam anotasinya/skema **Swagger (OpenAPI)** sehingga front-end developer bisa membaca dokumentasi struktur request dan responsenya dengan jelas.
