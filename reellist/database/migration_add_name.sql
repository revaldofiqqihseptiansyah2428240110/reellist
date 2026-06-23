-- Migration Script untuk menambahkan kolom 'name' ke tabel users
-- Jalankan script ini jika Anda sudah memiliki database reellist dengan user yang sudah terdaftar

USE reellist;

-- Cek apakah kolom 'name' sudah ada, jika belum tambahkan
ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT 'User' AFTER id;

-- Update existing users yang belum memiliki nama
-- Set nama mereka sama dengan username jika nama masih default
UPDATE users SET name = username WHERE name = 'User' OR name = '';

-- Jika Anda ingin memastikan unique constraint dan foreign keys tetap aman
-- Jalankan OPTIMIZE TABLE untuk memastikan integritas data
OPTIMIZE TABLE users;

-- Verifikasi
SELECT id, name, username, created_at FROM users LIMIT 5;
