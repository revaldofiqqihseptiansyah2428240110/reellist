<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id <= 0) {
    errorResponse('Login required');
}

switch ($method) {
    case 'GET':
        $dracin_id = isset($_GET['dracin_id']) ? (int)$_GET['dracin_id'] : 0;

        if ($dracin_id <= 0) {
            errorResponse('ID drama tidak valid');
        }

        try {
            // Ambil review user sendiri
            $stmt = $pdo->prepare("SELECT r.id, r.rating, r.comment, r.created_at, r.user_id, u.username 
                                   FROM reviews r 
                                   JOIN users u ON r.user_id = u.id 
                                   WHERE r.dracin_id = ? AND r.user_id = ?");
            $stmt->execute([$dracin_id, $user_id]);
            $myReview = $stmt->fetch(PDO::FETCH_ASSOC);

            // Ambil semua review (kecuali user sendiri)
            $stmt = $pdo->prepare("SELECT r.id, r.rating, r.comment, r.created_at, r.user_id, u.username 
                                   FROM reviews r 
                                   JOIN users u ON r.user_id = u.id 
                                   WHERE r.dracin_id = ? AND r.user_id != ?
                                   ORDER BY r.created_at DESC");
            $stmt->execute([$dracin_id, $user_id]);
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hitung statistik
            $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                                   FROM reviews WHERE dracin_id = ?");
            $stmt->execute([$dracin_id]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            successResponse([
                'my_review' => $myReview,
                'reviews' => $reviews,
                'stats' => [
                    'avg_rating' => $stats['avg_rating'] ? round($stats['avg_rating'], 1) : 0,
                    'total_reviews' => (int)$stats['total_reviews']
                ]
            ]);

        } catch (PDOException $e) {
            errorResponse('Gagal mengambil review: ' . $e->getMessage());
        }
        break;

    case 'POST':
        $dracin_id = isset($_POST['dracin_id']) ? (int)$_POST['dracin_id'] : 0;
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $review = isset($_POST['review']) ? trim($_POST['review']) : '';

        if ($dracin_id <= 0) {
            errorResponse('ID drama tidak valid');
        }

        if ($rating < 1 || $rating > 10) {
            errorResponse('Rating harus antara 1-10');
        }

        try {
            // Ambil username user
            $userStmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
            $userStmt->execute([$user_id]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);
            $username = $user['username'] ?? 'Unknown';

            // Cek apakah review sudah ada
            $checkStmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND dracin_id = ?");
            $checkStmt->execute([$user_id, $dracin_id]);
            $existingReview = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($existingReview) {
                // Update review yang sudah ada
                $updateStmt = $pdo->prepare("UPDATE reviews SET rating = ?, comment = ? WHERE user_id = ? AND dracin_id = ?");
                $updateStmt->execute([$rating, $review, $user_id, $dracin_id]);
            } else {
                // Insert review baru
                $insertStmt = $pdo->prepare("INSERT INTO reviews (user_id, dracin_id, username, rating, comment) VALUES (?, ?, ?, ?, ?)");
                $insertStmt->execute([$user_id, $dracin_id, $username, $rating, $review]);
            }

            // Return review yang baru disimpan
            $stmt = $pdo->prepare("SELECT r.id, r.rating, r.comment, r.created_at, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.user_id = ? AND r.dracin_id = ?");
            $stmt->execute([$user_id, $dracin_id]);
            $savedReview = $stmt->fetch(PDO::FETCH_ASSOC);

            successResponse(['message' => 'Review berhasil disimpan', 'review' => $savedReview]);

        } catch (PDOException $e) {
            errorResponse('Gagal menyimpan review: ' . $e->getMessage());
        }
        break;

    case 'DELETE':
        $dracin_id = isset($_GET['dracin_id']) ? (int)$_GET['dracin_id'] : 0;

        if ($dracin_id <= 0) {
            errorResponse('ID drama tidak valid');
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM reviews WHERE user_id = ? AND dracin_id = ?");
            $stmt->execute([$user_id, $dracin_id]);

            successResponse(['message' => 'Review dihapus']);

        } catch (PDOException $e) {
            errorResponse('Gagal menghapus review: ' . $e->getMessage());
        }
        break;

    default:
        errorResponse('Method tidak didukung');
}