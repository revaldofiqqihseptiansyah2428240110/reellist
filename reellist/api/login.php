<?php
/**
 * Reellist - API Login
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

// Validasi
if (empty($username) || empty($password)) {
    errorResponse('Username dan password wajib diisi');
}

// Cari user
$user = dbFetchOne($pdo, "SELECT id, username, password FROM users WHERE username = ?", [$username]);

if (!$user) {
    errorResponse('Username atau password salah');
}

// Verifikasi password
if (!password_verify($password, $user['password'])) {
    errorResponse('Username atau password salah');
}

// Set session
setUserSession($user['id'], $user['username']);

successResponse('Login berhasil!', [
    'user_id' => $user['id'],
    'username' => $user['username']
]);
