<?php
/**
 * Reellist - User Profile API
 * Endpoint untuk mengelola profil pengguna:
 * - GET: Mendapatkan data profil dan statistik pengguna
 * - POST: Update profil (nama, username)
 * - POST?action=change_password: Ganti password
 */

require_once '../includes/auth_check.php';
require_once '../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$userId = $currentUserId;
$action = $_GET['action'] ?? null;

// ============================================
// GET - Ambil data profil dan statistik user
// ============================================
if ($method === 'GET') {
    try {
        // Ambil data user
        $user = dbFetchOne($pdo, "SELECT id, username, created_at FROM users WHERE id = ?", [$userId]);
        
        if (!$user) {
            errorResponse('User tidak ditemukan', 404);
        }

        // Ambil statistik watchlist (with error handling jika tabel belum ada)
        try {
            $watchlistStats = dbFetchOne($pdo, "
                SELECT 
                    COUNT(*) as total_watchlist,
                    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as rencana,
                    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as sedang,
                    SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as selesai
                FROM watchlist WHERE user_id = ?
            ", [$userId]);
        } catch (Exception $e) {
            $watchlistStats = [
                'total_watchlist' => 0,
                'rencana' => 0,
                'sedang' => 0,
                'selesai' => 0
            ];
        }

        // Ambil total review
        try {
            $reviewStats = dbFetchOne($pdo, "
                SELECT COUNT(*) as total_reviews FROM reviews WHERE user_id = ?
            ", [$userId]);
        } catch (Exception $e) {
            $reviewStats = ['total_reviews' => 0];
        }

        // Ambil total episode ditonton
        try {
            $episodeStats = dbFetchOne($pdo, "
                SELECT COUNT(*) as total_episodes_watched FROM episode_tracker 
                WHERE user_id = ? AND is_watched = 1
            ", [$userId]);
        } catch (Exception $e) {
            $episodeStats = ['total_episodes_watched' => 0];
        }

        $data = [
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'created_at' => $user['created_at']
            ],
            'statistics' => [
                'total_watchlist' => (int)$watchlistStats['total_watchlist'],
                'watchlist_detail' => [
                    'rencana' => (int)$watchlistStats['rencana'] ?? 0,
                    'sedang' => (int)$watchlistStats['sedang'] ?? 0,
                    'selesai' => (int)$watchlistStats['selesai'] ?? 0
                ],
                'total_reviews' => (int)$reviewStats['total_reviews'],
                'total_episodes_watched' => (int)$episodeStats['total_episodes_watched']
            ]
        ];

        successResponse('Data profil berhasil diambil', $data);

    } catch (Exception $e) {
        error_log("Profile GET Error: " . $e->getMessage());
        errorResponse('Terjadi kesalahan saat mengambil data profil', 500);
    }
}

// ============================================
// POST - Update profil atau ganti password
// ============================================
if ($method === 'POST') {
    // Validasi CSRF token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($csrfToken)) {
        errorResponse('CSRF token tidak valid', 403);
    }

    // Update profil (nama, username)
    if ($action !== 'change_password') {
        try {
            $username = trim($_POST['username'] ?? '');

            if (empty($username)) {
                errorResponse('Username tidak boleh kosong');
            }

            $usernameValidation = validateUsername($username);
            if ($usernameValidation !== true) {
                errorResponse($usernameValidation);
            }

            // Cek apakah username baru sudah digunakan user lain
            $existingUser = dbFetchOne($pdo, 
                "SELECT id FROM users WHERE username = ? AND id != ?", 
                [$username, $userId]
            );
            
            if ($existingUser) {
                errorResponse('Username sudah digunakan oleh user lain');
            }

            // Update profil
            dbQuery($pdo, 
                "UPDATE users SET username = ? WHERE id = ?",
                [$username, $userId]
            );

            // Update session
            $_SESSION['username'] = $username;

            successResponse('Profil berhasil diperbarui', [
                'username' => $username
            ]);

        } catch (Exception $e) {
            error_log("Profile Update Error: " . $e->getMessage());
            errorResponse('Terjadi kesalahan saat mengupdate profil', 500);
        }
    }

    // Ganti password
    if ($action === 'change_password') {
        try {
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Validasi input
            if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
                errorResponse('Semua field password wajib diisi');
            }

            // Cek password baru dan konfirmasi sesuai
            if ($newPassword !== $confirmPassword) {
                errorResponse('Password baru dan konfirmasi tidak sesuai');
            }

            // Validasi panjang password baru
            $passwordValidation = validatePassword($newPassword);
            if ($passwordValidation !== true) {
                errorResponse($passwordValidation);
            }

            // Ambil password user saat ini
            $user = dbFetchOne($pdo, "SELECT password FROM users WHERE id = ?", [$userId]);
            
            if (!$user) {
                errorResponse('User tidak ditemukan', 404);
            }

            // Verifikasi password lama
            if (!password_verify($oldPassword, $user['password'])) {
                errorResponse('Password lama tidak sesuai');
            }

            // Hash password baru
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update password di database
            dbQuery($pdo, 
                "UPDATE users SET password = ? WHERE id = ?",
                [$hashedPassword, $userId]
            );

            successResponse('Password berhasil diubah');

        } catch (Exception $e) {
            error_log("Change Password Error: " . $e->getMessage());
            errorResponse('Terjadi kesalahan saat mengganti password', 500);
        }
    }
}

// ============================================
// Method tidak didukung
// ============================================
errorResponse('Method tidak didukung', 405);
?>
