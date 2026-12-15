# Manga Library (Admin & User) - Laravel 12

Aplikasi **Manga Library** berbasis **PHP & Laravel 12** dengan sistem **multi-user** yang memisahkan perspektif **Admin** dan **User (Pengguna)** secara penuh menggunakan **Laravel Authentication Guard & Provider** terpisah.

- **Admin (`Auth::guard('web')`, tabel `admin`)**: Mengelola koleksi manga (tambah, edit, hapus, upload sampul), melihat dashboard statistik, serta mendaftarkan admin baru.
- **User (`Auth::guard('user')`, tabel `users`)**: Menjelajahi katalog manga, mencari berdasarkan judul/penulis, memfilter berdasarkan genre, melihat detail manga, serta menyimpan/menghapus manga favorit pribadi (`user_favorites`).

---

## Cara Menjalankan (XAMPP / Windows)

Prasyarat: **XAMPP** (PHP 8.2+ & MySQL/MariaDB aktif) dan **Composer**.

### 1. Menyiapkan Database di XAMPP
1. Buka **XAMPP Control Panel**, lalu jalankan **Apache** dan **MySQL**.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`):
   - **Jika database `manga_library` sudah ada**: biarkan seperti apa adanya (**jangan** dihapus atau diimpor ulang).
   - **Jika membuat dari nol**: buat/impor file `database/database.sql` ke MySQL.

### 2. Instalasi & Konfigurasi Laravel
Jalankan perintah berikut di terminal pada folder proyek:

```bash
composer install
copy .env.example .env          # Linux/Mac: cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di `.env` bila kredensial MySQL Anda berbeda dari bawaan XAMPP (`DB_DATABASE=manga_library`, `DB_USERNAME=root`, `DB_PASSWORD=`).

### 3. Jalankan Migrasi Tambahan (Additive)
Jalankan migrasi untuk menambahkan tabel `users` dan `user_favorites` tanpa mengubah tabel `admin` dan `manga` yang sudah ada:

```bash
php artisan migrate
```

Jika Anda baru mengimpor `database/database.sql` dari nol dan belum memiliki akun admin, buat akun admin awal (`admin` / `admin123`):

```bash
php artisan admin:setup
```

### 4. Jalankan Server Laravel
```bash
php artisan serve
```

> **Catatan Apache XAMPP (Opsional):** Jika ingin mengakses lewat Apache tanpa `php artisan serve`, arahkan `DocumentRoot` / VirtualHost ke folder `public/` proyek ini.

---

## URL Akses Halaman Admin & User

### Halaman User (Pengguna)
| Fitur | URL | Keterangan |
|---|---|---|
| Beranda User | `http://localhost:8000/user` | Hero section, pencarian, filter genre, daftar manga |
| Koleksi Manga | `http://localhost:8000/user/koleksi` | Katalog lengkap dengan pencarian, filter, pagination |
| Detail Manga | `http://localhost:8000/user/manga/{id}` | Sampul, info lengkap, deskripsi, tombol favorit |
| Favorit Saya | `http://localhost:8000/user/favorit` | Daftar manga favorit user (wajib login user) |
| Login User | `http://localhost:8000/user/login` | Form login khusus user |
| Registrasi User | `http://localhost:8000/user/register` | Form pendaftaran akun user baru |

### Halaman Admin
| Fitur | URL | Keterangan |
|---|---|---|
| Login Admin | `http://localhost:8000/login` | Akun awal (jika dari `admin:setup`): `admin` / `admin123` |
| Dashboard Admin | `http://localhost:8000/dashboard` | Statistik jumlah manga, admin, dan genre |
| Kelola Manga (CRUD) | `http://localhost:8000/manga` | Daftar, tambah, edit, hapus manga & sampul |
| Registrasi Admin | `http://localhost:8000/register` | Form pendaftaran admin baru |

---

## Panduan Penggunaan

### Penggunaan Fitur User
1. Buka `http://localhost:8000/user` untuk melihat koleksi manga yang tersedia.
2. Gunakan kolom pencarian untuk mencari berdasarkan **judul** atau **penulis**, serta dropdown/tombol **genre** untuk memfilter daftar manga.
3. Klik kartu atau tombol **Detail** untuk membaca informasi lengkap manga.
4. Untuk menggunakan fitur **Favorit**, klik **Register** (`/user/register`) untuk membuat akun baru (Nama Lengkap, Username unik, Password, Konfirmasi Password), lalu login di `/user/login`.
5. Setelah login, Anda akan diarahkan ke Beranda User dan dapat menambah atau menghapus manga dari daftar favorit (`/user/favorit`). Setiap user hanya dapat melihat dan mengelola daftar favorit miliknya sendiri.

### Penggunaan Fitur Admin
1. Buka `http://localhost:8000/login` dan masuk menggunakan akun admin.
2. Pada **Dashboard**, lihat ringkasan jumlah koleksi manga, jumlah akun admin, dan distribusi genre.
3. Pada menu **Koleksi Manga** (`/manga`), admin dapat menambah manga baru beserta sampul (JPG/PNG/WEBP, maks. 2 MB), mengedit data, dan menghapus manga.
4. Perubahan data manga oleh admin langsung tampil pada katalog user karena keduanya membaca tabel `manga` yang sama.

---

## Pemisahan Keamanan & Struktur Tambahan

- **Autentikasi Terpisah (`config/auth.php`)**:
  - Guard `web` (default) -> Provider `users` -> Model `App\Models\Admin` (tabel `admin`).
  - Guard `user` -> Provider `user_accounts` -> Model `App\Models\User` (tabel `users`).
  - Akun user tidak dapat login di `/login` maupun mengakses `/dashboard` dan CRUD `/manga/*`.
  - Pengunjung yang belum login sebagai user diarahkan ke `/user/login` saat mencoba membuka atau memakai fitur favorit.
- **Database Tambahan**:
  - `database/migrations/2026_01_01_000001_create_users_table.php`
  - `database/migrations/2026_01_01_000002_create_user_favorites_table.php` (dengan foreign key ke `users.id` dan `manga.id` bertipe `INT`, serta unique constraint `['user_id', 'manga_id']`).
- **Session & Cache**: Menggunakan driver `file` (`.env`) sehingga tidak memerlukan tabel tambahan di database.

---

## Pengujian Otomatis

Untuk menjalankan test suite PHPUnit (menggunakan SQLite `:memory:` sehingga database MySQL Anda tetap aman):

```bash
php artisan test
```
