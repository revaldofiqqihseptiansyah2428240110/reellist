<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'all';

switch ($action) {
    case 'popular':
        $sql = "SELECT * FROM dracins WHERE rating > 0 ORDER BY rating DESC, total_episodes DESC LIMIT 10";
        break;
    
    case 'latest':
        $sql = "SELECT * FROM dracins ORDER BY year DESC, created_at DESC LIMIT 10";
        break;
    
    case 'search':
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $genre = isset($_GET['genre']) ? trim($_GET['genre']) : '';
        $tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : 0;
        $min_rating = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0;
        
        $where = ["1=1"];
        $params = [];
        
        if ($search) {
            $where[] = "(judul LIKE :search OR deskripsi LIKE :search OR genre LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        if ($genre) {
            $genres = explode(',', $genre);
            $genreWhere = [];
            foreach ($genres as $i => $g) {
                $genreWhere[] = "genre LIKE :genre$i";
                $params[":genre$i"] = '%' . trim($g) . '%';
            }
            $where[] = "(" . implode(" OR ", $genreWhere) . ")";
        }
        if ($tahun > 0) {
            $where[] = "year = :tahun";
            $params[':tahun'] = $tahun;
        }
        if ($min_rating > 0) {
            $where[] = "rating >= :min_rating";
            $params[':min_rating'] = $min_rating;
        }
        
        $sql = "SELECT * FROM dracins WHERE " . implode(" AND ", $where) . " ORDER BY rating DESC, year DESC";
        break;
    
    case 'all':
    default:
        $sql = "SELECT * FROM dracins ORDER BY rating DESC, year DESC";
        break;
}

try {
    if ($action === 'search') {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->query($sql);
    }
    
    $dracins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($dracins as &$dracin) {
        // Mapping kolom database ke format yang diharapkan frontend
        $dracin['judul'] = $dracin['title'];
        $dracin['deskripsi'] = $dracin['synopsis'];
        $dracin['poster'] = $dracin['poster_url']; // untuk kompatibilitas
        
        $dracin['genre_array'] = array_map('trim', explode(',', $dracin['genre']));
        $dracin['poster_url'] = $dracin['poster_url']; // sudah include path
        $dracin['rating_formatted'] = number_format($dracin['rating'], 1);
        $dracin['year'] = $dracin['year'];
    }
    
    successResponse($dracins);
    
} catch (PDOException $e) {
    errorResponse('Gagal mengambil data drama: ' . $e->getMessage());
}