<?php
/**
 * Reellist - Helper Functions
 * Sesi 1: Persiapan & Database
 */

require_once __DIR__ . '/db.php';

// ============================================
// SESSION MANAGEMENT
// ============================================

/**
 * Start session jika belum dimulai
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getUserId() {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current username
 */
function getUsername() {
    startSession();
    return $_SESSION['username'] ?? null;
}

/**
 * Set user session setelah login
 */
function setUserSession($userId, $username) {
    startSession();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
}

/**
 * Clear session (logout)
 */
function clearSession() {
    startSession();
    $_SESSION = [];
    session_destroy();
}

// ============================================
// SECURITY
// ============================================

/**
 * Sanitize output untuk mencegah XSS
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    startSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get CSRF token input field
 */
function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

// ============================================
// RESPONSE HELPERS
// ============================================

/**
 * Return JSON response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Return success response
 */
function successResponse($message, $data = null) {
    $response = ['success' => true, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    jsonResponse($response);
}

/**
 * Return error response
 */
function errorResponse($message, $statusCode = 400) {
    jsonResponse(['success' => false, 'message' => $message], $statusCode);
}

// ============================================
// VALIDATION HELPERS
// ============================================

/**
 * Validate username (3-50 karakter, alphanumeric + underscore)
 */
function validateUsername($username) {
    if (empty($username)) return "Username tidak boleh kosong";
    if (strlen($username) < 3) return "Username minimal 3 karakter";
    if (strlen($username) > 50) return "Username maksimal 50 karakter";
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) return "Username hanya boleh huruf, angka, dan underscore";
    return true;
}

/**
 * Validate password (minimal 6 karakter)
 */
function validatePassword($password) {
    if (empty($password)) return "Password tidak boleh kosong";
    if (strlen($password) < 6) return "Password minimal 6 karakter";
    return true;
}

/**
 * Validate rating (1-5)
 */
function validateRating($rating) {
    if (!is_numeric($rating)) return "Rating harus berupa angka";
    $rating = (int)$rating;
    if ($rating < 1 || $rating > 5) return "Rating harus antara 1-5";
    return true;
}

/**
 * Validate name (1-100 karakter)
 */
function validateName($name) {
    if (empty($name)) return "Nama tidak boleh kosong";
    if (strlen($name) < 1) return "Nama minimal 1 karakter";
    if (strlen($name) > 100) return "Nama maksimal 100 karakter";
    return true;
}

// ============================================
// FORMAT HELPERS
// ============================================

/**
 * Format tanggal Indonesia
 */
function formatDate($dateString, $format = 'd M Y') {
    if (empty($dateString)) return '-';
    return date($format, strtotime($dateString));
}

/**
 * Format rating dengan bintang
 */
function formatRating($rating) {
    $rating = (float)$rating;
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;

    $html = '';
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<i class="fas fa-star text-yellow-400"></i>';
    }
    if ($halfStar) {
        $html .= '<i class="fas fa-star-half-alt text-yellow-400"></i>';
    }
    for ($i = 0; $i < $emptyStars; $i++) {
        $html .= '<i class="far fa-star text-gray-600"></i>';
    }
    return $html;
}

/**
 * Format watchlist status
 */
function formatWatchlistStatus($status) {
    $statuses = [
        0 => ['label' => 'Rencana Nonton', 'class' => 'bg-gray-700 text-gray-300'],
        1 => ['label' => 'Sedang Nonton', 'class' => 'bg-blue-900/50 text-primary'],
        2 => ['label' => 'Selesai', 'class' => 'bg-green-900/50 text-green-400']
    ];
    return $statuses[$status] ?? $statuses[0];
}

/**
 * Truncate text
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// ============================================
// WATCHLIST HELPERS
// ============================================

/**
 * Get watchlist statistics for a user
 */
function getWatchlistStats($pdo, $userId) {
    $sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as rencana,
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as sedang,
        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as selesai
    FROM watchlist WHERE user_id = ?";
    return dbFetchOne($pdo, $sql, [$userId]);
}

/**
 * Check if drama is in user's watchlist
 */
function isInWatchlist($pdo, $userId, $dracinId) {
    $result = dbFetchOne($pdo, 
        "SELECT id, status, current_episode, user_rating FROM watchlist WHERE user_id = ? AND dracin_id = ?", 
        [$userId, $dracinId]
    );
    return $result ?: null;
}

/**
 * Get watched episodes count for a drama
 */
function getWatchedEpisodesCount($pdo, $userId, $dracinId) {
    $result = dbFetchOne($pdo, 
        "SELECT COUNT(*) as count FROM episode_tracker WHERE user_id = ? AND dracin_id = ? AND is_watched = 1", 
        [$userId, $dracinId]
    );
    return $result['count'] ?? 0;
}

// ============================================
// DRAMA HELPERS
// ============================================

/**
 * Get popular dramas (top 5 by rating)
 */
function getPopularDracins($pdo, $limit = 5) {
    return dbFetchAll($pdo, 
        "SELECT * FROM dracins ORDER BY rating DESC LIMIT ?", 
        [$limit]
    );
}

/**
 * Get latest dramas (top 5 by year)
 */
function getLatestDracins($pdo, $limit = 5) {
    return dbFetchAll($pdo, 
        "SELECT * FROM dracins ORDER BY year DESC, rating DESC LIMIT ?", 
        [$limit]
    );
}

/**
 * Get all dramas with optional filters
 */
function getAllDracins($pdo, $filters = []) {
    $sql = "SELECT * FROM dracins WHERE 1=1";
    $params = [];

    if (!empty($filters['genre'])) {
        $sql .= " AND genre LIKE ?";
        $params[] = "%{$filters['genre']}%";
    }
    if (!empty($filters['year'])) {
        $sql .= " AND year = ?";
        $params[] = (int)$filters['year'];
    }
    if (!empty($filters['min_rating'])) {
        $sql .= " AND rating >= ?";
        $params[] = (float)$filters['min_rating'];
    }
    if (!empty($filters['search'])) {
        $sql .= " AND (title LIKE ? OR original_title LIKE ? OR genre LIKE ?)";
        $search = "%{$filters['search']}%";
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
    }

    $sql .= " ORDER BY rating DESC";
    return dbFetchAll($pdo, $sql, $params);
}

/**
 * Get drama by ID
 */
function getDracinById($pdo, $id) {
    return dbFetchOne($pdo, "SELECT * FROM dracins WHERE id = ?", [$id]);
}

/**
 * Get reviews for a drama
 */
function getDracinReviews($pdo, $dracinId) {
    return dbFetchAll($pdo, 
        "SELECT r.*, u.username 
         FROM reviews r 
         JOIN users u ON r.user_id = u.id 
         WHERE r.dracin_id = ? 
         ORDER BY r.created_at DESC", 
        [$dracinId]
    );
}

/**
 * Get average rating for a drama
 */
function getDracinAverageRating($pdo, $dracinId) {
    $result = dbFetchOne($pdo, 
        "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE dracin_id = ?", 
        [$dracinId]
    );
    return [
        'average' => round($result['avg_rating'] ?? 0, 1),
        'total' => $result['total'] ?? 0
    ];
}

// ============================================
// GENRE HELPERS
// ============================================

/**
 * Get all unique genres
 */
function getAllGenres($pdo) {
    $dracins = dbFetchAll($pdo, "SELECT genre FROM dracins");
    $genres = [];
    foreach ($dracins as $dracin) {
        $genreList = explode(',', $dracin['genre']);
        foreach ($genreList as $genre) {
            $genre = trim($genre);
            if (!empty($genre) && !in_array($genre, $genres)) {
                $genres[] = $genre;
            }
        }
    }
    sort($genres);
    return $genres;
}

/**
 * Get all unique years
 */
function getAllYears($pdo) {
    return dbFetchAll($pdo, "SELECT DISTINCT year FROM dracins ORDER BY year DESC");
}

// ============================================
// EPISODE TRACKER HELPERS
// ============================================

/**
 * Get episode tracker status for a user and drama
 */
function getEpisodeTracker($pdo, $userId, $dracinId) {
    return dbFetchAll($pdo, 
        "SELECT episode_number, is_watched FROM episode_tracker WHERE user_id = ? AND dracin_id = ? ORDER BY episode_number", 
        [$userId, $dracinId]
    );
}

/**
 * Check if specific episode is watched
 */
function isEpisodeWatched($pdo, $userId, $dracinId, $episodeNumber) {
    $result = dbFetchOne($pdo, 
        "SELECT is_watched FROM episode_tracker WHERE user_id = ? AND dracin_id = ? AND episode_number = ?", 
        [$userId, $dracinId, $episodeNumber]
    );
    return ($result && $result['is_watched'] == 1);
}

// ==========================================
// DASHBOARD HELPERS (Sesi 3 - Tambahan)
// ==========================================


/**
 * Search drama
 */
function searchDracins($query, $genre = '', $tahun = 0, $minRating = 0) {
    global $pdo;
    $where = ["1=1"];
    $params = [];
    
    if ($query) {
        $where[] = "(judul LIKE :search OR deskripsi LIKE :search OR genre LIKE :search)";
        $params[':search'] = '%' . $query . '%';
    }
    if ($genre) {
        $where[] = "genre LIKE :genre";
        $params[':genre'] = '%' . $genre . '%';
    }
    if ($tahun > 0) {
        $where[] = "tahun = :tahun";
        $params[':tahun'] = $tahun;
    }
    if ($minRating > 0) {
        $where[] = "rating >= :minRating";
        $params[':minRating'] = $minRating;
    }
    
    $sql = "SELECT * FROM dracins WHERE " . implode(" AND ", $where) . " ORDER BY rating DESC, tahun DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Format genre array
 */
function formatGenres($genreString) {
    return array_map('trim', explode(',', $genreString));
}

/**
 * Format poster URL
 */
function posterUrl($poster) {
    return 'assets/posters/' . $poster;
}


/**
 * Hitung statistik review drama
 */
function getReviewStats($dracinId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(rating) as avg FROM reviews WHERE dracin_id = :id");
    $stmt->execute([':id' => (int)$dracinId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}