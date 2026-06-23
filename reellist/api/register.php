<?php
/**
 * Reellist - API Register
 * Sesi 2: Autentikasi
 */

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Hanya terima POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

// Ambil data
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validasi
if (empty($username) || empty($password) || empty($confirmPassword)) {
    errorResponse('Semua field wajib diisi');
}

// Validasi username
$usernameCheck = validateUsername($username);
if ($usernameCheck !== true) {
    errorResponse($usernameCheck);
}

// Validasi password
$passwordCheck = validatePassword($password);
if ($passwordCheck !== true) {
    errorResponse($passwordCheck);
}

// Cek password match
if ($password !== $confirmPassword) {
    errorResponse('Password dan konfirmasi password tidak cocok');
}

// Cek username sudah ada?
$existing = dbFetchOne($pdo, "SELECT id FROM users WHERE username = ?", [$username]);
if ($existing) {
    errorResponse('Username sudah terdaftar');
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert user
$userId = dbInsert($pdo, 
    "INSERT INTO users (username, password) VALUES (?, ?)", 
    [$username, $hashedPassword]
);

if ($userId) {
    successResponse('Registrasi berhasil! Silakan login.');
} else {
    errorResponse('Registrasi gagal, silakan coba lagi');
}
