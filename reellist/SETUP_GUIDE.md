# 🚀 Panduan Setup Awal Reellist

## Langkah-Langkah Setup

### 1️⃣ Setup Database
Buka browser dan akses:
```
http://localhost/reellist/database/setup.php
```

Halaman ini akan:
- ✅ Memeriksa status tabel database
- ✅ Membuat tabel-tabel yang diperlukan (jika belum ada)
- ✅ Mengimpor data dummy

Klik tombol **"Setup Database"** dan tunggu hingga selesai.

---

### 2️⃣ Verifikasi Database (Optional)

Jika ingin verifikasi manual menggunakan phpMyAdmin atau MySQL CLI:

```sql
-- Buka MySQL CLI atau phpMyAdmin
-- Jalankan query berikut untuk melihat tabel yang ada

USE reellist;
SHOW TABLES;

-- Hasil yang diharapkan:
-- +--------------------+
-- | Tables_in_reellist |
-- +--------------------+
-- | dracins            |
-- | episode_tracker    |
-- | reviews            |
-- | users              |
-- | watchlist          |
-- +--------------------+
```

---

### 3️⃣ Buat Akun Pengguna (Registrasi)

Akses halaman registrasi:
```
http://localhost/reellist/register.php
```

Form yang perlu diisi:
- **Username**: Username unik (min 3 karakter, hanya huruf, angka, underscore)
- **Password**: Password (min 6 karakter)
- **Konfirmasi Password**: Ulangi password yang sama

Klik tombol **"Daftar"**

---

### 4️⃣ Login

Setelah registrasi berhasil, akses halaman login:
```
http://localhost/reellist/index.php
```

Masukkan:
- **Username**: Username yang baru saja Anda buat
- **Password**: Password Anda

Klik tombol **"Masuk"**

---

### 5️⃣ Akses Halaman Profil

Setelah login berhasil, Anda akan diarahkan ke dashboard. 

Untuk mengakses halaman profil:
1. Klik menu **"Profil"** di navbar atas
2. Atau akses langsung: `http://localhost/reellist/profile.php`

---

## Fitur-Fitur di Halaman Profil

### 📝 Edit Profil
Tab "Edit Profil" memungkinkan Anda mengubah username.

### 🔐 Ganti Password
Tab "Ganti Password" memungkinkan Anda mengubah password dengan verifikasi password lama.

### 📊 Statistik
Di sidebar kanan, Anda dapat melihat:
- Total Watchlist (dengan detail: Rencana, Sedang, Selesai)
- Total Review
- Total Episode Ditonton
- Informasi bergabung

---

## Troubleshooting

### ❌ "Table 'reellist.watchlist' doesn't exist"
**Solusi**: Database belum di-setup. Buka `http://localhost/reellist/database/setup.php` dan klik tombol "Setup Database".

### ❌ "CSRF token tidak valid"
**Solusi**: 
- Reload halaman dan coba lagi
- Pastikan cookies sudah enable di browser
- Jangan membuka halaman di multiple tabs secara bersamaan

### ❌ "Username atau password salah"
**Solusi**: 
- Pastikan username dan password benar (case-sensitive)
- Verifikasi username sudah ter-registrasi
- Reset password jika lupa (fitur belum ada, hubungi admin)

### ❌ "Username sudah digunakan oleh user lain"
**Solusi**: Gunakan username yang berbeda di form edit profil.

---

## URL Penting

| Halaman | URL |
|---------|-----|
| Setup Database | `/database/setup.php` |
| Login | `/index.php` |
| Register | `/register.php` |
| Dashboard | `/dashboard.php` |
| Profil | `/profile.php` |
| Watchlist | `/watchlist.php` |

---

## Struktur Database

### Tabel: users
```sql
id (INT) - Primary Key
username (VARCHAR 50) - Unique
password (VARCHAR 255) - Hashed
created_at (TIMESTAMP)
```

### Tabel: watchlist
```sql
id (INT) - Primary Key
user_id (INT) - Foreign Key
dracin_id (INT) - Foreign Key
status (TINYINT) - 0=Rencana, 1=Sedang, 2=Selesai
current_episode (INT)
user_rating (DECIMAL)
added_at (TIMESTAMP)
```

### Tabel: reviews
```sql
id (INT) - Primary Key
user_id (INT) - Foreign Key
dracin_id (INT) - Foreign Key
rating (TINYINT) - 1-5
comment (TEXT)
created_at (TIMESTAMP)
```

### Tabel: episode_tracker
```sql
id (INT) - Primary Key
user_id (INT) - Foreign Key
dracin_id (INT) - Foreign Key
episode_number (INT)
is_watched (TINYINT)
watched_at (TIMESTAMP)
```

### Tabel: dracins
```sql
id (INT) - Primary Key
title (VARCHAR 200)
original_title (VARCHAR 200)
poster_url (VARCHAR 500)
synopsis (TEXT)
genre (VARCHAR 200)
year (INT)
rating (DECIMAL)
total_episodes (INT)
cast (TEXT)
director (VARCHAR 200)
status (VARCHAR 50)
created_at (TIMESTAMP)
```

---

## Support

Jika ada masalah atau pertanyaan:
1. Baca dokumentasi di `PROFILE_FEATURE.md`
2. Periksa error log di browser console (F12)
3. Hubungi tim development

---

**Last Updated**: 2024-01-15
**Version**: 1.0
