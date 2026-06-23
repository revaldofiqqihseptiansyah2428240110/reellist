<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    errorResponse('ID drama tidak valid');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM dracins WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $dracin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$dracin) {
        errorResponse('Drama tidak ditemukan');
    }
    
    // Mapping kolom database ke format yang diharapkan frontend
    $dracin['judul'] = $dracin['title'];
    $dracin['deskripsi'] = $dracin['synopsis'];
    $dracin['poster'] = $dracin['poster_url'];

    $dracin['genre_array'] = array_map('trim', explode(',', $dracin['genre']));
    $dracin['poster_url'] = $dracin['poster_url']; // sudah include path lengkap
    $dracin['rating_formatted'] = number_format($dracin['rating'], 1);
    
    $stmt = $pdo->prepare("
        SELECT r.*, u.username 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.dracin_id = :id 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([':id' => $id]);
    $dracin['reviews'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(rating) as avg FROM reviews WHERE dracin_id = :id");
    $stmt->execute([':id' => $id]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $dracin['total_reviews'] = (int)$stats['total'];
    $dracin['avg_review_rating'] = $stats['avg'] ? round($stats['avg'], 1) : 0;
    
    successResponse($dracin);
    
} catch (PDOException $e) {
    errorResponse('Gagal mengambil detail drama: ' . $e->getMessage());
}