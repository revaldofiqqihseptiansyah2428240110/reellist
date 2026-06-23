<?php
/**
 * Reellist - Database Setup
 * 
 * Script ini untuk setup database dan tabel-tabel yang diperlukan
 * Akses dari browser: http://localhost/reellist/database/setup.php
 */

require_once __DIR__ . '/../includes/db.php';

$message = '';
$status = 'info';

// Jalankan setup jika di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup'])) {
    try {
        // Baca SQL file
        $sqlFile = __DIR__ . '/reellist.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception("File reellist.sql tidak ditemukan di folder database");
        }

        $sql = file_get_contents($sqlFile);
        
        // Pisahkan statements by ;
        $statements = array_filter(array_map('trim', explode(';', $sql)), function($stmt) {
            return !empty($stmt) && !preg_match('/^--/', $stmt);
        });

        $createdTables = [];
        $skippedStatements = 0;

        foreach ($statements as $statement) {
            try {
                if (!empty(trim($statement))) {
                    $pdo->exec($statement . ';');
                }
            } catch (PDOException $e) {
                // Abaikan error jika database/table sudah ada
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
                $skippedStatements++;
            }
        }

        $message = '<strong>✓ Database berhasil di-setup!</strong><br>';
        $message .= 'Tabel-tabel yang dibuat atau sudah ada:<br>';
        $message .= '- users<br>';
        $message .= '- dracins (Drama China)<br>';
        $message .= '- watchlist<br>';
        $message .= '- reviews<br>';
        $message .= '- episode_tracker<br>';
        $status = 'success';

    } catch (Exception $e) {
        $message = '<strong>✗ Setup Gagal:</strong><br>' . htmlspecialchars($e->getMessage());
        $status = 'error';
    }
}

// Cek status tabel
$existingTables = [];
try {
    $tables = $pdo->query("SHOW TABLES FROM reellist")->fetchAll(PDO::FETCH_COLUMN);
    $existingTables = $tables;
} catch (Exception $e) {
    // Database atau tabel belum ada
}

$requiredTables = ['users', 'dracins', 'watchlist', 'reviews', 'episode_tracker'];
$missingTables = array_diff($requiredTables, $existingTables);
$hasAllTables = empty($missingTables);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Reellist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #0A0E17; }
    </style>
</head>
<body class="bg-dark min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <i class="fas fa-database text-4xl text-blue-500 mb-4"></i>
                <h1 class="text-3xl font-bold text-white mb-2">Database Setup</h1>
                <p class="text-gray-400">Konfigurasi database Reellist</p>
            </div>

            <!-- Message Alert -->
            <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg border <?php echo $status === 'success' ? 'bg-green-900/30 border-green-700 text-green-300' : ($status === 'error' ? 'bg-red-900/30 border-red-700 text-red-300' : 'bg-blue-900/30 border-blue-700 text-blue-300'); ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <!-- Status Tabel -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-white mb-4">Status Tabel Database</h2>
                <div class="space-y-2">
                    <?php foreach ($requiredTables as $table): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-800 rounded border <?php echo in_array($table, $existingTables) ? 'border-green-700' : 'border-red-700'; ?>">
                        <span class="text-gray-300">
                            <i class="fas fa-table mr-2"></i><?php echo $table; ?>
                        </span>
                        <span class="<?php echo in_array($table, $existingTables) ? 'text-green-400' : 'text-red-400'; ?>">
                            <i class="fas <?php echo in_array($table, $existingTables) ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                            <?php echo in_array($table, $existingTables) ? 'Ada' : 'Belum Ada'; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Setup Button -->
            <div class="mb-6">
                <?php if (!$hasAllTables): ?>
                <p class="text-amber-400 mb-4 text-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Beberapa tabel belum ada. Klik tombol di bawah untuk membuat tabel-tabel yang diperlukan.
                </p>
                <form method="POST">
                    <input type="hidden" name="setup" value="1">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition">
                        <i class="fas fa-cogs mr-2"></i>Setup Database
                    </button>
                </form>
                <?php else: ?>
                <div class="bg-green-900/30 border border-green-700 text-green-300 p-4 rounded-lg text-center">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p><strong>Database sudah siap!</strong></p>
                    <p class="text-sm mt-2">Semua tabel sudah ada dan aplikasi dapat digunakan.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="bg-gray-800 border border-gray-700 rounded-lg p-4 text-sm text-gray-400">
                <p class="mb-2"><strong>Informasi Database:</strong></p>
                <ul class="space-y-1">
                    <li><i class="fas fa-database mr-2"></i>Database: <strong>reellist</strong></li>
                    <li><i class="fas fa-server mr-2"></i>Host: <strong>localhost</strong></li>
                    <li><i class="fas fa-user mr-2"></i>User: <strong>root</strong></li>
                </ul>
            </div>

            <!-- Navigation -->
            <div class="mt-8 text-center">
                <a href="../index.php" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
