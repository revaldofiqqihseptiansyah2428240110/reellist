<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$genre = isset($_GET['genre']) ? trim($_GET['genre']) : '';
$year = isset($_GET['year']) ? (int)$_GET['year'] : 0;
$min_rating = isset($_GET['min_rating']) ? (float)$_GET['min_rating'] : 0;
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'rating';

try {
    $where = ["1=1"];
    $params = [];
    
    if ($q !== '') {
        // GANTI: setiap placeholder jadi unik
        $where[] = "(title LIKE :search1 OR original_title LIKE :search2 OR synopsis LIKE :search3 OR genre LIKE :search4)";
        $params[':search1'] = '%' . $q . '%';
        $params[':search2'] = '%' . $q . '%';
        $params[':search3'] = '%' . $q . '%';
        $params[':search4'] = '%' . $q . '%';
    }
    
    if ($genre !== '') {
        $genres = explode(',', $genre);
        $genreWhere = [];
        foreach ($genres as $i => $g) {
            $genreWhere[] = "genre LIKE :genre" . $i;
            $params[':genre' . $i] = '%' . trim($g) . '%';
        }
        $where[] = "(" . implode(" OR ", $genreWhere) . ")";
    }
    
    if ($year > 0) {
        $where[] = "year = :year";
        $params[':year'] = $year;
    }
    
    if ($min_rating > 0) {
        $where[] = "rating >= :min_rating";
        $params[':min_rating'] = $min_rating;
    }
    
    if ($status !== '') {
        $where[] = "status = :status";
        $params[':status'] = $status;
    }
    
    $orderBy = "rating DESC, year DESC";
    switch ($sort) {
        case 'latest':
            $orderBy = "year DESC, created_at DESC";
            break;
        case 'az':
            $orderBy = "title ASC";
            break;
        case 'episodes':
            $orderBy = "total_episodes DESC";
            break;
    }
    
    $sql = "SELECT * FROM dracins WHERE " . implode(" AND ", $where) . " ORDER BY " . $orderBy;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $dracins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format data
    foreach ($dracins as &$dracin) {
        $dracin['judul'] = $dracin['title'];
        $dracin['deskripsi'] = $dracin['synopsis'];
        $dracin['poster'] = $dracin['poster_url'];
        $dracin['genre_array'] = array_map('trim', explode(',', $dracin['genre']));
        $dracin['poster_url'] = $dracin['poster_url'];
        $dracin['rating_formatted'] = number_format($dracin['rating'], 1);
        $dracin['tahun'] = $dracin['year'];
    }
    
    // Ambil filter options
    $stmt = $pdo->query("SELECT DISTINCT genre FROM dracins");
    $allGenres = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $parts = array_map('trim', explode(',', $row['genre']));
        foreach ($parts as $g) {
            if (!in_array($g, $allGenres)) {
                $allGenres[] = $g;
            }
        }
    }
    sort($allGenres);
    
    $stmt = $pdo->query("SELECT DISTINCT year FROM dracins ORDER BY year DESC");
    $allYears = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    successResponse([
        'dracins' => $dracins,
        'filters' => [
            'genres' => $allGenres,
            'years' => $allYears
        ],
        'total' => count($dracins)
    ]);
    
} catch (PDOException $e) {
    errorResponse('Gagal mencari drama: ' . $e->getMessage());
}