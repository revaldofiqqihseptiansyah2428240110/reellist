# Reellist - Platform Streaming Drama China

## 📌 Setup Awal yang Diperlukan

**PENTING**: Sebelum menggunakan aplikasi, Anda harus menjalankan setup database terlebih dahulu.

### 🚀 Langkah 1: Setup Database

Buka browser dan akses:
```
http://localhost/reellist/database/setup.php
```

Klik tombol **"Setup Database"** dan tunggu hingga selesai.

---

### 📝 Langkah 2: Daftar Akun

Setelah setup selesai, akses halaman registrasi:
```
http://localhost/reellist/register.php
```

Isi form dan klik **"Daftar"**

---

### 🔑 Langkah 3: Login

Akses halaman login:
```
http://localhost/reellist/index.php
```

Masukkan username dan password Anda

---

### 👤 Langkah 4: Akses Profil

Setelah login, klik menu **"Profil"** di navbar atau akses:
```
http://localhost/reellist/profile.php
```

---

## 📊 Fitur Halaman Profil

### ✏️ Edit Profil
Ubah username Anda

### 🔐 Ganti Password
Ubah password dengan verifikasi password lama

### 📈 Statistik Pengguna
Lihat data statistik:
- **Total Watchlist** - Drama yang ditambahkan (Rencana, Sedang, Selesai)
- **Total Review** - Review yang dibuat
- **Episode Ditonton** - Episode yang sudah ditonton

---

## 📚 Dokumentasi Lengkap

Untuk panduan setup dan troubleshooting yang lengkap:
```
Buka file: SETUP_GUIDE.md
```

Untuk dokumentasi fitur profil:
```
Buka file: PROFILE_FEATURE.md
```

---

## 🛠️ Troubleshooting

### Masalah: "Table 'reellist.watchlist' doesn't exist"
**Solusi**: Jalankan setup database di `http://localhost/reellist/database/setup.php`

### Masalah: Database connection error
**Solusi**: Pastikan MySQL sudah running dan XAMPP dijalankan dengan benar

### Masalah: CSRF token invalid
**Solusi**: Reload halaman dan coba lagi

---

## 📂 Struktur File Penting

```
reellist/
├── index.php              # Login page
├── register.php           # Register page
├── profile.php            # User profile page
├── dashboard.php          # Dashboard
├── watchlist.php          # User watchlist
├── api/
│   ├── profile.php        # Profile API endpoints
│   ├── login.php          # Login API
│   ├── register.php       # Register API
│   └── ...
├── includes/
│   ├── auth_check.php     # Authentication check
│   ├── db.php             # Database connection
│   └── functions.php      # Helper functions
├── database/
│   ├── setup.php          # Database setup page
│   ├── reellist.sql       # SQL schema
│   └── ...
├── SETUP_GUIDE.md         # Setup guide
└── PROFILE_FEATURE.md     # Profile feature docs
```

---

## 🔒 Security Features

- ✅ CSRF Token Protection
- ✅ Password Hashing (Bcrypt)
- ✅ Session-based Authentication
- ✅ XSS Prevention
- ✅ SQL Injection Prevention

---

## 📞 Support

Jika ada pertanyaan atau masalah:
1. Baca SETUP_GUIDE.md
2. Baca PROFILE_FEATURE.md
3. Periksa browser console (F12)

---

**Version**: 1.0  
**Last Updated**: 2024-01-15
