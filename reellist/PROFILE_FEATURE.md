# 📝 Dokumentasi Halaman Profil Pengguna - Reellist

## Daftar Isi
1. [Overview](#overview)
2. [Fitur-Fitur](#fitur-fitur)
3. [Struktur Database](#struktur-database)
4. [API Endpoints](#api-endpoints)
5. [Implementasi](#implementasi)
6. [Cara Penggunaan](#cara-penggunaan)
7. [Setup Awal](#setup-awal)

---

## Overview

Halaman profil pengguna adalah fitur lengkap untuk mengelola informasi akun pengguna, termasuk:
- **Edit Profil**: Mengubah nama dan username
- **Ganti Password**: Mengubah password dengan verifikasi password lama
- **Statistik Pengguna**: Menampilkan total watchlist, review, dan episode yang ditonton

---

## Fitur-Fitur

### 1. Edit Profil (Edit Nama & Username)
- ✅ Ubah nama lengkap
- ✅ Ubah username (dengan validasi unik)
- ✅ Validasi panjang dan format
- ✅ Notifikasi real-time (sukses/error)

### 2. Ganti Password
- ✅ Verifikasi password lama
- ✅ Input password baru + konfirmasi
- ✅ Validasi panjang password (min. 6 karakter)
- ✅ Toggle show/hide password
- ✅ Keamanan dengan bcrypt hashing

### 3. Statistik Pengguna
- ✅ **Total Watchlist**: Jumlah drama yang ditambahkan
  - Rencana Nonton
  - Sedang Nonton
  - Selesai Nonton
- ✅ **Total Review**: Jumlah review yang dibuat
- ✅ **Episode Ditonton**: Jumlah episode yang ditandai sebagai sudah ditonton
- ✅ **Informasi Akun**: Tanggal bergabung & ID pengguna

---

## Struktur Database

### Tabel: `users`
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL DEFAULT 'User',        -- FIELD BARU
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Catatan**: Kolom `name` sudah ditambahkan ke schema. Untuk database yang sudah ada, jalankan migration script.

---

## API Endpoints

### 1. GET /api/profile.php
**Deskripsi**: Mengambil data profil dan statistik pengguna

**Request**:
```http
GET /api/profile.php HTTP/1.1
```

**Response (Success - 200)**:
```json
{
  "success": true,
  "message": "Data profil berhasil diambil",
  "data": {
    "user": {
      "id": 1,
      "name": "Ahmad Pratama",
      "username": "ahmadpratama",
      "created_at": "2024-01-15T10:30:00"
    },
    "statistics": {
      "total_watchlist": 15,
      "watchlist_detail": {
        "rencana": 5,
        "sedang": 7,
        "selesai": 3
      },
      "total_reviews": 8,
      "total_episodes_watched": 145
    }
  }
}
```

---

### 2. POST /api/profile.php
**Deskripsi**: Update profil pengguna (nama & username)

**Request**:
```http
POST /api/profile.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded

name=Ahmad+Pratama&username=ahmad_pratama&csrf_token=token_here
```

**Response (Success - 200)**:
```json
{
  "success": true,
  "message": "Profil berhasil diperbarui",
  "data": {
    "name": "Ahmad Pratama",
    "username": "ahmad_pratama"
  }
}
```

**Response (Error - 400)**:
```json
{
  "success": false,
  "message": "Username sudah digunakan oleh user lain"
}
```

---

### 3. POST /api/profile.php?action=change_password
**Deskripsi**: Mengubah password pengguna

**Request**:
```http
POST /api/profile.php?action=change_password HTTP/1.1
Content-Type: application/x-www-form-urlencoded

old_password=password123&new_password=newpass456&confirm_password=newpass456&csrf_token=token_here
```

**Response (Success - 200)**:
```json
{
  "success": true,
  "message": "Password berhasil diubah"
}
```

**Response (Error - 400)**:
```json
{
  "success": false,
  "message": "Password lama tidak sesuai"
}
```

---

## Implementasi

### File-File yang Dibuat/Diupdate:

1. **profile.php** (Root Directory)
   - Halaman profil pengguna
   - Tab: Edit Profil & Ganti Password
   - Menampilkan statistik user
   - Location: `/profile.php`

2. **api/profile.php** (API Endpoint)
   - GET: Ambil profil + statistik
   - POST: Update profil
   - POST?action=change_password: Ganti password
   - Location: `/api/profile.php`

3. **database/reellist.sql** (UPDATED)
   - Tambah kolom `name` ke tabel users
   - Location: `/database/reellist.sql`

4. **database/migration_add_name.sql** (NEW)
   - Migration SQL untuk database yang sudah ada
   - Location: `/database/migration_add_name.sql`

5. **database/migrate.php** (NEW)
   - PHP migration script
   - Location: `/database/migrate.php`

6. **includes/functions.php** (UPDATED)
   - Tambah fungsi `validateName()`
   - Location: `/includes/functions.php`

7. **api/login.php** (UPDATED)
   - Fetch field `name` dari database
   - Return `name` di response
   - Location: `/api/login.php`

8. **api/register.php** (UPDATED)
   - Tambah input field `name` (opsional)
   - Insert `name` saat registrasi
   - Location: `/api/register.php`

9. **register.php** (UPDATED)
   - Tambah input field "Nama Lengkap" di form
   - Location: `/register.php`

---

## Cara Penggunaan

### Untuk Pengguna

#### 1. Akses Halaman Profil
- Login ke aplikasi
- Klik menu "Profil" di navbar atas
- Atau akses langsung: `http://localhost/reellist/profile.php`

#### 2. Edit Profil
1. Buka tab "Edit Profil"
2. Ubah "Nama Lengkap" dan/atau "Username"
3. Klik tombol "Simpan Perubahan"
4. Tunggu notifikasi sukses

#### 3. Ganti Password
1. Buka tab "Ganti Password"
2. Masukkan password lama Anda
3. Masukkan password baru (min. 6 karakter)
4. Konfirmasi password baru
5. Klik tombol "Ubah Password"
6. Aplikasi akan me-reload halaman setelah sukses

#### 4. Lihat Statistik
- Statistik ditampilkan di sidebar sebelah kanan
- Menampilkan:
  - Total Watchlist & detail status
  - Total Review yang dibuat
  - Total Episode yang sudah ditonton

---

## Setup Awal

### Langkah 1: Update Database Schema

**Opsi A: Jika Database Baru**
- Schema sudah mencakup kolom `name`
- Tidak perlu migration

**Opsi B: Jika Database Sudah Ada (dengan user lama)**

Jalankan salah satu:

**Cara 1: Menggunakan Migration Script PHP**
```bash
# Dari browser:
http://localhost/reellist/database/migrate.php

# Atau dari terminal:
php database/migrate.php
```

**Cara 2: Manual SQL Query**
```sql
-- Buka phpMyAdmin atau MySQL CLI
-- Jalankan script ini:

USE reellist;
ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT 'User' AFTER id;
UPDATE users SET name = username WHERE name = 'User' OR name = '';
OPTIMIZE TABLE users;
```

### Langkah 2: Cek Database
```sql
SELECT id, name, username, created_at FROM users LIMIT 5;
```

### Langkah 3: Test Fitur
1. Login dengan akun lama atau buat akun baru
2. Akses halaman profil
3. Test edit profil
4. Test ganti password
5. Verifikasi statistik tampil dengan benar

---

## Validasi & Error Handling

### Validasi Nama
- Min. 1 karakter
- Max. 100 karakter
- Tidak boleh kosong

### Validasi Username
- Min. 3 karakter
- Max. 50 karakter
- Hanya huruf, angka, dan underscore (a-zA-Z0-9_)
- Harus unik (tidak boleh sama dengan user lain)

### Validasi Password
- Min. 6 karakter
- Password baru dan konfirmasi harus sama
- Password lama harus benar

### Security Features
- ✅ CSRF Token Protection
- ✅ Password Hashing (bcrypt)
- ✅ Session-based Authentication
- ✅ XSS Prevention (output sanitization)
- ✅ SQL Injection Prevention (prepared statements)

---

## Troubleshooting

### Masalah: Kolom 'name' tidak ditemukan
**Solusi**: Jalankan migration script
```bash
php database/migrate.php
```

### Masalah: CSRF token tidak valid
**Solusi**: Pastikan Anda tidak menutup tab/browser. CSRF token di-generate per session.

### Masalah: Password change tidak berhasil
**Solusi**: Pastikan password lama benar. Cek apakah password baru dan konfirmasi sama.

### Masalah: Username sudah digunakan
**Solusi**: Gunakan username lain yang belum terdaftar. Cek dengan membuka profil user lain.

---

## Future Enhancements

Fitur yang bisa ditambahkan di masa depan:
- [ ] Avatar/Foto Profil
- [ ] Profil Publik (lihat profil user lain)
- [ ] Email Verification
- [ ] Two-Factor Authentication (2FA)
- [ ] Change Email
- [ ] Download User Data
- [ ] Delete Account
- [ ] Activity Log
- [ ] Preferences/Pengaturan Tampilan

---

## Kontak & Support

Jika ada pertanyaan atau masalah, silakan hubungi tim development.

---

**Last Updated**: 2024-01-15
**Version**: 1.0
