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
        // Ambil watchlist user
        $status = isset($_GET['status']) ? trim($_GET['status']) : '';

        $where = ["w.user_id = :user_id"];
        $params = [':user_id' => $user_id];

        if ($status && in_array($status, ['Rencana', 'Sedang', 'Selesai'])) {
            $where[] = "w.status = :status";
            $params[':status'] = $status;
        }

        try {
            $sql = "SELECT w.*, d.title as judul, d.poster_url, d.rating, d.total_episodes, d.year, d.genre, d.status as drama_status
                    FROM watchlists w
                    JOIN dracins d ON w.dracin_id = d.id
                    WHERE " . implode(" AND ", $where) . "
                    ORDER BY w.updated_at DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $watchlist = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Format data
            foreach ($watchlist as &$item) {
                $item['genre_array'] = array_map('trim', explode(',', $item['genre']));
                $item['rating_formatted'] = number_format($item['rating'], 1);
                $item['progress_percent'] = $item['total_episodes'] > 0 
                    ? round(($item['current_episode'] / $item['total_episodes']) * 100) 
                    : 0;
            }

            successResponse($watchlist);

        } catch (PDOException $e) {
            errorResponse('Gagal mengambil watchlist: ' . $e->getMessage());
        }
        break;

    case 'POST':
        // Tambah ke watchlist
        $dracin_id = isset($_POST['dracin_id']) ? (int)$_POST['dracin_id'] : 0;
        $status = isset($_POST['status']) ? trim($_POST['status']) : 'Rencana';

        if ($dracin_id <= 0) {
            errorResponse('ID drama tidak valid');
        }

        if (!in_array($status, ['Rencana', 'Sedang', 'Selesai'])) {
            $status = 'Rencana';
        }

        try {
            // Cek apakah sudah ada
            $stmt = $pdo->prepare("SELECT id FROM watchlists WHERE user_id = :user_id AND dracin_id = :dracin_id");
            $stmt->execute([':user_id' => $user_id, ':dracin_id' => $dracin_id]);

            if ($stmt->fetch()) {
                errorResponse('Drama sudah ada di watchlist');
            }

            // Insert baru
            $stmt = $pdo->prepare("INSERT INTO watchlists (user_id, dracin_id, status) VALUES (:user_id, :dracin_id, :status)");
            $stmt->execute([
                ':user_id' => $user_id,
                ':dracin_id' => $dracin_id,
                ':status' => $status
            ]);

            successResponse(['id' => $pdo->lastInsertId(), 'message' => 'Ditambahkan ke watchlist']);

        } catch (PDOException $e) {
            errorResponse('Gagal menambahkan: ' . $e->getMessage());
        }
        break;

    case 'PUT':
        // Update status atau progress
        parse_str(file_get_contents("php://input"), $putData);

        $id = isset($putData['id']) ? (int)$putData['id'] : 0;
        $status = isset($putData['status']) ? trim($putData['status']) : '';
        $current_episode = isset($putData['current_episode']) ? (int)$putData['current_episode'] : -1;
        $increment = isset($putData['increment']) ? (int)$putData['increment'] : 0;

        if ($id <= 0) {
            errorResponse('ID watchlist tidak valid');
        }

        try {
            // Kalau increment, ambil dulu current_episode
            if ($increment !== 0) {
                $stmt = $pdo->prepare("SELECT current_episode, dracin_id FROM watchlists WHERE id = :id AND user_id = :user_id");
                $stmt->execute([':id' => $id, ':user_id' => $user_id]);
                $current = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$current) {
                    errorResponse('Watchlist tidak ditemukan');
                }

                // Ambil total_episodes dari dracins
                $stmt = $pdo->prepare("SELECT total_episodes FROM dracins WHERE id = :id");
                $stmt->execute([':id' => $current['dracin_id']]);
                $dracin = $stmt->fetch(PDO::FETCH_ASSOC);
                $total = $dracin['total_episodes'] ?? 0;

                $new_episode = $current['current_episode'] + $increment;
                if ($new_episode < 0) $new_episode = 0;
                if ($new_episode > $total) $new_episode = $total;

                $current_episode = $new_episode;
            }

            $updates = [];
            $params = [':id' => $id, ':user_id' => $user_id];

            if ($status && in_array($status, ['Rencana', 'Sedang', 'Selesai'])) {
                $updates[] = "status = :status";
                $params[':status'] = $status;
            }

            if ($current_episode >= 0) {
                $updates[] = "current_episode = :current_episode";
                $params[':current_episode'] = $current_episode;

                // Auto update status berdasarkan episode
                if ($increment !== 0) {
                    $stmt = $pdo->prepare("SELECT total_episodes FROM dracins d JOIN watchlists w ON d.id = w.dracin_id WHERE w.id = :id");
                    $stmt->execute([':id' => $id]);
                    $dracin = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($dracin) {
                        if ($current_episode >= $dracin['total_episodes']) {
                            $updates[] = "status = 'Selesai'";
                        } else if ($current_episode > 0) {
                            $updates[] = "status = 'Sedang'";
                        } else if ($current_episode == 0) {
                            $updates[] = "status = 'Rencana'";
                        }
                    }
                }
            }

            if (empty($updates)) {
                errorResponse('Tidak ada data yang diupdate');
            }

            $sql = "UPDATE watchlists SET " . implode(", ", $updates) . " WHERE id = :id AND user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            successResponse(['message' => 'Watchlist diperbarui']);

        } catch (PDOException $e) {
            errorResponse('Gagal mengupdate: ' . $e->getMessage());
        }
        break;

    case 'DELETE':
        // Hapus dari watchlist
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id <= 0) {
            errorResponse('ID watchlist tidak valid');
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM watchlists WHERE id = :id AND user_id = :user_id");
            $stmt->execute([':id' => $id, ':user_id' => $user_id]);

            successResponse(['message' => 'Dihapus dari watchlist']);

        } catch (PDOException $e) {
            errorResponse('Gagal menghapus: ' . $e->getMessage());
        }
        break;

    default:
        errorResponse('Method tidak didukung');
}