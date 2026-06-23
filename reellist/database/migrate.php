<?php
/**
 * Reellist - Database Migration Script
 * 
 * Script ini menambahkan kolom 'name' ke tabel users jika belum ada
 * Jalankan dari browser atau command line
 * 
 * Cara penggunaan:
 * 1. Buka di browser: http://localhost/reellist/database/migrate.php
 * 2. Atau dari command line: php database/migrate.php
 */

require_once __DIR__ . '/../includes/db.php';

// Cek apakah kolom 'name' sudah ada di tabel users
try {
    $columns = dbFetchAll($pdo, "SHOW COLUMNS FROM users");
    $hasNameColumn = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'name') {
            $hasNameColumn = true;
            break;
        }
    }

    if ($hasNameColumn) {
        echo "✓ Kolom 'name' sudah ada di tabel users.\n";
    } else {
        echo "→ Menambahkan kolom 'name' ke tabel users...\n";
        
        // Tambah kolom name
        dbQuery($pdo, "ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT 'User' AFTER id");
        
        // Update existing users
        dbQuery($pdo, "UPDATE users SET name = username WHERE name = 'User' OR name = ''");
        
        // Optimize table
        dbQuery($pdo, "OPTIMIZE TABLE users");
        
        echo "✓ Kolom 'name' berhasil ditambahkan.\n";
        echo "✓ Existing users diperbarui dengan nama = username.\n";
    }

    // Verifikasi hasil
    $userCount = dbFetchOne($pdo, "SELECT COUNT(*) as count FROM users");
    echo "\n✓ Migrasi selesai! Total users: " . $userCount['count'] . "\n";

    if (php_sapi_name() !== 'cli') {
        echo "\n<p><a href='../index.php'>← Kembali ke halaman login</a></p>";
    }

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
