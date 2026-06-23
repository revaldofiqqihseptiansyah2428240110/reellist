<?php
/**
 * Reellist - Register Page
 * Sesi 2: Autentikasi
 */

require_once 'includes/functions.php';

// Kalau sudah login, redirect ke dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validasi
    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $error = 'Semua field wajib diisi';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password dan konfirmasi password tidak cocok';
    } else {
        // Cek username sudah ada
        $existing = dbFetchOne($pdo, "SELECT id FROM users WHERE username = ?", [$username]);
        if ($existing) {
            $error = 'Username sudah terdaftar';
        } else {
            // Hash password dan insert
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $userId = dbInsert($pdo, 
                "INSERT INTO users (username, password) VALUES (?, ?)", 
                [$username, $hashedPassword]
            );

            if ($userId) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Registrasi gagal, silakan coba lagi';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Reellist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0A0E17; }
        .bg-dark { background-color: #0A0E17; }
        .bg-surface { background-color: #111827; }
        .bg-surface-light { background-color: #1E293B; }
        .text-primary { color: #F1F5F9; }
        .text-secondary { color: #94A3B8; }
        .btn-primary { background-color: #3B82F6; }
        .btn-primary:hover { background-color: #2563EB; }
    </style>
</head>
<body class="bg-dark min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-surface mb-4">
                <i class="fas fa-film text-3xl text-blue-500"></i>
            </div>
            <h1 class="text-3xl font-bold text-primary mb-2">Reellist</h1>
            <p class="text-secondary">Buat akun baru</p>
        </div>

        <!-- Register Card -->
        <div class="bg-surface rounded-2xl p-8 shadow-xl border border-gray-800">
            <h2 class="text-xl font-semibold text-primary mb-6 text-center">Daftar Akun</h2>

            <?php if ($error): ?>
            <div class="bg-red-900/30 border border-red-800 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo e($error); ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="bg-green-900/30 border border-green-800 text-green-400 px-4 py-3 rounded-lg mb-4 text-sm">
                <i class="fas fa-check-circle mr-2"></i><?php echo e($success); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-secondary mb-2">Username</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="username" required minlength="3" maxlength="50"
                            class="w-full pl-10 pr-4 py-3 bg-surface-light border border-gray-700 rounded-lg text-primary placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                            placeholder="Pilih username (3-50 karakter)">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Hanya huruf, angka, dan underscore</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-secondary mb-2">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="password" name="password" required minlength="6"
                            class="w-full pl-10 pr-4 py-3 bg-surface-light border border-gray-700 rounded-lg text-primary placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                            placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-secondary mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="password" name="confirm_password" required minlength="6"
                            class="w-full pl-10 pr-4 py-3 bg-surface-light border border-gray-700 rounded-lg text-primary placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full btn-primary text-white font-medium py-3 rounded-lg hover:shadow-lg hover:shadow-blue-500/25 transition duration-300">
                    <i class="fas fa-user-plus mr-2"></i>Daftar
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-secondary text-sm">
                    Sudah punya akun? 
                    <a href="index.php" class="text-primary hover:text-blue-300 font-medium transition">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
